<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\AdminModel;
use App\Models\B2BModel;
use App\Models\BannerModel;
use App\Models\BoostModel;
use App\Models\CategoryModel;
use App\Models\GeoModel;
use App\Models\UserModel;
use App\Models\WalletModel;
use App\Services\ImageUploader;

/**
 * Controlador del Panel de Administración y Moderación TruequeRD
 */
class AdminController extends Controller
{
    /**
     * Middleware de seguridad estricto para administradores
     */
    protected function requireAdmin(): void
    {
        $this->requireAuth();
        $user = auth_user();
        if (!$user || ($user['rol'] ?? '') !== 'admin') {
            Session::setFlash('error', 'Acceso denegado: Panel exclusivo para la administración de TruequeRD.');
            $this->redirect('catalogo');
            exit;
        }
    }

    /**
     * Dashboard general y métricas de salud del ecosistema
     */
    public function index(): void
    {
        $this->requireAdmin();
        $stats = array_merge(AdminModel::getDashboardStats(), B2BModel::getAdminStats());

        $this->render('admin.index', [
            'title' => 'Panel de Control Administrativo - TruequeRD',
            'stats' => $stats
        ]);
    }

    /**
     * Gestión y Verificación Escalonada KYC
     */
    public function kyc(): void
    {
        $this->requireAdmin();
        $estado = trim((string)$this->request->input('estado', 'pendiente_revision'));
        $list = AdminModel::getKycList($estado);

        $this->render('admin.kyc', [
            'title'        => 'Verificación de Identidad KYC - TruequeRD',
            'list'         => $list,
            'estadoFiltro' => $estado
        ]);
    }

    /**
     * Aprobar Cédula y Otorgar Nivel 2
     */
    public function kycApprove(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$id;
        $adminId = (int)$this->userId();

        if (AdminModel::approveKyc($userId, $adminId)) {
            Session::setFlash('success', '¡Cédula y perfil KYC aprobados! Se otorgó Nivel 2 y 50 puntos de confianza.');
        } else {
            Session::setFlash('error', 'No se pudo actualizar el estado KYC del usuario.');
        }

        $this->redirect('admin/kyc');
    }

    /**
     * Rechazar Cédula con Motivo
     */
    public function kycReject(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$id;
        $adminId = (int)$this->userId();
        $motivo = trim((string)$this->request->input('motivo', 'Fotos borrosas o no legibles.'));

        if (AdminModel::rejectKyc($userId, $motivo, $adminId)) {
            Session::setFlash('info', 'Verificación KYC rechazada y motivo notificado al usuario.');
        } else {
            Session::setFlash('error', 'No se pudo registrar el rechazo de KYC.');
        }

        $this->redirect('admin/kyc');
    }

