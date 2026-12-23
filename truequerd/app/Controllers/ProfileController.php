<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\BarterModel;
use App\Models\GeoModel;
use App\Models\ServiceOrderModel;
use App\Models\UserModel;
use App\Services\ImageUploader;
use App\Services\PrivateDocumentUploader;

/**
 * Controlador de Perfil de Usuario y Verificación KYC Escalonada
 */
class ProfileController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $userId = (int)$this->userId();
        $user = UserModel::findById($userId);
        $wallet = UserModel::getWallet($userId);
        $reviews = BarterModel::getUserReviews($userId);
        $serviceOrders = ServiceOrderModel::listByUser($userId);

        $this->render('profile.index', [
            'title'         => 'Mi Perfil Comunitario - TruequeRD',
            'user'          => $user,
            'wallet'        => $wallet,
            'reviews'       => $reviews,
            'serviceOrders' => $serviceOrders,
            'isOwnProfile'  => true,
        ]);
    }

    public function edit(): void
    {
        $this->requireAuth();

        $userId = (int)$this->userId();
        $user = UserModel::findById($userId);
        $provincias = GeoModel::getProvincias();

        $municipios = [];
        if (!empty($user['provincia_id'])) {
            $municipios = GeoModel::getMunicipiosByProvincia((int)$user['provincia_id']);
        }

        $this->render('profile.edit', [
            'title'      => 'Editar Perfil y Ubicación en RD - TruequeRD',
            'user'       => $user,
            'provincias' => $provincias,
            'municipios' => $municipios
        ]);
    }

    public function update(): void
    {
        $this->requireAuth();

        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$this->userId();
        $nombre = trim((string)$this->request->input('nombre', ''));
        $email = trim((string)$this->request->input('email', ''));
        $provinciaId = (int)$this->request->input('provincia_id', 0);
        $municipioId = (int)$this->request->input('municipio_id', 0);
        $direccion = trim((string)$this->request->input('direccion_referencia', ''));
        $bio = trim((string)$this->request->input('bio', ''));
        $tituloEsp = trim((string)$this->request->input('titulo_especialidad', ''));
        $modalidad = (string)$this->request->input('modalidad_servicio', 'solo_trueque');
        if (!in_array($modalidad, ['solo_trueque', 'solo_pago_online', 'ambos'], true)) {
            $modalidad = 'solo_trueque';
        }
        $tarifaTipo = (string)$this->request->input('tarifa_tipo', '');
        $tarifaMonto = (float)$this->request->input('tarifa_monto', 0);
        $tarifaMoneda = (string)$this->request->input('tarifa_moneda', 'DOP');
        if (!in_array($tarifaMoneda, ['DOP', 'USD'], true)) {
            $tarifaMoneda = 'DOP';
        }

        if (empty($nombre)) {
            Session::setFlash('error', 'El nombre es obligatorio.');
            $this->redirect('perfil/editar');
        }

        $isPaid = ($modalidad === 'solo_pago_online' || $modalidad === 'ambos');
        if ($isPaid) {
            if (!in_array($tarifaTipo, ['por_hora', 'por_servicio'], true) || $tarifaMonto <= 0) {
                Session::setFlash('error', 'Cuando habilitas Pago Online debes indicar tipo de tarifa (Por hora / Por servicio) y un monto mayor a cero.');
                $this->redirect('perfil/editar');
            }
        }

        $updateData = [
            'nombre'               => $nombre,
            'email'                => !empty($email) ? $email : null,
            'provincia_id'         => $provinciaId > 0 ? $provinciaId : null,
            'municipio_id'         => $municipioId > 0 ? $municipioId : null,
            'direccion_referencia' => $direccion,
            'bio'                  => $bio,
            'titulo_especialidad'  => $tituloEsp !== '' ? $tituloEsp : null,
            'modalidad_servicio'   => $modalidad,
            'tarifa_tipo'          => $isPaid ? $tarifaTipo : null,
            'tarifa_monto'         => $isPaid ? round($tarifaMonto, 2) : null,
            'tarifa_moneda'        => $tarifaMoneda,
        ];

        $credFile = $this->request->file('credencial_archivo');
        if ($credFile && ($credFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $credUpload = PrivateDocumentUploader::upload($credFile, 'credenciales');
            if (!$credUpload['success']) {
                Session::setFlash('error', 'Error en título/certificado: ' . ($credUpload['error'] ?? ''));
                $this->redirect('perfil/editar');
            }
            $updateData['credencial_archivo'] = $credUpload['path'];
            $updateData['credencial_estado'] = 'pendiente';
            $updateData['credencial_motivo_rechazo'] = null;
        }

        // Procesar avatar si se adjuntó
        $avatarFile = $this->request->file('avatar');
        if ($avatarFile && $avatarFile['error'] === UPLOAD_ERR_OK) {
            $upload = ImageUploader::uploadAndConvertToWebP($avatarFile, 'avatars', 400, 85);
            if ($upload['success']) {
                $updateData['avatar'] = $upload['path'];
            } else {
                Session::setFlash('error', 'Error al subir avatar: ' . ($upload['error'] ?? ''));
                $this->redirect('perfil/editar');
            }
        }

        UserModel::updateProfile($userId, $updateData);

        // Actualizar sesión
        $refreshed = UserModel::findById($userId);
        Session::set('user', [
            'id'           => $refreshed['id'],
            'nombre'       => $refreshed['nombre'],
            'telefono'     => $refreshed['telefono'],
            'email'        => $refreshed['email'],
            'rol'          => $refreshed['rol'],
            'kyc_nivel'    => $refreshed['kyc_nivel'],
            'kyc_estado'   => $refreshed['kyc_estado'],
            'provincia_id' => $refreshed['provincia_id'],
            'municipio_id' => $refreshed['municipio_id'],
            'avatar'       => $refreshed['avatar']
        ]);

        Session::setFlash('success', 'Perfil y ubicación actualizados con éxito.');
        $this->redirect('perfil');
    }

    public function kyc(): void
    {
        $this->requireAuth();

        $userId = (int)$this->userId();
        $user = UserModel::findById($userId);

        $this->render('profile.kyc', [
            'title' => 'Verificación de Identidad (KYC Nivel 2) - TruequeRD',
            'user'  => $user
        ]);
    }

    public function submitKyc(): void
    {
        $this->requireAuth();

        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$this->userId();
        $cedula = trim((string)$this->request->input('cedula_numero', ''));
        $cleanCedula = preg_replace('/[^0-9]/', '', $cedula);

        if (strlen($cleanCedula) !== 11) {
            Session::setFlash('error', 'La cédula dominicana debe contener 11 dígitos.');
            $this->redirect('perfil/kyc');
        }

        // Subir fotos frontal y reverso
        $fotoFrontal = $this->request->file('cedula_foto_frontal');
        $fotoReverso = $this->request->file('cedula_foto_reverso');

        if (!$fotoFrontal || $fotoFrontal['error'] !== UPLOAD_ERR_OK ||
            !$fotoReverso || $fotoReverso['error'] !== UPLOAD_ERR_OK) {
            Session::setFlash('error', 'Debes adjuntar ambas caras (frontal y reverso) de tu documento de identidad.');
            $this->redirect('perfil/kyc');
        }

        $uploadFrontal = $this->uploadIdentityDoc($fotoFrontal);
        if (!$uploadFrontal['success']) {
            Session::setFlash('error', 'Error en documento frontal: ' . ($uploadFrontal['error'] ?? ''));
            $this->redirect('perfil/kyc');
        }

        $uploadReverso = $this->uploadIdentityDoc($fotoReverso);
        if (!$uploadReverso['success']) {
            Session::setFlash('error', 'Error en documento reverso: ' . ($uploadReverso['error'] ?? ''));
            $this->redirect('perfil/kyc');
        }

        $tituloEsp = trim((string)$this->request->input('titulo_especialidad', ''));
        $credPath = null;
        $credFile = $this->request->file('credencial_archivo');
        if ($credFile && ($credFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $credUpload = PrivateDocumentUploader::upload($credFile, 'credenciales');
            if (!$credUpload['success']) {
                Session::setFlash('error', 'Error en título/diploma/certificado: ' . ($credUpload['error'] ?? ''));
                $this->redirect('perfil/kyc');
            }
            $credPath = $credUpload['path'];
        }

        UserModel::submitKyc($userId, $cedula, $uploadFrontal['path'], $uploadReverso['path'], $tituloEsp, $credPath);

        // Actualizar sesión
        $sessUser = Session::get('user');
        $sessUser['kyc_estado'] = 'pendiente_revision';
        Session::set('user', $sessUser);

        Session::setFlash('success', 'Documentos enviados al almacenamiento privado. Nuestro equipo validará tu identidad y credenciales.');
        $this->redirect('perfil');
    }

    public function publicProfile(string $id): void
    {
        $targetId = (int)$id;
        $user = UserModel::findById($targetId);
        if (!$user) {
            Session::setFlash('error', 'Perfil no encontrado.');
            $this->redirect('catalogo');
        }

        $wallet = UserModel::getWallet($targetId);
        $reviews = BarterModel::getUserReviews($targetId);
        $viewerId = $this->userId();
        $isOwn = $viewerId !== null && (int)$viewerId === $targetId;
        $serviceOrders = $isOwn ? ServiceOrderModel::listByUser($targetId) : [];

        $this->render('profile.index', [
            'title'         => e($user['nombre']) . ' - TruequeRD',
            'user'          => $user,
            'wallet'        => $wallet,
            'reviews'       => $reviews,
            'serviceOrders' => $serviceOrders,
            'isOwnProfile'  => $isOwn,
        ]);
    }

    public function hireService(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $providerId = (int)$id;
        $clientId = (int)$this->userId();
        if ($providerId === $clientId) {
            Session::setFlash('error', 'No puedes contratar tu propio servicio.');
            $this->redirect('perfil');
        }

        $provider = UserModel::findById($providerId);
        if (!$provider || !in_array($provider['modalidad_servicio'] ?? 'solo_trueque', ['solo_pago_online', 'ambos'], true)) {
            Session::setFlash('error', 'Este usuario no tiene habilitada la modalidad de pago online.');
            $this->redirect('miembro/' . $providerId);
        }

        $tarifaMonto = (float)($provider['tarifa_monto'] ?? 0);
        if ($tarifaMonto <= 0 || empty($provider['tarifa_tipo'])) {
            Session::setFlash('error', 'El proveedor aún no ha definido una tarifa válida.');
            $this->redirect('miembro/' . $providerId);
        }

        $units = max(1, min(40, (float)$this->request->input('cantidad_unidades', 1)));
        $desc = trim((string)$this->request->input('descripcion_solicitud', ''));
        if ($desc === '') {
            Session::setFlash('error', 'Describe brevemente el servicio que solicitas.');
            $this->redirect('miembro/' . $providerId);
        }

        ServiceOrderModel::createOrder([
            'provider_id'           => $providerId,
            'client_id'             => $clientId,
            'tarifa_tipo'           => $provider['tarifa_tipo'],
            'tarifa_moneda'         => $provider['tarifa_moneda'] ?? 'DOP',
            'cantidad_unidades'     => $units,
            'tarifa_monto'          => $tarifaMonto,
            'descripcion_solicitud' => $desc,
        ]);

        Session::setFlash('success', 'Pago digital registrado con éxito (9% retenido por HappiCasaRD y 91% asignado al proveedor).');
        $this->redirect('perfil');
    }

    public function completeService(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $ok = ServiceOrderModel::completeAndRelease((int)$id, (int)$this->userId());
        Session::setFlash($ok ? 'success' : 'error', $ok
            ? 'Servicio completado y pago neto (91%) liberado al proveedor.'
            : 'No se pudo actualizar esta orden de servicio.');
        $this->redirect('perfil');
    }

    private function uploadIdentityDoc(array $file): array
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file((string)($file['tmp_name'] ?? ''));
        if ($mime === 'application/pdf') {
            return PrivateDocumentUploader::upload($file, 'cedulas');
        }
        return ImageUploader::uploadAndConvertToWebP($file, 'cedulas', 1200, 85);
    }

    /**
     * Endpoint API JSON para cargar municipios por provincia vía Fetch API
     */
    public function apiMunicipios(mixed $id): void
    {
        try {
            $provinciaId = (int)$id;
            $municipios = GeoModel::getMunicipiosByProvincia($provinciaId);
            $this->json([
                'success'    => true,
                'provincia'  => $provinciaId,
                'municipios' => $municipios
            ]);
        } catch (\Throwable $e) {
            $this->json([
                'success'    => false,
                'error'      => $e->getMessage(),
                'municipios' => []
            ], 500);
        }
    }
}
