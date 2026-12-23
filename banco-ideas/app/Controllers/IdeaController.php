<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\GeoModel;
use App\Models\IdeaModel;
use App\Services\AttachmentUploader;
use App\Services\IdeaHashService;
use App\Services\ImageUploader;

/**
 * Controlador Principal de Banco de Ideas RD
 */
class IdeaController extends Controller
{
    public function index(): void
    {
        $filters = [
            'q'                 => trim((string)$this->request->input('q', '')),
            'categoria_id'      => (int)$this->request->input('categoria', 0),
            'provincia_id'      => (int)$this->request->input('provincia', 0),
            'municipio_id'      => (int)$this->request->input('municipio', 0),
            'estado_desarrollo' => trim((string)$this->request->input('estado', '')),
            'orden'             => trim((string)$this->request->input('orden', 'destacadas')),
        ];

        $categories = IdeaModel::getCategories();
        $provincias = GeoModel::getProvinces();
        $municipios = $filters['provincia_id'] > 0 ? GeoModel::getMunicipalities($filters['provincia_id']) : [];
        $featuredIdeas = IdeaModel::getFeaturedIdeas(3);
        $ideas = IdeaModel::search($filters);

        $this->render('ideas.index', [
            'title'         => 'Banco de Ideas RD · HappiCasaRD',
            'categories'    => $categories,
            'provincias'    => $provincias,
            'municipios'    => $municipios,
            'featuredIdeas' => $featuredIdeas,
            'ideas'         => $ideas,
            'stages'        => IdeaModel::DEVELOPMENT_STAGES,
            'filters'       => $filters,
        ]);
    }

    public function detail(string $slug): void
    {
        $idea = IdeaModel::findBySlug($slug);
        if (!$idea) {
            http_response_code(404);
            Session::setFlash('error', 'La idea solicitada no fue encontrada.');
            $this->redirect('ideas');
            return;
        }

        $user = $this->user();
        $viewerId = (int)($user['id'] ?? 0);
        $isAdmin = ($user['rol'] ?? '') === 'admin';
        $isOwner = $viewerId > 0 && (int)$idea['usuario_id'] === $viewerId;

        if ($idea['estado_moderacion'] !== 'aprobada' && !$isOwner && !$isAdmin) {
            http_response_code(404);
            Session::setFlash('error', 'Esta publicación se encuentra en moderación.');
            $this->redirect('ideas');
            return;
        }

        $canViewPrivate = IdeaModel::canViewPrivateParts((int)$idea['id'], $viewerId, $isAdmin);
        $hasVoted = IdeaModel::hasVoted((int)$idea['id'], $viewerId);
        $attachments = IdeaModel::getAttachments((int)$idea['id']);
        $collaborations = IdeaModel::getCollaborationsForIdea((int)$idea['id']);
        $bitacora = IdeaModel::getBitacora((int)$idea['id']);

        $approvedTeam = array_filter($collaborations, static fn(array $c): bool => $c['estado'] === 'aprobada');

        $this->render('ideas.detail', [
            'title'          => $idea['titulo'] . ' · Banco de Ideas RD',
            'idea'           => $idea,
            'canViewPrivate' => $canViewPrivate,
            'isOwner'        => $isOwner,
            'isAdmin'        => $isAdmin,
            'hasVoted'       => $hasVoted,
            'attachments'    => $attachments,
            'collaborations' => $collaborations,
            'approvedTeam'   => $approvedTeam,
            'bitacora'       => $bitacora,
            'stages'         => IdeaModel::DEVELOPMENT_STAGES,
            'intentions'     => IdeaModel::COLLABORATION_INTENTIONS,
            'milestoneTypes' => IdeaModel::MILESTONE_TYPES,
            'reportReasons'  => IdeaModel::REPORT_REASONS,
        ]);
    }

    public function createForm(): void
    {
        $this->requireAuth();

        $provincias = GeoModel::getProvinces();
        $firstProvId = (int)($provincias[0]['id'] ?? 1);
        $this->render('ideas.create', [
            'title'         => 'Publicar Idea · Banco de Ideas RD',
            'categories'    => IdeaModel::getCategories(),
            'subcategories' => IdeaModel::getSubcategories(),
            'provincias'    => $provincias,
            'municipios'    => GeoModel::getMunicipalities($firstProvId),
            'stages'        => IdeaModel::DEVELOPMENT_STAGES,
        ]);
    }

    public function store(): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $user = $this->user();
        $avisoLegal = (int)$this->request->input('aviso_legal_aceptado', 0);
        if ($avisoLegal !== 1) {
            Session::setFlash('error', 'Debes aceptar el aviso legal de autoría y sello técnico antes de publicar.');
            $this->redirect('publicar-idea');
            return;
        }

