<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\GeoModel;
use App\Models\LegacyModel;
use App\Models\PackageModel;
use App\Models\ProviderModel;
use App\Models\UserModel;
use App\Services\ImageUploader;
use App\Services\PrivateDocumentUploader;

class ProviderController extends Controller
{
    public function index(): void
    {
        $packageId = $this->request->input('paquete');
        $provinciaId = $this->request->input('provincia');
        $municipioId = $this->request->input('municipio');
        $disponibleHoy = $this->request->input('disponible_hoy');
        $q = $this->request->input('q');

        $filters = [
            'package_id'     => !empty($packageId) ? (int)$packageId : null,
            'provincia_id'   => !empty($provinciaId) ? (int)$provinciaId : null,
            'municipio_id'   => !empty($municipioId) ? (int)$municipioId : null,
            'disponible_hoy' => !empty($disponibleHoy) ? 1 : null,
            'q'              => !empty($q) ? (string)$q : null,
        ];

        $items = ProviderModel::search($filters, 24);
        $packages = PackageModel::getMainPackages();
        $provincias = GeoModel::getProvincias();
        $municipios = !empty($filters['provincia_id'])
            ? GeoModel::getMunicipiosByProvincia((int)$filters['provincia_id'])
            : [];

        $this->render('providers.index', [
            'title'      => 'Directorio de Cuidadores y Enfermeras - CuidadoresRD',
            'items'      => $items,
            'packages'   => $packages,
            'provincias' => $provincias,
            'municipios' => $municipios,
            'filters'    => $filters,
        ]);
    }

    public function detail(string $slug): void
    {
        $provider = ProviderModel::findBySlug($slug);
        if (!$provider || $provider['verificacion_estado'] !== 'aprobado') {
            Session::setFlash('error', 'El perfil del cuidador no está disponible.');
            $this->redirect('proveedores');
            return;
        }

        $this->render('providers.detail', [
            'title'    => $provider['titulo_profesional'] . ' - CuidadoresRD',
            'provider' => $provider,
        ]);
    }

    public function registerForm(): void
    {
        $this->requireAuth();
        $userId = (int)$this->userId();
        $user = UserModel::findById($userId);
        $provider = ProviderModel::findByUserId($userId);
        $packages = PackageModel::getAllActive();
        $legacyCategories = LegacyModel::getCategories();
        $provincias = GeoModel::getProvincias();
        $municipios = !empty($user['provincia_id'])
            ? GeoModel::getMunicipiosByProvincia((int)$user['provincia_id'])
            : [];

        $this->render('providers.register', [
            'title'            => 'Únete al Equipo · Registro Profesional - CuidadoresRD',
            'user'             => $user,
            'provider'         => $provider,
            'packages'         => $packages,
            'legacyCategories' => $legacyCategories,
            'provincias'       => $provincias,
            'municipios'       => $municipios,
        ]);
    }

    public function storeApplication(): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$this->userId();
        $existing = ProviderModel::findByUserId($userId);

        $nombre = trim((string)$this->request->input('nombre', ''));
        $provinciaId = (int)$this->request->input('provincia_id', 0);
        $municipioId = (int)$this->request->input('municipio_id', 0);
        $direccion = trim((string)$this->request->input('direccion_referencia', ''));

        $titulo = trim((string)$this->request->input('titulo_profesional', ''));
        $especialidad = trim((string)$this->request->input('especialidad_clinica', ''));
        $biografia = trim((string)$this->request->input('biografia', ''));
        $exp = max(0, (int)$this->request->input('anos_experiencia', 1));
        $disponibleHoy = (int)$this->request->input('disponible_hoy', 0);
        $disponible247 = (int)$this->request->input('disponible_24_7', 0);
        $catNivel5 = (string)$this->request->input('categoria_nivel5', 'ninguna');
        $validCats = array_merge(['ninguna'], array_keys(LegacyModel::getCategories()));
        if (!in_array($catNivel5, $validCats, true)) {
            $catNivel5 = 'ninguna';
        }
        $cedulaNum = preg_replace('/[^0-9-]/', '', (string)$this->request->input('cedula_numero', ''));
        $licNum = trim((string)$this->request->input('licencia_clinica_numero', ''));

        $pkgIds = array_map('intval', (array)$this->request->input('paquetes', []));
        $rateModes = (array)$this->request->input('rate_mode', []);
        $customRates = (array)$this->request->input('custom_rate', []);
        $customMods = (array)$this->request->input('custom_modalidad', []);
        $subtipos = (array)$this->request->input('subtipo_servicio', []);

        if (empty($nombre) || $provinciaId <= 0 || $municipioId <= 0 || empty($titulo) || empty($especialidad) || empty($biografia) || empty($pkgIds)) {
            Session::setFlash('error', 'Completa tus datos, ubicación y selecciona al menos un nivel de servicio.');
            $this->redirect('registro-profesional');
            return;
        }

        if (strlen(preg_replace('/\D/', '', $cedulaNum)) < 11) {
            Session::setFlash('error', 'Ingresa un número de Cédula Dominicana válido (11 dígitos).');
            $this->redirect('registro-profesional');
            return;
        }