    public function credentialApprove(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }
        $ok = AdminModel::approveCredential((int)$id);
        Session::setFlash($ok ? 'success' : 'error', $ok
            ? 'Título/certificado aprobado correctamente.'
            : 'No se pudo aprobar la credencial.');
        $this->redirect('admin/kyc');
    }

    public function credentialReject(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }
        $motivo = trim((string)$this->request->input('motivo_rechazo', ''));
        if ($motivo === '') {
            $motivo = 'Documento o título poco legible. Por favor sube un archivo nítido.';
        }
        $ok = AdminModel::rejectCredential((int)$id, $motivo);
        Session::setFlash($ok ? 'info' : 'error', $ok
            ? 'Credencial rechazada con motivo registrado.'
            : 'No se pudo rechazar la credencial.');
        $this->redirect('admin/kyc');
    }

    /**
     * Gestión de Solicitudes M2: Impulsor / "Disponible Hoy"
     */
    public function destacados(): void
    {
        $this->requireAdmin();
        $estado = trim((string)$this->request->input('estado', 'pendiente'));
        $solicitudes = BoostModel::getRequests($estado);

        $this->render('admin.destacados', [
            'title'        => 'Impulsores M2: "Disponible Hoy" - TruequeRD',
            'solicitudes'  => $solicitudes,
            'estadoFiltro' => $estado
        ]);
    }

    /**
     * Aprobar Impulso M2 y Destacar Publicación
     */
    public function destacadoApprove(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        $reqId = (int)$id;
        $adminId = (int)$this->userId();
        $notas = trim((string)$this->request->input('notas_admin', 'Pago validado. Impulso activado.'));

        if (BoostModel::approve($reqId, $adminId, $notas)) {
            Session::setFlash('success', '¡Impulso aprobado! La publicación ya figura con la insignia "Disponible Hoy".');
        } else {
            Session::setFlash('error', 'Error al aprobar la solicitud de destacado.');
        }

        $this->redirect('admin/destacados');
    }

    /**
     * Rechazar Solicitud de Impulso M2
     */
    public function destacadoReject(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        $reqId = (int)$id;
        $adminId = (int)$this->userId();
        $notas = trim((string)$this->request->input('notas_admin', 'Comprobante no válido o no recibido.'));

        if (BoostModel::reject($reqId, $adminId, $notas)) {
            Session::setFlash('info', 'Solicitud de destacado rechazada.');
        } else {
            Session::setFlash('error', 'No se pudo rechazar la solicitud.');
        }

        $this->redirect('admin/destacados');
    }

    /**
     * Gestión de Banners Publicitarios M3 Hipersegmentados
     */
    public function banners(): void
    {
        $this->requireAdmin();
        $banners = BannerModel::getAll();
        $provincias = GeoModel::getProvincias();
        $categorias = CategoryModel::getAllActive();

        $this->render('admin.banners', [
            'title'      => 'Banners Publicitarios M3 - TruequeRD',
            'banners'    => $banners,
            'provincias' => $provincias,
            'categorias' => $categorias
        ]);
    }

    /**
     * Crear nuevo Banner Publicitario
     */
    public function bannerStore(): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        $anunciante = trim((string)$this->request->input('anunciante_nombre', ''));
        $titulo = trim((string)$this->request->input('titulo', ''));
        $enlaceUrl = trim((string)$this->request->input('enlace_url', ''));
        $posicion = (string)$this->request->input('posicion', 'top_catalogo');
        $provinciaId = $this->request->input('provincia_id');
        $categoriaId = $this->request->input('categoria_id');
        $fechaInicio = (string)$this->request->input('fecha_inicio', date('Y-m-d'));
        $fechaFin = (string)$this->request->input('fecha_fin', date('Y-m-d', strtotime('+30 days')));

        if (empty($anunciante) || empty($titulo) || empty($enlaceUrl)) {
            Session::setFlash('error', 'Por favor completa el anunciante, título y enlace de destino.');
            $this->redirect('admin/banners');
            return;
        }

        $imgFile = $this->request->file('imagen_desktop');
        if (!$imgFile || $imgFile['error'] !== UPLOAD_ERR_OK) {
            Session::setFlash('error', 'Debes adjuntar la imagen para el banner publicitario.');
            $this->redirect('admin/banners');
            return;
        }

        $upload = ImageUploader::uploadAndConvertToWebP($imgFile, 'banners', 1200, 85);
        if (!$upload['success']) {
            Session::setFlash('error', 'Error al procesar la imagen del banner: ' . ($upload['error'] ?? ''));
            $this->redirect('admin/banners');
            return;
        }

        BannerModel::create([
            'anunciante_nombre' => $anunciante,
            'titulo'            => $titulo,
            'imagen_desktop'    => $upload['path'],
            'enlace_url'        => $enlaceUrl,
            'posicion'          => $posicion,
            'provincia_id'      => !empty($provinciaId) ? (int)$provinciaId : null,
            'categoria_id'      => !empty($categoriaId) ? (int)$categoriaId : null,
            'fecha_inicio'      => $fechaInicio,
            'fecha_fin'         => $fechaFin,
            'activo'            => 1
        ]);

        Session::setFlash('success', '¡Banner publicitario creado y en circulación!');
        $this->redirect('admin/banners');
    }

    /**
     * Alternar Activo/Inactivo de un Banner
     */
    public function bannerToggle(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        BannerModel::toggle((int)$id);
        Session::setFlash('info', 'Estado del banner actualizado.');
        $this->redirect('admin/banners');
    }

    /**
     * Eliminar Banner
     */
    public function bannerDelete(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        BannerModel::delete((int)$id);
        Session::setFlash('info', 'Banner eliminado del sistema.');
        $this->redirect('admin/banners');
    }

    /**
     * Redirigir y contabilizar click de un banner publicitario
     */
    public function bannerClick(string $id): void
    {
        $url = BannerModel::trackClick((int)$id);
        if ($url) {
            header("Location: $url");
            exit;
        }
        $this->redirect('catalogo');
    }

    /**
     * Panel de Moderación de Publicaciones y Cuentas
     */
    public function moderacion(): void
    {
        $this->requireAdmin();
        $tab = (string)$this->request->input('tab', 'publicaciones');
        $q = trim((string)$this->request->input('q', ''));
        $estado = trim((string)$this->request->input('estado', ''));

        if ($tab === 'usuarios') {
            $items = AdminModel::getUsers($q, $estado);
        } else {
            $items = AdminModel::getPublications($q, $estado);
        }

        $this->render('admin.moderacion', [
            'title'  => 'Moderación Comunitaria - TruequeRD',
            'tab'    => $tab,
            'items'  => $items,
            'q'      => $q,
            'estado' => $estado
        ]);
    }

    /**
     * Moderar Publicación (pausar / reactivar / eliminar)
     */
    public function moderarPublicacion(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        $pubId = (int)$id;
        $nuevoEstado = (string)$this->request->input('estado', 'pausada');

        if (AdminModel::updatePublicationStatus($pubId, $nuevoEstado)) {
            Session::setFlash('success', "Publicación actualizada a estado: $nuevoEstado.");
        } else {
            Session::setFlash('error', 'No se pudo actualizar la publicación.');
        }

        $this->redirect('admin/moderacion?tab=publicaciones');
    }

    /**
     * Moderar Usuario (suspender / bloquear / reactivar)
     */
    public function moderarUsuario(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$id;
        $nuevoEstado = (string)$this->request->input('estado', 'activo');
        $nuevoRol = $this->request->input('rol');

        if (AdminModel::updateUserStatus($userId, $nuevoEstado, $nuevoRol ?: null)) {
            Session::setFlash('success', "Usuario actualizado a estado: $nuevoEstado.");
        } else {
            Session::setFlash('error', 'No se pudo actualizar el estado del usuario.');
        }

        $this->redirect('admin/moderacion?tab=usuarios');
    }

    /**
     * Gestión y Validación de Comercios Locales B2B (Fase 2 - M1)
     */
    public function comercios(): void
    {
        $this->requireAdmin();
        $estado = trim((string)$this->request->input('estado', 'pendiente_revision'));
        $list = B2BModel::getApplicationsList($estado);

        $this->render('admin.comercios', [
            'title'        => 'Comercios Locales B2B (M1) - TruequeRD',
            'list'         => $list,
            'estadoFiltro' => $estado
        ]);
    }

    /**
     * Aprobar Comercio Local B2B
     */
    public function comerciosApprove(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$id;
        if (B2BModel::approve($userId)) {
            Session::setFlash('success', 'Comercio Local B2B aprobado. La vitrina pública ya está activa.');
        } else {
            Session::setFlash('error', 'No se pudo aprobar el comercio B2B.');
        }

        $this->redirect('admin/comercios');
    }

    /**
     * Rechazar Solicitud de Comercio B2B
     */
    public function comerciosReject(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$id;
        $motivo = trim((string)$this->request->input('motivo', 'RNC o datos comerciales no verificables.'));

        if (B2BModel::reject($userId, $motivo)) {
            Session::setFlash('info', 'Solicitud B2B rechazada y motivo notificado.');
        } else {
            Session::setFlash('error', 'No se pudo rechazar la solicitud.');
        }

        $this->redirect('admin/comercios');
    }

    /**
     * Gestión y Auditoría de Moneda Comunitaria "Trukes" (Fase 3 - M5)
     */
    public function trukes(): void
    {
        $this->requireAdmin();

        $stats = WalletModel::getGlobalStats();
        $ledger = WalletModel::getRecentGlobalLedger(35);
        $users = AdminModel::getUsers('', 'activo', 100);

        $this->render('admin.trukes', [
            'title'  => 'Wallet Comunitaria Coins (M5) - TruequeRD',
            'stats'  => $stats,
            'ledger' => $ledger,
            'users'  => $users
        ]);
    }

    /**
     * Ajuste administrativo de Trukes (emisión o deducción auditada)
     */
    public function trukesAdjust(): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        $targetUserId = (int)$this->request->input('usuario_id', 0);
        $monto = (float)$this->request->input('monto', 0.0);
        $motivo = trim((string)$this->request->input('motivo', 'Ajuste administrativo de comunidad'));
        $adminId = (int)$this->userId();

        if ($targetUserId <= 0 || $monto == 0.0) {
            Session::setFlash('error', 'Selecciona un usuario y un monto diferente de 0.');
            $this->redirect('admin/trukes');
            return;
        }

        if (WalletModel::adminAdjust($targetUserId, $monto, $motivo, $adminId)) {
            Session::setFlash('success', "Ajuste de {$monto} Coins registrado en el Libro Mayor.");
        } else {
            Session::setFlash('error', 'No se pudo procesar el ajuste de Coins.');
        }

        $this->redirect('admin/trukes');
    }
}
