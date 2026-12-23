<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\IdeaModel;
use App\Models\UserModel;

/**
 * Panel Administrativo y Curaduría de Banco de Ideas RD
 */
class AdminController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $this->render('admin.index', [
            'title'           => 'Panel Administrativo · Banco de Ideas RD',
            'ideas'           => IdeaModel::getAllForAdmin(),
            'categories'      => IdeaModel::getCategories(),
            'collaborations'  => IdeaModel::getRecentCollaborationsForAdmin(30),
            'users'           => UserModel::getUsersForAdmin(),
            'reports'         => IdeaModel::getReportsForAdmin(),
            'metricsCategory' => IdeaModel::getMetricsByCategory(),
            'metricsProvince' => IdeaModel::getMetricsByProvince(),
            'stages'          => IdeaModel::DEVELOPMENT_STAGES,
            'intentions'      => IdeaModel::COLLABORATION_INTENTIONS,
            'reportReasons'   => IdeaModel::REPORT_REASONS,
        ]);
    }

    public function toggleFeatured(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        IdeaModel::toggleFeatured((int)$id);
        Session::setFlash('success', 'Estado destacado actualizado.');
        $this->redirect('admin');
    }

    public function moderateIdea(string $id, string $status): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        IdeaModel::setModerationStatus((int)$id, $status);
        Session::setFlash('success', 'Estado de moderación actualizado.');
        $this->redirect('admin');
    }

    public function updateCategory(string $id): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        $categoryId = (int)$this->request->input('categoria_id', 0);
        if ($categoryId > 0) {
            IdeaModel::updateCategory((int)$id, $categoryId);
            Session::setFlash('success', 'Categoría de la idea actualizada.');
        }
        $this->redirect('admin');
    }

    public function updateUserStatus(string $id, string $status): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        UserModel::setStatus((int)$id, $status);
        Session::setFlash('success', 'Estado de usuario actualizado.');
        $this->redirect('admin');
    }

    public function updateReport(string $id, string $status): void
    {
        $this->requireAdmin();
        if (!$this->validateCsrf()) {
            return;
        }

        IdeaModel::updateReportStatus((int)$id, $status);
        Session::setFlash('success', 'Denuncia actualizada.');
        $this->redirect('admin');
    }
}
