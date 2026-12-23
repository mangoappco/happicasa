<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\CommunityModel;
use App\Models\GeoModel;
use App\Services\ImageUploader;

/**
 * Controlador de Comunidad y Rescate Animal (Fase 3):
 * Organizaciones, Brigada Vial, Alertas de Rescate y Guías de Cuidados.
 */
class CommunityController extends Controller
{
    public function organizations(): void
    {
        $tipo = $this->request->input('tipo');
        $provinciaId = $this->request->input('provincia');
        $municipioId = $this->request->input('municipio');
        $q = $this->request->input('q');

        $filters = [
            'tipo_org'     => !empty($tipo) ? (string)$tipo : null,
            'provincia_id' => !empty($provinciaId) ? (int)$provinciaId : null,
            'municipio_id' => !empty($municipioId) ? (int)$municipioId : null,
            'q'            => !empty($q) ? (string)$q : null,
        ];

        $items = CommunityModel::searchOrganizations($filters);
        $provincias = GeoModel::getProvincias();
        $municipios = !empty($filters['provincia_id'])
            ? GeoModel::getMunicipiosByProvincia((int)$filters['provincia_id'])
            : [];

        $this->render('community.organizations', [
            'title'      => 'Organizaciones y Refugios en RD - AmorPeludo',
            'items'      => $items,
            'provincias' => $provincias,
            'municipios' => $municipios,
            'filters'    => $filters,
        ]);
    }

    public function organizationDetail(string $slug): void
    {
        $org = CommunityModel::findOrganizationBySlug($slug);
        if (!$org) {
            Session::setFlash('error', 'La organización solicitada no fue encontrada.');
            $this->redirect('organizaciones');
            return;
        }

        $this->render('community.organization_detail', [
            'title' => $org['nombre_org'] . ' - AmorPeludo',
            'org'   => $org,
        ]);
    }

    public function organizationCreateForm(): void
    {
        $this->requireAuth();
        $provincias = GeoModel::getProvincias();
        $user = Session::get('user', []);
        $municipios = !empty($user['provincia_id'])
            ? GeoModel::getMunicipiosByProvincia((int)$user['provincia_id'])
            : [];

        $this->render('community.organization_create', [
            'title'      => 'Registrar Organización o Refugio - AmorPeludo',
            'provincias' => $provincias,
            'municipios' => $municipios,
            'user'       => $user,
        ]);
    }

    public function organizationStore(): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $nombre = trim((string)$this->request->input('nombre_org', ''));
        $tipo = (string)$this->request->input('tipo_org', 'fundacion');
        $rnc = trim((string)$this->request->input('rnc_registro', ''));
        $provinciaId = (int)$this->request->input('provincia_id', 0);
        $municipioId = (int)$this->request->input('municipio_id', 0);
        $direccion = trim((string)$this->request->input('direccion', ''));
        $whatsapp = trim((string)$this->request->input('whatsapp_contacto', ''));
        $descripcion = trim((string)$this->request->input('descripcion', ''));

        if (empty($nombre) || empty($direccion) || empty($whatsapp) || empty($descripcion) || $provinciaId <= 0 || $municipioId <= 0) {
            Session::setFlash('error', 'Completa todos los campos obligatorios de la organización.');
            $this->redirect('organizaciones/registrar');
            return;
        }

        $logoPath = null;
        $logoFile = $this->request->file('logo');
        if ($logoFile && $logoFile['error'] === UPLOAD_ERR_OK) {
            $up = ImageUploader::uploadAndConvertToWebP($logoFile, 'avatars', 600, 85);
            if ($up['success']) {
                $logoPath = $up['path'];
            }
        }

        CommunityModel::createOrganization([
            'usuario_id'        => (int)$this->userId(),
            'nombre_org'        => $nombre,
            'tipo_org'          => in_array($tipo, ['refugio', 'fundacion', 'rescatista_independiente'], true) ? $tipo : 'fundacion',
            'rnc_registro'      => $rnc,
            'provincia_id'      => $provinciaId,
            'municipio_id'      => $municipioId,
            'direccion'         => $direccion,
            'whatsapp_contacto' => $whatsapp,
            'descripcion'       => $descripcion,
            'logo'              => $logoPath,
        ]);