        $titulo = trim((string)$this->request->input('titulo', ''));
        $descripcion = trim((string)$this->request->input('descripcion_general', ''));
        $problema = trim((string)$this->request->input('problema_resuelve', ''));
        $solucion = trim((string)$this->request->input('solucion_propuesta', ''));
        $visibility = (string)$this->request->input('visibility_mode', 'resumen_publico');
        $estado = (string)$this->request->input('estado_desarrollo', 'idea_inicial');

        if ($titulo === '' || $descripcion === '' || $problema === '' || $solucion === '') {
            Session::setFlash('error', 'Completa todos los campos obligatorios de tu idea.');
            $this->redirect('publicar-idea');
            return;
        }

        if (!in_array($visibility, ['resumen_publico', 'abierta_completa'], true)) {
            $visibility = 'resumen_publico';
        }
        if (!isset(IdeaModel::DEVELOPMENT_STAGES[$estado])) {
            $estado = 'idea_inicial';
        }

        $baseSlug = $this->slugify($titulo);
        $slug = $baseSlug;
        $counter = 2;
        while (IdeaModel::slugExists($slug)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $timestamp = date('Y-m-d H:i:s');
        $ideaHash = IdeaHashService::generate((int)$user['id'], $titulo, $problema, $solucion, $timestamp);

        $coverPath = null;
        if (!empty($_FILES['imagen_portada']['tmp_name'])) {
            $coverPath = ImageUploader::uploadAsWebp($_FILES['imagen_portada'], 'ideas', 1200, 82);
        }

        $ideaId = IdeaModel::create([
            'usuario_id'           => (int)$user['id'],
            'categoria_id'         => (int)$this->request->input('categoria_id', 1),
            'subcategoria_id'      => (int)$this->request->input('subcategoria_id', 0),
            'provincia_id'         => (int)$this->request->input('provincia_id', 1),
            'municipio_id'         => (int)$this->request->input('municipio_id', 1),
            'titulo'               => $titulo,
            'slug'                 => $slug,
            'descripcion_general'  => $descripcion,
            'problema_resuelve'    => $problema,
            'solucion_propuesta'   => $solucion,
            'visibility_mode'      => $visibility,
            'necesidades_trueque'  => trim((string)$this->request->input('necesidades_trueque', '')),
            'estado_desarrollo'    => $estado,
            'aviso_legal_aceptado' => 1,
            'idea_hash'            => $ideaHash,
            'hash_timestamp'       => $timestamp,
            'imagen_portada'       => $coverPath,
        ]);

        if (!empty($_FILES['adjunto_documento']['tmp_name'])) {
            $att = AttachmentUploader::uploadAttachment($_FILES['adjunto_documento']);
            if ($att) {
                $isPrivate = ($visibility === 'resumen_publico') ? 1 : (int)$this->request->input('adjunto_privado', 1);
                IdeaModel::addAttachment($ideaId, $att, $isPrivate ? 1 : 0);
            }
        }

        Session::setFlash('success', 'Idea publicada con sello técnico SHA-256 de autoría registrado.');
        $this->redirect('idea/' . $slug);
    }

    public function vote(string $slug): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $idea = IdeaModel::findBySlug($slug);
        if (!$idea) {
            $this->redirect('ideas');
            return;
        }

