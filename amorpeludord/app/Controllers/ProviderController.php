<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\GeoModel;
use App\Models\ProviderModel;
use App\Models\UserModel;
use App\Services\ImageUploader;
use App\Services\PrivateDocumentUploader;

/**
 * Controlador de Catálogo, Detalle y Registro de Proveedores de Servicios Animales (Fase 1)
 */
class ProviderController extends Controller
{
    public function index(): void
    {
        $provinciaId = $this->request->input('provincia');
        $municipioId = $this->request->input('municipio');
        $categoriaId = $this->request->input('categoria');
        $especie = $this->request->input('especie');
        $disponibleHoy = $this->request->input('disponible_hoy');
        $q = $this->request->input('q');

        $filters = [
            'provincia_id'   => !empty($provinciaId) ? (int)$provinciaId : null,
            'municipio_id'   => !empty($municipioId) ? (int)$municipioId : null,
            'categoria_id'   => !empty($categoriaId) ? (int)$categoriaId : null,
            'especie'        => !empty($especie) ? (string)$especie : null,
            'disponible_hoy' => !empty($disponibleHoy) ? 1 : null,
            'q'              => !empty($q) ? (string)$q : null
        ];

        $items = ProviderModel::search($filters, 24);
        $totalItems = ProviderModel::countSearch($filters);

        $provincias = GeoModel::getProvincias();
        $municipios = !empty($filters['provincia_id'])
            ? GeoModel::getMunicipiosByProvincia((int)$filters['provincia_id'])
            : [];
        $categorias = ProviderModel::getCategories();

        $this->render('providers.index', [
            'title'      => 'Proveedores de Servicios Animales en RD - AmorPeludo',
            'items'      => $items,
            'totalItems' => $totalItems,
            'provincias' => $provincias,
            'municipios' => $municipios,
            'categorias' => $categorias,
            'filters'    => $filters
        ]);
    }

    public function detail(string $slug): void
    {
        $provider = ProviderModel::findBySlug($slug);
        if (!$provider || $provider['verificacion_estado'] !== 'aprobado') {
            Session::setFlash('error', 'El perfil del proveedor no está disponible.');
            $this->redirect('catalogo');
            return;
        }

        $this->render('providers.detail', [
            'title'    => $provider['titulo_profesional'] . ' - AmorPeludo',
            'provider' => $provider
        ]);
    }