        Session::setFlash('success', 'Organización registrada correctamente en el directorio.');
        $this->redirect('organizaciones');
    }

    public function brigadaVial(): void
    {
        $estado = $this->request->input('estado');
        $provinciaId = $this->request->input('provincia');
        $q = $this->request->input('q');

        $filters = [
            'estado'       => !empty($estado) ? (string)$estado : null,
            'provincia_id' => !empty($provinciaId) ? (int)$provinciaId : null,
            'q'            => !empty($q) ? (string)$q : null,
        ];

        $reports = CommunityModel::getBrigadaReports($filters);
        $provincias = GeoModel::getProvincias();

        $this->render('community.brigada_vial', [
            'title'      => 'Brigada de Levantamiento Vial - AmorPeludo',
            'reports'    => $reports,
            'provincias' => $provincias,
            'filters'    => $filters,
        ]);
    }

    public function brigadaStore(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }

        $provinciaId = (int)$this->request->input('provincia_id', 0);
        $municipioId = (int)$this->request->input('municipio_id', 0);
        $ubicacion = trim((string)$this->request->input('ubicacion_vial', ''));
        $especie = (string)$this->request->input('especie', 'perro');
        $descripcion = trim((string)$this->request->input('descripcion_situacion', ''));

        if ($provinciaId <= 0 || $municipioId <= 0 || empty($ubicacion) || empty($descripcion)) {
            Session::setFlash('error', 'Indica provincia, municipio, ubicación vial exacta y situación.');
            $this->redirect('brigada-vial');
            return;
        }

        $fotoPath = null;
        $fotoFile = $this->request->file('foto_reporte');
        if ($fotoFile && $fotoFile['error'] === UPLOAD_ERR_OK) {
            $up = ImageUploader::uploadAndConvertToWebP($fotoFile, 'reportes', 1200, 85);
            if ($up['success']) {
                $fotoPath = $up['path'];
            }
        }

        CommunityModel::createBrigadaReport([
            'usuario_id'            => $this->userId(),
            'provincia_id'          => $provinciaId,
            'municipio_id'          => $municipioId,
            'ubicacion_vial'        => $ubicacion,
            'especie'               => in_array($especie, ['perro', 'gato', 'otro'], true) ? $especie : 'perro',
            'descripcion_situacion' => $descripcion,
            'foto_reporte'          => $fotoPath,
        ]);

        Session::setFlash('success', 'Reporte vial publicado. Las organizaciones cercanas ya pueden visualizarlo.');
        $this->redirect('brigada-vial');
    }

    public function brigadaUpdateStatus(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $estado = (string)$this->request->input('estado', '');
        if (CommunityModel::updateBrigadaStatus((int)$id, $estado)) {
            Session::setFlash('success', 'Estado del reporte vial actualizado.');
        } else {
            Session::setFlash('error', 'No se pudo actualizar el estado del reporte.');
        }
        $this->redirect('brigada-vial');
    }

    public function alerts(): void
    {
        $tipoAlerta = $this->request->input('tipo_alerta');
        $urgencia = $this->request->input('urgencia');
        $provinciaId = $this->request->input('provincia');
        $q = $this->request->input('q');

        $filters = [
            'tipo_alerta'  => !empty($tipoAlerta) ? (string)$tipoAlerta : null,
            'urgencia'     => !empty($urgencia) ? (string)$urgencia : null,
            'provincia_id' => !empty($provinciaId) ? (int)$provinciaId : null,
            'q'            => !empty($q) ? (string)$q : null,
        ];

        $alerts = CommunityModel::getRescueAlerts($filters);
        $provincias = GeoModel::getProvincias();

        $this->render('community.alerts', [
            'title'      => 'Alertas de Rescate Animal - AmorPeludo',
            'alerts'     => $alerts,
            'provincias' => $provincias,
            'filters'    => $filters,
        ]);
    }

    public function alertStore(): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $tipoAlerta = (string)$this->request->input('tipo_alerta', 'rescate');
        $titulo = trim((string)$this->request->input('titulo', ''));
        $urgencia = (string)$this->request->input('urgencia', 'alta');
        $especie = (string)$this->request->input('especie', 'perro');
        $fechaExtravio = trim((string)$this->request->input('fecha_extravio', ''));
        $provinciaId = (int)$this->request->input('provincia_id', 0);
        $municipioId = (int)$this->request->input('municipio_id', 0);
        $ubicacion = trim((string)$this->request->input('ubicacion_referencia', ''));
        $latitud = trim((string)$this->request->input('latitud', ''));
        $longitud = trim((string)$this->request->input('longitud', ''));
        $telefono = trim((string)$this->request->input('telefono_contacto', ''));
        $descripcion = trim((string)$this->request->input('descripcion', ''));

        if (empty($titulo) || empty($ubicacion) || empty($telefono) || empty($descripcion) || $provinciaId <= 0 || $municipioId <= 0) {
            Session::setFlash('error', 'Completa todos los datos obligatorios de la alerta de rescate.');
            $this->redirect('alertas');
            return;
        }

        $fotoPath = null;
        $fotoFile = $this->request->file('foto_alerta');
        if ($fotoFile && $fotoFile['error'] === UPLOAD_ERR_OK) {
            $up = ImageUploader::uploadAndConvertToWebP($fotoFile, 'reportes', 1200, 85);
            if ($up['success']) {
                $fotoPath = $up['path'];
            }
        }

        CommunityModel::createRescueAlert([
            'usuario_id'           => (int)$this->userId(),
            'tipo_alerta'          => in_array($tipoAlerta, ['rescate', 'desaparecido'], true) ? $tipoAlerta : 'rescate',
            'provincia_id'         => $provinciaId,
            'municipio_id'         => $municipioId,
            'titulo'               => $titulo,
            'urgencia'             => in_array($urgencia, ['alta', 'media'], true) ? $urgencia : 'alta',
            'especie'              => in_array($especie, ['perro', 'gato', 'otro'], true) ? $especie : 'perro',
            'fecha_extravio'       => $fechaExtravio !== '' ? $fechaExtravio : null,
            'descripcion'          => $descripcion,
            'ubicacion_referencia' => $ubicacion,
            'latitud'              => is_numeric($latitud) ? (float)$latitud : null,
            'longitud'             => is_numeric($longitud) ? (float)$longitud : null,
            'telefono_contacto'    => $telefono,
            'foto_alerta'          => $fotoPath,
        ]);

        Session::setFlash('success', 'Alerta de rescate publicada.');
        $this->redirect('alertas');
    }

    public function alertUpdateStatus(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $estado = (string)$this->request->input('estado', '');
        $isAdmin = (($this->currentUser()['rol'] ?? '') === 'admin');
        if (CommunityModel::updateAlertStatus((int)$id, (int)$this->userId(), $isAdmin, $estado)) {
            Session::setFlash('success', 'Estado de la alerta actualizado.');
        } else {
            Session::setFlash('error', 'No tienes permiso para modificar esta alerta.');
        }
        $this->redirect('alertas');
    }

    public function guides(): void
    {
        $tema = $this->request->input('tema');
        $especie = $this->request->input('especie');
        $q = $this->request->input('q');

        $filters = [
            'tema'    => !empty($tema) ? (string)$tema : null,
            'especie' => !empty($especie) ? (string)$especie : null,
            'q'       => !empty($q) ? (string)$q : null,
        ];

        $guides = CommunityModel::getCareGuides($filters);

        $this->render('community.guides', [
            'title'   => 'Guías de Cuidados Animales - AmorPeludo',
            'guides'  => $guides,
            'filters' => $filters,
        ]);
    }

    public function guideDetail(string $slug): void
    {
        $guide = CommunityModel::findGuideBySlug($slug);
        if (!$guide) {
            Session::setFlash('error', 'La guía educativa no fue encontrada.');
            $this->redirect('cuidados');
            return;
        }

        $this->render('community.guide_detail', [
            'title' => $guide['titulo'] . ' - AmorPeludo',
            'guide' => $guide,
        ]);
    }
}