        $allMainPkgs = PackageModel::getAllActive();
        $requiresClinical = false;
        $hasNivel5Pkg = false;
        $selectedConfigs = [];
        foreach ($allMainPkgs as $p) {
            $pid = (int)$p['id'];
            if (in_array($pid, $pkgIds, true)) {
                if ((string)$p['slug'] === 'legado-y-homenaje') {
                    $hasNivel5Pkg = true;
                }
                if ((int)$p['requiere_licencia_clinica'] === 1) {
                    $requiresClinical = true;
                }
                $useSuggested = (($rateModes[$pid] ?? 'sugerida') === 'sugerida');
                $customVal = isset($customRates[$pid]) ? (float)$customRates[$pid] : 0.0;
                $subtipoVal = null;
                if ((string)$p['slug'] === 'happikid') {
                    $cand = (string)($subtipos[$pid] ?? 'ambos');
                    $subtipoVal = in_array($cand, ['basico_sanos', 'especializado_tea', 'ambos'], true) ? $cand : 'ambos';
                }
                $selectedConfigs[$pid] = [
                    'usa_tarifa_sugerida'     => ($useSuggested || $customVal <= 0) ? 1 : 0,
                    'tarifa_personalizada_rd' => (!$useSuggested && $customVal > 0) ? $customVal : null,
                    'modalidad_personalizada' => $customMods[$pid] ?? $p['modalidad_tarifa'],
                    'subtipo_servicio'        => $subtipoVal,
                ];
            }
        }

        if ($hasNivel5Pkg && $catNivel5 === 'ninguna') {
            Session::setFlash('error', 'Selecciona tu especialidad en Homenajes de Vida (Nivel 5).');
            $this->redirect('registro-profesional');
            return;
        }
        if (!$hasNivel5Pkg) {
            $catNivel5 = 'ninguna';
        }

        if ($requiresClinical && empty($licNum)) {
            Session::setFlash('error', 'Los niveles clínicos (HappiCare, Cuidado Integral o Bienestar Total) requieren número de licencia o exequátur.');
            $this->redirect('registro-profesional');
            return;
        }

        $cedFrontPath = null;
        $cf = $this->request->file('cedula_foto_frontal');
        if ($cf && $cf['error'] === UPLOAD_ERR_OK) {
            $up = ImageUploader::uploadAndConvertToWebP($cf, 'cedulas', 1200, 85);
            if ($up['success']) $cedFrontPath = $up['path'];
        } elseif (!$existing) {
            Session::setFlash('error', 'Debes subir la foto frontal de tu Cédula.');
            $this->redirect('registro-profesional');
            return;
        }

        $cedBackPath = null;
        $cr = $this->request->file('cedula_foto_reverso');
        if ($cr && $cr['error'] === UPLOAD_ERR_OK) {
            $up = ImageUploader::uploadAndConvertToWebP($cr, 'cedulas', 1200, 85);
            if ($up['success']) $cedBackPath = $up['path'];
        } elseif (!$existing) {
            Session::setFlash('error', 'Debes subir la foto reverso de tu Cédula.');
            $this->redirect('registro-profesional');
            return;
        }

        $licFotoPath = null;
        $lf = $this->request->file('licencia_clinica_foto');
        if ($lf && $lf['error'] === UPLOAD_ERR_OK) {
            $up = ImageUploader::uploadAndConvertToWebP($lf, 'licencias', 1200, 85);
            if ($up['success']) $licFotoPath = $up['path'];
        } elseif ($requiresClinical && empty($existing['licencia_clinica_foto'])) {
            Session::setFlash('error', 'Adjunta la fotografía de tu licencia o certificación clínica.');
            $this->redirect('registro-profesional');
            return;
        }

        $fotoPortadaPath = null;
        $fp = $this->request->file('foto_portada');
        if ($fp && $fp['error'] === UPLOAD_ERR_OK) {
            $up = ImageUploader::uploadAndConvertToWebP($fp, 'servicios', 1200, 85);
            if ($up['success']) $fotoPortadaPath = $up['path'];
        }

        if (empty($this->request->input('acepta_clausula_antipagos'))) {
            Session::setFlash('error', 'Debes aceptar la cláusula anti-pagos fuera de la plataforma para crear o actualizar tu perfil profesional.');
            $this->redirect('registro-profesional');
            return;
        }

        $certPath = null;
        $certFile = $this->request->file('certificados_archivo');
        if ($certFile && ($certFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $certUp = PrivateDocumentUploader::upload($certFile, 'certificados');
            if (!$certUp['success']) {
                Session::setFlash('error', 'Error en certificado o diploma: ' . ($certUp['error'] ?? ''));
                $this->redirect('registro-profesional');
                return;
            }
            $certPath = $certUp['path'];
        }

        UserModel::updateProfile($userId, [
            'nombre'               => $nombre,
            'provincia_id'         => $provinciaId,
            'municipio_id'         => $municipioId,
            'direccion_referencia' => $direccion,
        ]);

        ProviderModel::upsertApplication($userId, [
            'titulo_profesional'        => $titulo,
            'especialidad_clinica'      => $especialidad,
            'biografia'                 => $biografia,
            'anos_experiencia'          => $exp,
            'disponible_hoy'            => $disponibleHoy,
            'disponible_24_7'           => $disponible247,
            'categoria_nivel5'          => $catNivel5,
            'foto_portada'              => $fotoPortadaPath,
            'cedula_numero'             => $cedulaNum,
            'cedula_foto_frontal'       => $cedFrontPath,
            'cedula_foto_reverso'       => $cedBackPath,
            'licencia_clinica_numero'   => $licNum ?: null,
            'licencia_clinica_foto'     => $licFotoPath,
            'certificados_archivo'      => $certPath,
            'acepta_clausula_antipagos' => 1,
        ], $selectedConfigs);

        Session::setFlash('success', 'Solicitud enviada. Nuestro equipo validará tu identidad, certificados y credenciales.');
        $this->redirect('registro-profesional');
    }

    public function apiMunicipios(mixed $provinciaId): void
    {
        $municipios = GeoModel::getMunicipiosByProvincia((int)$provinciaId);
        $this->json(['success' => true, 'municipios' => $municipios]);
    }
}
