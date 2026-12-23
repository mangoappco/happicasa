<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\GeoModel;
use App\Models\IdeaModel;
use App\Models\UserModel;
use App\Services\ImageUploader;

/**
 * Controlador de Perfiles Enriquecidos del Ecosistema HappiCasaRD
 */
class ProfileController extends Controller
{
    public function myProfile(): void
    {
        $this->requireAuth();
        $user = $this->user();
        $profile = UserModel::findById((int)$user['id']);
        $provId = (int)($profile['provincia_id'] ?? 1);

        $this->render('profile.show', [
            'title'          => 'Mi Perfil · Banco de Ideas RD',
            'profile'        => $profile,
            'isOwn'          => true,
            'provincias'     => GeoModel::getProvinces(),
            'municipios'     => GeoModel::getMunicipalities($provId),
            'ideas'          => IdeaModel::getIdeasByUser((int)$user['id']),
            'collaborations' => IdeaModel::getCollaborationsByUser((int)$user['id']),
            'stages'         => IdeaModel::DEVELOPMENT_STAGES,
            'intentions'     => IdeaModel::COLLABORATION_INTENTIONS,
        ]);
    }

    public function updateProfile(): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $user = $this->user();
        $nombre = trim((string)$this->request->input('nombre', ''));
        if ($nombre === '') {
            Session::setFlash('error', 'El nombre no puede quedar vacío.');
            $this->redirect('perfil');
            return;
        }

        $avatarPath = null;
        if (!empty($_FILES['avatar']['tmp_name'])) {
            $avatarPath = ImageUploader::uploadAsWebp($_FILES['avatar'], 'avatars', 400, 82);
        }

        UserModel::updateProfile((int)$user['id'], [
            'nombre'        => $nombre,
            'provincia_id'  => (int)$this->request->input('provincia_id', 1),
            'municipio_id'  => (int)$this->request->input('municipio_id', 1),
            'areas_interes' => trim((string)$this->request->input('areas_interes', '')),
            'habilidades'   => trim((string)$this->request->input('habilidades', '')),
            'biografia'     => trim((string)$this->request->input('biografia', '')),
            'avatar'        => $avatarPath,
        ]);

        $fresh = UserModel::findById((int)$user['id']);
        if ($fresh) {
            Session::set('user', $fresh);
        }

        Session::setFlash('success', 'Perfil actualizado correctamente.');
        $this->redirect('perfil');
    }

    public function member(string $id): void
    {
        $profile = UserModel::findById((int)$id);
        if (!$profile) {
            http_response_code(404);
            Session::setFlash('error', 'Miembro no encontrado.');
            $this->redirect('ideas');
            return;
        }

        $authUser = $this->user();
        $isOwn = $authUser && (int)$authUser['id'] === (int)$profile['id'];

        $this->render('profile.show', [
            'title'          => $profile['nombre'] . ' · Banco de Ideas RD',
            'profile'        => $profile,
            'isOwn'          => $isOwn,
            'provincias'     => $isOwn ? GeoModel::getProvinces() : [],
            'municipios'     => $isOwn ? GeoModel::getMunicipalities((int)($profile['provincia_id'] ?? 1)) : [],
            'ideas'          => IdeaModel::getIdeasByUser((int)$profile['id']),
            'collaborations' => IdeaModel::getCollaborationsByUser((int)$profile['id']),
            'stages'         => IdeaModel::DEVELOPMENT_STAGES,
            'intentions'     => IdeaModel::COLLABORATION_INTENTIONS,
        ]);
    }
}
