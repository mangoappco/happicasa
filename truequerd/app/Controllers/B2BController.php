<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\B2BModel;
use App\Models\BarterModel;
use App\Models\GeoModel;
use App\Models\UserModel;

/**
 * Controlador de Comercios B2B / Negocios Locales Verificados (Fase 2 - M1)
 */
class B2BController extends Controller
{
    /**
     * Directorio público de Comercios Locales B2B en RD
     */
    public function directory(): void
    {
        $provinciaId = $this->request->input('provincia');
        $q = $this->request->input('q');

        $provIdInt = !empty($provinciaId) ? (int)$provinciaId : null;
        $searchStr = !empty($q) ? (string)$q : null;

        $stores = B2BModel::getAllActiveStores($provIdInt, $searchStr);
        $provincias = GeoModel::getProvincias();

        $this->render('b2b/directory', [
            'title'      => 'Comercios Locales Verificados - TruequeRD',
            'stores'     => $stores,
            'provincias' => $provincias,
            'filters'    => [
                'provincia_id' => $provIdInt,
                'q'            => $searchStr
            ]
        ]);
    }

    /**
     * Vitrina pública de un Comercio B2B
     */
    public function store(string $slug): void
    {
        $store = B2BModel::findStoreBySlug($slug);
        if (!$store) {
            Session::setFlash('error', 'El comercio solicitado no existe o no está activo.');
            $this->redirect('comercios');
            return;
        }

        $items = B2BModel::getStorePublications((int)$store['id']);
        $reviews = BarterModel::getUserReviews((int)$store['id']);

        $this->render('b2b/store', [
            'title'   => $store['nombre_comercio'] . ' - Comercio Verificado TruequeRD',
            'store'   => $store,
            'items'   => $items,
            'reviews' => $reviews
        ]);
    }

    /**
     * Formulario de registro / gestión de Comercio B2B
     */
    public function applyForm(): void
    {
        $this->requireAuth();
        $userId = (int)$this->user()['id'];
        $user = UserModel::findById($userId);

        $this->render('b2b/apply', [
            'title' => 'Cuenta Comercio Local (B2B) - TruequeRD',
            'user'  => $user
        ]);
    }

    /**
     * Procesa la solicitud de registro como Comercio B2B
     */
    public function submitApplication(): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$this->userId();

        $nombreComercio = trim((string)$this->request->input('nombre_comercio', ''));
        $rnc = preg_replace('/[^0-9-]/', '', (string)$this->request->input('rnc_comercio', ''));
        $categoria = trim((string)$this->request->input('b2b_categoria', ''));
        $horario = trim((string)$this->request->input('b2b_horario', ''));
        $whatsapp = trim((string)$this->request->input('b2b_whatsapp', ''));

        if (mb_strlen($nombreComercio) < 3) {
            Session::setFlash('error', 'El nombre comercial debe tener al menos 3 caracteres.');
            $this->redirect('perfil/comercio');
            return;
        }

        if (strlen(preg_replace('/\D/', '', $rnc)) < 9) {
            Session::setFlash('error', 'Ingresa un RNC o Cédula comercial válida (mínimo 9 dígitos).');
            $this->redirect('perfil/comercio');
            return;
        }

        if (empty($categoria) || empty($horario)) {
            Session::setFlash('error', 'Completa el rubro y el horario de atención de tu negocio.');
            $this->redirect('perfil/comercio');
            return;
        }

        $saved = B2BModel::submitApplication($userId, [
            'nombre_comercio' => $nombreComercio,
            'rnc_comercio'    => $rnc,
            'b2b_categoria'   => $categoria,
            'b2b_horario'     => $horario,
            'b2b_whatsapp'    => $whatsapp
        ]);

        if ($saved) {
            Session::setFlash('success', 'Solicitud de Comercio Local B2B enviada correctamente. Nuestro equipo la revisará en breve.');
        } else {
            Session::setFlash('error', 'No se pudo procesar tu solicitud. Inténtalo de nuevo.');
        }

        $this->redirect('perfil/comercio');
    }
}