    public function registerForm(): void
    {
        $this->requireAuth();
        $userId = (int)$this->userId();
        $user = UserModel::findById($userId);
        $provider = ProviderModel::findByUserId($userId);

        $provincias = GeoModel::getProvincias();
        $municipios = !empty($user['provincia_id'])
            ? GeoModel::getMunicipiosByProvincia((int)$user['provincia_id'])
            : [];
        $categorias = ProviderModel::getCategories();

        $this->render('providers.register', [
            'title'      => 'Ofrecer Servicios Animales y Verificación - AmorPeludo',
            'user'       => $user,
            'provider'   => $provider,
            'provincias' => $provincias,
            'municipios' => $municipios,
            'categorias' => $categorias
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
        $descripcion = trim((string)$this->request->input('descripcion_servicio', ''));
        $tarifa = (float)$this->request->input('tarifa_desde_rd', 0);
        $modalidad = (string)$this->request->input('modalidad_tarifa', 'por_visita');
        $exp = (int)$this->request->input('anos_experiencia', 1);
        $categoriasSel = array_map('intval', (array)$this->request->input('categorias', []));

        $aceptaPerros = (int)$this->request->input('acepta_perros', 0);
        $aceptaGatos = (int)$this->request->input('acepta_gatos', 0);
        $aceptaOtros = (int)$this->request->input('acepta_otros', 0);
        $disponibleHoy = (int)$this->request->input('disponible_hoy', 0);

        $cedulaNum = preg_replace('/[^0-9-]/', '', (string)$this->request->input('cedula_numero', ''));
        $licenciaNum = trim((string)$this->request->input('licencia_vet_numero', ''));

        if (empty($nombre) || $provinciaId <= 0 || $municipioId <= 0) {
            Session::setFlash('error', 'Completa tu nombre, provincia y municipio de cobertura.');
            $this->redirect('soy-proveedor');
            return;
        }

        if (empty($titulo) || empty($descripcion) || empty($categoriasSel)) {
            Session::setFlash('error', 'Selecciona al menos un servicio y completa tu título y descripción.');
            $this->redirect('soy-proveedor');
            return;
        }

        if (strlen(preg_replace('/\D/', '', $cedulaNum)) < 11) {
            Session::setFlash('error', 'Ingresa un número de Cédula Dominicana válido (11 dígitos).');
            $this->redirect('soy-proveedor');
            return;
        }

        // Verificar si seleccionó "Veterinaria a domicilio" (requiere_licencia_vet = 1)
        $allCats = ProviderModel::getCategories();
        $esVeterinario = 0;
        foreach ($allCats as $cat) {
            if (in_array((int)$cat['id'], $categoriasSel, true) && (int)$cat['requiere_licencia_vet'] === 1) {
                $esVeterinario = 1;
                break;
            }
        }

        if ($esVeterinario && empty($licenciaNum)) {
            Session::setFlash('error', 'Seleccionaste Veterinaria a domicilio: el número de Licencia / Exequátur Veterinario es obligatorio.');
            $this->redirect('soy-proveedor');
            return;
        }

        // Subir imágenes obligatorias (o conservar existentes si es actualización)
        $cedFrontPath = null;
        $cedFrontFile = $this->request->file('cedula_foto_frontal');
        if ($cedFrontFile && $cedFrontFile['error'] === UPLOAD_ERR_OK) {
            $up = ImageUploader::uploadAndConvertToWebP($cedFrontFile, 'cedulas', 1200, 85);
            if ($up['success']) $cedFrontPath = $up['path'];
        } elseif (!$existing) {
            Session::setFlash('error', 'Debes subir la foto frontal de tu Cédula de Identidad.');
            $this->redirect('soy-proveedor');
            return;
        }

        $cedBackPath = null;
        $cedBackFile = $this->request->file('cedula_foto_reverso');
        if ($cedBackFile && $cedBackFile['error'] === UPLOAD_ERR_OK) {
            $up = ImageUploader::uploadAndConvertToWebP($cedBackFile, 'cedulas', 1200, 85);
            if ($up['success']) $cedBackPath = $up['path'];
        } elseif (!$existing) {
            Session::setFlash('error', 'Debes subir la foto dorsal (reverso) de tu Cédula de Identidad.');
            $this->redirect('soy-proveedor');
            return;
        }

        $licFotoPath = null;
        $licFile = $this->request->file('licencia_vet_foto');
        if ($licFile && $licFile['error'] === UPLOAD_ERR_OK) {
            $up = ImageUploader::uploadAndConvertToWebP($licFile, 'licencias', 1200, 85);
            if ($up['success']) $licFotoPath = $up['path'];
        } elseif ($esVeterinario && empty($existing['licencia_vet_foto'])) {
            Session::setFlash('error', 'Para ofrecer Veterinaria a domicilio debes adjuntar la foto de tu Licencia / Exequátur.');
            $this->redirect('soy-proveedor');
            return;
        }

        $portadaPath = null;
        $portadaFile = $this->request->file('foto_portada');
        if ($portadaFile && $portadaFile['error'] === UPLOAD_ERR_OK) {
            $up = ImageUploader::uploadAndConvertToWebP($portadaFile, 'servicios', 1200, 84);
            if ($up['success']) $portadaPath = $up['path'];
        }

        $certPath = null;
        $certFile = $this->request->file('certificados_archivo');
        if ($certFile && ($certFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $certUp = PrivateDocumentUploader::upload($certFile, 'certificados');
            if (!$certUp['success']) {
                Session::setFlash('error', 'Error en certificado o diploma: ' . ($certUp['error'] ?? ''));
                $this->redirect('soy-proveedor');
                return;
            }
            $certPath = $certUp['path'];
        }

        UserModel::updateBasicInfo($userId, [
            'nombre'               => $nombre,
            'provincia_id'         => $provinciaId,
            'municipio_id'         => $municipioId,
            'direccion_referencia' => $direccion
        ]);

        ProviderModel::upsertApplication($userId, [
            'titulo_profesional'   => $titulo,
            'descripcion_servicio' => $descripcion,
            'tarifa_desde_rd'      => max(0, $tarifa),
            'modalidad_tarifa'     => in_array($modalidad, ['por_hora', 'por_dia', 'por_visita', 'por_servicio'], true) ? $modalidad : 'por_visita',
            'anos_experiencia'     => max(1, $exp),
            'acepta_perros'        => $aceptaPerros ? 1 : 0,
            'acepta_gatos'         => $aceptaGatos ? 1 : 0,
            'acepta_otros'         => $aceptaOtros ? 1 : 0,
            'disponible_hoy'       => $disponibleHoy ? 1 : 0,
            'foto_portada'         => $portadaPath,
            'cedula_numero'        => $cedulaNum,
            'cedula_foto_frontal'  => $cedFrontPath,
            'cedula_foto_reverso'  => $cedBackPath,
            'es_veterinario'       => $esVeterinario,
            'licencia_vet_numero'  => $esVeterinario ? $licenciaNum : null,
            'licencia_vet_foto'    => $esVeterinario ? $licFotoPath : null,
            'certificados_archivo' => $certPath,
        ], $categoriasSel);

        // Refrescar sesión
        $sessionUser = Session::get('user');
        $sessionUser['nombre'] = $nombre;
        $sessionUser['provincia_id'] = $provinciaId;
        $sessionUser['municipio_id'] = $municipioId;
        Session::set('user', $sessionUser);

        Session::setFlash('success', '¡Solicitud enviada! Tu perfil y documentos están en revisión por el equipo de AmorPeludo.');
        $this->redirect('soy-proveedor');
    }

    public function apiMunicipios(mixed $provinciaId): void
    {
        $municipios = GeoModel::getMunicipiosByProvincia((int)$provinciaId);
        $this->json(['success' => true, 'municipios' => $municipios]);
    }
}
