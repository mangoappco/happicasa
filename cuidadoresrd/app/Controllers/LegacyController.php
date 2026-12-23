<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\GeoModel;
use App\Models\LegacyModel;
use App\Models\UserModel;

/**
 * Controlador Nivel 5: Homenajes de Vida
 * Directorio especializado de servicios fúnebres, diseño de despedidas a medida y aniversarios.
 */
class LegacyController extends Controller
{
    public function index(): void
    {
        $categoria = trim((string)$this->request->input('categoria', ''));
        $provinciaId = (int)$this->request->input('provincia_id', 0);
        $solo247 = !empty($this->request->input('solo_24_7', ''));

        $categories = LegacyModel::getCategories();
        if ($categoria !== '' && !array_key_exists($categoria, $categories)) {
            $categoria = '';
        }

        $specialists = LegacyModel::searchSpecialists([
            'categoria'       => $categoria,
            'provincia_id'    => $provinciaId,
            'disponible_24_7' => $solo247,
        ]);
        $insumos = LegacyModel::getInsumos($provinciaId > 0 ? $provinciaId : null);
        $provincias = GeoModel::getProvincias();

        $this->render('legacy.index', [
            'title'       => 'Homenajes de Vida · Directorio Especializado - CuidadoresRD',
            'categories'  => $categories,
            'specialists' => $specialists,
            'insumos'     => $insumos,
            'provincias'  => $provincias,
            'filters'     => [
                'categoria'    => $categoria,
                'provincia_id' => $provinciaId,
                'solo_24_7'    => $solo247,
            ],
        ]);
    }

    public function designForm(): void
    {
        $provincias = GeoModel::getProvincias();
        $user = Session::get('user', []);
        $hasHistory = !empty($user['id']) ? UserModel::hasCareHistory((int)$user['id']) : false;
        $municipios = !empty($user['provincia_id'])
            ? GeoModel::getMunicipiosByProvincia((int)$user['provincia_id'])
            : [];
        $insumos = LegacyModel::getInsumos();
        $categories = LegacyModel::getCategories();
        $selectedInsumo = (int)$this->request->input('insumo_id', 0);

        $this->render('legacy.design', [
            'title'          => 'Diseña la Despedida a su Medida · Homenajes de Vida - CuidadoresRD',
            'provincias'     => $provincias,
            'municipios'     => $municipios,
            'user'           => $user,
            'hasCareHistory' => $hasHistory,
            'insumos'        => $insumos,
            'categories'     => $categories,
            'selectedInsumo' => $selectedInsumo,
        ]);
    }

    public function storeDesign(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }

        $nombre = trim((string)$this->request->input('nombre_solicitante', ''));
        $telefono = trim((string)$this->request->input('telefono_contacto', ''));
        $provinciaId = (int)$this->request->input('provincia_id', 0);
        $municipioId = (int)$this->request->input('municipio_id', 0);
        $estilo = (string)$this->request->input('estilo_despedida', 'intima_hogar');
        $insumoId = (int)$this->request->input('insumo_id', 0);
        $personalizacion = trim((string)$this->request->input('personalizacion_ataud', ''));
        $servicios = (array)$this->request->input('servicios_requeridos', []);
        $urgencia = (string)$this->request->input('urgencia', 'programada');
        $detalles = trim((string)$this->request->input('detalles_adicionales', ''));

        $validEstilos = ['intima_hogar', 'naturaleza_espacio', 'celebracion_vida', 'tradicional_espiritual'];
        if (!in_array($estilo, $validEstilos, true)) {
            $estilo = 'intima_hogar';
        }
        if (!in_array($urgencia, ['inmediata_24_7', 'programada'], true)) {
            $urgencia = 'programada';
        }

        if (empty($nombre) || empty($telefono) || $provinciaId <= 0 || $municipioId <= 0 || empty($servicios)) {
            Session::setFlash('error', 'Completa tus datos de contacto, ubicación y selecciona al menos un servicio requerido.');
            $this->redirect('homenajes-de-vida/disenar');
            return;
        }

        // Calcular tarifa base referencial según servicios e insumo seleccionado
        $tarifaBase = 8000.00;
        if ($insumoId > 0) {
            foreach (LegacyModel::getInsumos() as $ins) {
                if ((int)$ins['id'] === $insumoId) {
                    $tarifaBase += (float)$ins['precio_referencial_rd'];
                    break;
                }
            }
        }