        $user = $this->user();
        $added = IdeaModel::toggleVote((int)$idea['id'], (int)$user['id']);
        Session::setFlash('success', $added ? 'Has apoyado esta idea.' : 'Has retirado tu apoyo.');
        $this->redirect('idea/' . $slug);
    }

    public function collaborate(string $slug): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $idea = IdeaModel::findBySlug($slug);
        if (!$idea) {
            $this->redirect('ideas');
            return;
        }

        $user = $this->user();
        if ((int)$idea['usuario_id'] === (int)$user['id']) {
            Session::setFlash('error', 'No puedes enviarte una solicitud de colaboración a tu propia idea.');
            $this->redirect('idea/' . $slug);
            return;
        }

        $intencion = (string)$this->request->input('intencion', 'me_interesa');
        $mensaje = trim((string)$this->request->input('mensaje', ''));
        if (!isset(IdeaModel::COLLABORATION_INTENTIONS[$intencion]) || $mensaje === '') {
            Session::setFlash('error', 'Selecciona una intención y escribe un mensaje para el creador.');
            $this->redirect('idea/' . $slug);
            return;
        }

        IdeaModel::addCollaboration((int)$idea['id'], (int)$user['id'], $intencion, $mensaje);
        Session::setFlash('success', 'Solicitud de colaboración enviada. Tu contacto permanecerá privado hasta ser aprobada.');
        $this->redirect('idea/' . $slug);
    }

    public function updateCollaboration(string $slug, string $collabId, string $decision): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $user = $this->user();
        $isAdmin = ($user['rol'] ?? '') === 'admin';
        $status = $decision === 'aprobar' ? 'aprobada' : 'rechazada';
        IdeaModel::updateCollaborationStatus((int)$collabId, (int)$user['id'], $status, $isAdmin);
        Session::setFlash('success', $status === 'aprobada' ? 'Colaborador aprobado.' : 'Solicitud rechazada.');
        $this->redirect('idea/' . $slug);
    }

    public function addBitacora(string $slug): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $idea = IdeaModel::findBySlug($slug);
        if (!$idea) {
            $this->redirect('ideas');
            return;
        }

        $user = $this->user();
        if ((int)$idea['usuario_id'] !== (int)$user['id'] && ($user['rol'] ?? '') !== 'admin') {
            Session::setFlash('error', 'Solo el creador puede publicar hitos en la bitácora.');
            $this->redirect('idea/' . $slug);
            return;
        }

        $tipo = (string)$this->request->input('tipo_hito', 'avance_logrado');
        $titulo = trim((string)$this->request->input('titulo_hito', ''));
        $detalle = trim((string)$this->request->input('detalle_hito', ''));
        if (!isset(IdeaModel::MILESTONE_TYPES[$tipo]) || $titulo === '' || $detalle === '') {
            Session::setFlash('error', 'Completa el tipo de hito, título y detalle de la bitácora.');
            $this->redirect('idea/' . $slug);
            return;
        }

        IdeaModel::addBitacoraEntry((int)$idea['id'], (int)$user['id'], $tipo, $titulo, $detalle);
        Session::setFlash('success', 'Hito publicado en la bitácora de evolución.');
        $this->redirect('idea/' . $slug);
    }

    public function updateStage(string $slug): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $idea = IdeaModel::findBySlug($slug);
        if (!$idea) {
            $this->redirect('ideas');
            return;
        }

        $user = $this->user();
        $isAdmin = ($user['rol'] ?? '') === 'admin';
        $stage = (string)$this->request->input('estado_desarrollo', '');
        if (!IdeaModel::updateDevelopmentStage((int)$idea['id'], (int)$user['id'], $stage, $isAdmin)) {
            Session::setFlash('error', 'No se pudo actualizar el estado de desarrollo.');
            $this->redirect('idea/' . $slug);
            return;
        }

        Session::setFlash('success', 'Estado de desarrollo actualizado.');
        $this->redirect('idea/' . $slug);
    }

    public function updateImage(string $slug): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $idea = IdeaModel::findBySlug($slug);
        if (!$idea) {
            $this->redirect('ideas');
            return;
        }

        $user = $this->user();
        $isAdmin = ($user['rol'] ?? '') === 'admin';
        if ((int)$idea['usuario_id'] !== (int)$user['id'] && !$isAdmin) {
            Session::setFlash('error', 'No tienes permiso para editar la imagen de esta idea.');
            $this->redirect('idea/' . $slug);
            return;
        }

        if (empty($_FILES['imagen_portada']['tmp_name'])) {
            Session::setFlash('error', 'Selecciona una imagen válida (JPG, PNG o WebP).');
            $this->redirect('idea/' . $slug);
            return;
        }

        $path = ImageUploader::uploadAsWebp($_FILES['imagen_portada'], 'ideas', 1200, 82);
        if (!$path) {
            Session::setFlash('error', 'No se pudo procesar la imagen. Verifica formato y tamaño.');
            $this->redirect('idea/' . $slug);
            return;
        }

        IdeaModel::updateCoverImage((int)$idea['id'], (int)$user['id'], $path, $isAdmin);
        Session::setFlash('success', 'Imagen de portada actualizada correctamente.');
        $this->redirect('idea/' . $slug);
    }

    public function report(string $slug): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $idea = IdeaModel::findBySlug($slug);
        if (!$idea) {
            $this->redirect('ideas');
            return;
        }

        $user = $this->user();
        $motivo = (string)$this->request->input('motivo', 'plagio');
        $detalle = trim((string)$this->request->input('detalle', ''));
        if (!isset(IdeaModel::REPORT_REASONS[$motivo]) || $detalle === '') {
            Session::setFlash('error', 'Indica el motivo y el detalle de tu denuncia.');
            $this->redirect('idea/' . $slug);
            return;
        }

        IdeaModel::addReport((int)$idea['id'], (int)$user['id'], $motivo, $detalle);
        Session::setFlash('success', 'Denuncia enviada al equipo de moderación.');
        $this->redirect('idea/' . $slug);
    }

    public function apiSubcategorias(string $categoryId): void
    {
        $this->json([
            'subcategorias' => IdeaModel::getSubcategories((int)$categoryId),
        ]);
    }

    public function apiMunicipios(string $provinceId): void
    {
        $this->json([
            'municipios' => GeoModel::getMunicipalities((int)$provinceId),
        ]);
    }

    private function slugify(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');
        $map = ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n', 'ü' => 'u'];
        $text = strtr($text, $map);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? 'idea';
        return trim($text, '-') ?: 'idea';
    }
}
