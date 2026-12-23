<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\AdoptionModel;
use App\Models\GeoModel;
use App\Services\ImageUploader;

/**
 * Controlador de Catálogo de Adopción y Solicitudes Estructuradas (Fase 2)
 */
class AdoptionController extends Controller
{
    public function index(): void
    {
        $provinciaId = $this->request->input('provincia');
        $municipioId = $this->request->input('municipio');
        $especie = $this->request->input('especie');
        $tamano = $this->request->input('tamano');
        $sexo = $this->request->input('sexo');
        $vacunado = $this->request->input('vacunado');
        $esterilizado = $this->request->input('esterilizado');
        $q = $this->request->input('q');

        $filters = [
            'provincia_id' => !empty($provinciaId) ? (int)$provinciaId : null,
            'municipio_id' => !empty($municipioId) ? (int)$municipioId : null,
            'especie'      => !empty($especie) ? (string)$especie : null,
            'tamano'       => !empty($tamano) ? (string)$tamano : null,
            'sexo'         => !empty($sexo) ? (string)$sexo : null,
            'vacunado'     => !empty($vacunado) ? 1 : null,
            'esterilizado' => !empty($esterilizado) ? 1 : null,
            'q'            => !empty($q) ? (string)$q : null,
        ];

        $items = AdoptionModel::search($filters, 24);
        $totalItems = AdoptionModel::countSearch($filters);
        $provincias = GeoModel::getProvincias();
        $municipios = !empty($filters['provincia_id'])
            ? GeoModel::getMunicipiosByProvincia((int)$filters['provincia_id'])
            : [];

        $this->render('adoptions.index', [
            'title'      => 'Adopción Responsable en RD - AmorPeludo',
            'items'      => $items,
            'totalItems' => $totalItems,
            'provincias' => $provincias,
            'municipios' => $municipios,
            'filters'    => $filters,
        ]);
    }

    public function detail(string $slug): void
    {
        $pet = AdoptionModel::findBySlug($slug);
        if (!$pet) {
            Session::setFlash('error', 'La publicación de adopción no fue encontrada.');
            $this->redirect('adopciones');
            return;
        }

        $userId = $this->userId();
        $alreadyApplied = $userId ? AdoptionModel::hasPendingRequest((int)$pet['id'], (int)$userId) : false;

        $this->render('adoptions.detail', [
            'title'          => $pet['nombre_peludo'] . ' en adopción - AmorPeludo',
            'pet'            => $pet,
            'alreadyApplied' => $alreadyApplied,
        ]);
    }

    public function createForm(): void
    {
        $this->requireAuth();
        $provincias = GeoModel::getProvincias();
        $user = Session::get('user', []);
        $municipios = !empty($user['provincia_id'])
            ? GeoModel::getMunicipiosByProvincia((int)$user['provincia_id'])
            : [];

        $this->render('adoptions.create', [
            'title'      => 'Publicar Mascota en Adopción - AmorPeludo',
            'provincias' => $provincias,
            'municipios' => $municipios,
            'user'       => $user,
        ]);
    }

    public function store(): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $nombre = trim((string)$this->request->input('nombre_peludo', ''));
        $especie = (string)$this->request->input('especie', 'perro');
        $raza = trim((string)$this->request->input('raza', ''));
        $tamano = (string)$this->request->input('tamano', 'mediano');
        $sexo = (string)$this->request->input('sexo', 'macho');
        $edad = trim((string)$this->request->input('edad_aprox', ''));
        $provinciaId = (int)$this->request->input('provincia_id', 0);
        $municipioId = (int)$this->request->input('municipio_id', 0);
        $descripcion = trim((string)$this->request->input('descripcion', ''));

        if (empty($nombre) || empty($edad) || empty($descripcion) || $provinciaId <= 0 || $municipioId <= 0) {
            Session::setFlash('error', 'Completa todos los campos obligatorios de la mascota y su ubicación.');
            $this->redirect('adopciones/publicar');
            return;
        }

        $fotoPath = null;
        $fotoFile = $this->request->file('foto_principal');
        if ($fotoFile && $fotoFile['error'] === UPLOAD_ERR_OK) {
            $up = ImageUploader::uploadAndConvertToWebP($fotoFile, 'mascotas', 1200, 85);
            if ($up['success']) {
                $fotoPath = $up['path'];
            }
        } else {
            Session::setFlash('error', 'Sube una fotografía clara del animal en adopción.');
            $this->redirect('adopciones/publicar');
            return;
        }