        $userId = $this->userId();
        $isActive = !empty($this->request->input('es_familia_activa', 0))
            || ($userId ? UserModel::hasCareHistory((int)$userId) : false);

        LegacyModel::createDesign([
            'usuario_id'            => $userId,
            'nombre_solicitante'    => $nombre,
            'telefono_contacto'     => $telefono,
            'provincia_id'          => $provinciaId,
            'municipio_id'          => $municipioId,
            'estilo_despedida'      => $estilo,
            'insumo_id'             => $insumoId > 0 ? $insumoId : null,
            'personalizacion_ataud' => $personalizacion,
            'servicios_requeridos'  => array_values(array_filter(array_map('strval', $servicios))),
            'urgencia'              => $urgencia,
            'es_familia_activa'     => $isActive ? 1 : 0,
            'tarifa_base_rd'        => $tarifaBase,
            'detalles_adicionales'  => $detalles,
        ]);

        Session::setFlash('success', 'Hemos recibido el diseño de despedida. Un coordinador de Homenajes de Vida te contactará con serenidad y prioridad.');
        $this->redirect('homenajes-de-vida');
    }

    public function anniversaryForm(): void
    {
        $provincias = GeoModel::getProvincias();
        $user = Session::get('user', []);
        $hasHistory = !empty($user['id']) ? UserModel::hasCareHistory((int)$user['id']) : false;
        $municipios = !empty($user['provincia_id'])
            ? GeoModel::getMunicipiosByProvincia((int)$user['provincia_id'])
            : [];

        $this->render('legacy.anniversary', [
            'title'          => 'Conmemoraciones · Homenajes de Vida - CuidadoresRD',
            'provincias'     => $provincias,
            'municipios'     => $municipios,
            'user'           => $user,
            'hasCareHistory' => $hasHistory,
        ]);
    }

    public function storeAnniversary(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }

        $nombre = trim((string)$this->request->input('nombre_solicitante', ''));
        $telefono = trim((string)$this->request->input('telefono_contacto', ''));
        $homenajeado = trim((string)$this->request->input('nombre_homenajeado', ''));
        $fecha = trim((string)$this->request->input('fecha_aniversario', ''));
        $provinciaId = (int)$this->request->input('provincia_id', 0);
        $municipioId = (int)$this->request->input('municipio_id', 0);
        $lugar = (string)$this->request->input('lugar_encuentro', 'hogar');
        $tono = (string)$this->request->input('tono_ceremonia', 'recogido');
        $servicios = (array)$this->request->input('servicios_aniversario', []);
        $canciones = trim((string)$this->request->input('canciones_detalles', ''));

        if (!in_array($lugar, ['hogar', 'espacio_significativo', 'iglesia_capilla'], true)) {
            $lugar = 'hogar';
        }
        if (!in_array($tono, ['recogido', 'celebratorio'], true)) {
            $tono = 'recogido';
        }

        if (empty($nombre) || empty($telefono) || empty($homenajeado) || empty($fecha) || $provinciaId <= 0 || $municipioId <= 0 || empty($servicios)) {
            Session::setFlash('error', 'Completa los datos, fecha, ubicación y al menos un servicio para la conmemoración.');
            $this->redirect('homenajes-de-vida/conmemoraciones');
            return;
        }

        $userId = $this->userId();
        $isActive = !empty($this->request->input('es_familia_activa', 0))
            || ($userId ? UserModel::hasCareHistory((int)$userId) : false);

        LegacyModel::createAnniversary([
            'usuario_id'            => $userId,
            'nombre_solicitante'    => $nombre,
            'telefono_contacto'     => $telefono,
            'nombre_homenajeado'    => $homenajeado,
            'fecha_aniversario'     => $fecha,
            'provincia_id'          => $provinciaId,
            'municipio_id'          => $municipioId,
            'lugar_encuentro'       => $lugar,
            'tono_ceremonia'        => $tono,
            'servicios_aniversario' => array_values(array_filter(array_map('strval', $servicios))),
            'canciones_detalles'    => $canciones,
            'es_familia_activa'     => $isActive ? 1 : 0,
        ]);

        Session::setFlash('success', 'Solicitud de conmemoración recibida. Coordinaremos cada detalle con tu familia.');
        $this->redirect('homenajes-de-vida');
    }

    public function storeMemorial(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        $this->redirect('homenajes-de-vida');
    }

    public function storeEvaluation(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        $this->redirect('homenajes-de-vida/disenar');
    }
}