        AdoptionModel::createPublication([
            'usuario_id'     => (int)$this->userId(),
            'nombre_peludo'  => $nombre,
            'especie'        => in_array($especie, ['perro', 'gato', 'otro'], true) ? $especie : 'perro',
            'raza'           => $raza,
            'tamano'         => in_array($tamano, ['pequeno', 'mediano', 'grande'], true) ? $tamano : 'mediano',
            'sexo'           => in_array($sexo, ['macho', 'hembra'], true) ? $sexo : 'macho',
            'edad_aprox'     => $edad,
            'provincia_id'   => $provinciaId,
            'municipio_id'   => $municipioId,
            'descripcion'    => $descripcion,
            'vacunado'       => $this->request->input('vacunado', 0),
            'desparasitado'  => $this->request->input('desparasitado', 0),
            'esterilizado'   => $this->request->input('esterilizado', 0),
            'foto_principal' => $fotoPath,
        ]);

        Session::setFlash('success', '¡Publicación creada! Ya aparece en el catálogo de adopciones.');
        $this->redirect('adopciones');
    }

    public function apply(string $slug): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $pet = AdoptionModel::findBySlug($slug);
        if (!$pet || !in_array($pet['estado'], ['disponible', 'en_proceso'], true)) {
            Session::setFlash('error', 'Esta mascota ya no acepta nuevas solicitudes de adopción.');
            $this->redirect('adopciones');
            return;
        }

        $userId = (int)$this->userId();
        if ((int)$pet['usuario_id'] === $userId) {
            Session::setFlash('error', 'No puedes enviar una solicitud a tu propia publicación.');
            $this->redirect('adopcion/' . $slug);
            return;
        }

        if (AdoptionModel::hasPendingRequest((int)$pet['id'], $userId)) {
            Session::setFlash('info', 'Ya tienes una solicitud activa para este peludo.');
            $this->redirect('adopcion/' . $slug);
            return;
        }

        $vivienda = (string)$this->request->input('tipo_vivienda', '');
        $patio = (int)$this->request->input('tiene_patio_cerrado', 0);
        $otros = trim((string)$this->request->input('otros_animales', ''));
        $experiencia = trim((string)$this->request->input('experiencia_previa', ''));
        $motivo = trim((string)$this->request->input('motivo_adopcion', ''));

        if (!in_array($vivienda, ['casa_propia', 'casa_alquilada', 'apartamento', 'finca'], true) || empty($experiencia) || empty($motivo)) {
            Session::setFlash('error', 'Completa tu tipo de vivienda, experiencia previa y motivo de adopción.');
            $this->redirect('adopcion/' . $slug);
            return;
        }

        AdoptionModel::createRequest([
            'publicacion_id'      => (int)$pet['id'],
            'solicitante_id'      => $userId,
            'tipo_vivienda'       => $vivienda,
            'tiene_patio_cerrado' => $patio,
            'otros_animales'      => $otros,
            'experiencia_previa'  => $experiencia,
            'motivo_adopcion'     => $motivo,
        ]);

        Session::setFlash('success', 'Solicitud enviada correctamente. El publicador revisará tu perfil.');
        $this->redirect('adopciones/mis-solicitudes');
    }

    public function myRequests(): void
    {
        $this->requireAuth();
        $userId = (int)$this->userId();

        $sent = AdoptionModel::getSentRequestsByUser($userId);
        $received = AdoptionModel::getReceivedRequestsByOwner($userId);

        $this->render('adoptions.requests', [
            'title'    => 'Mis Solicitudes de Adopción - AmorPeludo',
            'sent'     => $sent,
            'received' => $received,
        ]);
    }

    public function updateRequestStatus(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $nuevoEstado = (string)$this->request->input('estado', '');
        $notas = trim((string)$this->request->input('notas_evaluador', ''));

        if (AdoptionModel::updateRequestStatusByOwner((int)$id, (int)$this->userId(), $nuevoEstado, $notas)) {
            Session::setFlash('success', 'Estado de la solicitud actualizado correctamente.');
        } else {
            Session::setFlash('error', 'No se pudo actualizar la solicitud.');
        }

        $this->redirect('adopciones/mis-solicitudes');
    }
}
