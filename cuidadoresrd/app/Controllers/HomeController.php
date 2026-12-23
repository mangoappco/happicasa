<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\GeoModel;
use App\Models\PackageModel;
use App\Models\ProviderModel;
use App\Models\RequestModel;
use App\Models\UserModel;
use App\Services\PrivateDocumentUploader;
use App\Services\SettlementService;

class HomeController extends Controller
{
    public function index(): void
    {
        $packages = PackageModel::getMainPackages(); // Niveles 1 al 4 exclusivamente (visible_on_main = 1)
        $provincias = GeoModel::getProvincias();
        $topProviders = ProviderModel::search([], 4);

        $this->render('home.index', [
            'title'        => 'HappiCasaRD · CuidadoresRD — Cuidado humano y enfermería a domicilio',
            'packages'     => $packages,
            'provincias'   => $provincias,
            'topProviders' => $topProviders,
        ]);
    }

    public function requestForm(): void
    {
        $packages = PackageModel::getMainPackages();
        $provincias = GeoModel::getProvincias();
        $selectedPkgId = (int)$this->request->input('paquete', 1);
        $selectedProvId = (int)$this->request->input('proveedor', 0);

        $user = Session::get('user', []);
        $hasHistory = !empty($user['id']) ? UserModel::hasCareHistory((int)$user['id']) : false;
        $municipios = !empty($user['provincia_id'])
            ? GeoModel::getMunicipiosByProvincia((int)$user['provincia_id'])
            : [];

        $providers = ProviderModel::search([], 24);

        $this->render('requests.create', [
            'title'           => 'Solicitar Cuidador(a) o Enfermera - CuidadoresRD',
            'packages'        => $packages,
            'provincias'      => $provincias,
            'municipios'      => $municipios,
            'providers'       => $providers,
            'selectedPkgId'   => $selectedPkgId,
            'selectedProvId'  => $selectedProvId,
            'user'            => $user,
            'hasCareHistory'  => $hasHistory,
        ]);
    }

    public function storeRequest(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }

        $packageId = (int)$this->request->input('package_id', 0);
        $pkg = PackageModel::findById($packageId);
        if (!$pkg || (int)$pkg['visible_on_main'] !== 1) {
            Session::setFlash('error', 'Selecciona un nivel de servicio válido.');
            $this->redirect('solicitar');
            return;
        }

        $provinciaId = (int)$this->request->input('provincia_id', 0);
        $municipioId = (int)$this->request->input('municipio_id', 0);
        $nombre = trim((string)$this->request->input('nombre_solicitante', ''));
        $telefono = trim((string)$this->request->input('telefono_contacto', ''));
        $detalles = trim((string)$this->request->input('detalles_caso', ''));
        $fecha = trim((string)$this->request->input('fecha_servicio', ''));
        $hora = trim((string)$this->request->input('hora_inicio', ''));
        $unidades = max(1, (int)$this->request->input('cantidad_unidades', 1));
        $subtipo = trim((string)$this->request->input('subtipo_servicio', ''));
        if ($pkg['slug'] !== 'happikid' || !in_array($subtipo, ['basico_sanos', 'especializado_tea'], true)) {
            $subtipo = null;
        }
        $proveedorId = (int)$this->request->input('proveedor_id', 0);
        $tarifaAcordada = (float)$this->request->input('tarifa_unitaria_rd', (float)$pkg['tarifa_base_rd']);
        if ($tarifaAcordada <= 0) {
            $tarifaAcordada = (float)$pkg['tarifa_base_rd'];
        }

        if (empty($nombre) || empty($telefono) || empty($detalles) || $provinciaId <= 0 || $municipioId <= 0) {
            Session::setFlash('error', 'Completa tu nombre, teléfono, provincia, municipio y detalles del cuidado.');
            $this->redirect('solicitar?paquete=' . $packageId);
            return;
        }

        $userId = $this->userId();
        $isActiveFamily = !empty($this->request->input('es_familia_activa', 0))
            || ($userId ? UserModel::hasCareHistory((int)$userId) : false);

        $refPago = trim((string)$this->request->input('referencia_pago', ''));
        $compFile = $this->request->file('comprobante_pago');
        $compPath = null;
        if ($compFile && ($compFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $up = PrivateDocumentUploader::upload($compFile, 'comprobantes');
            if (!$up['success']) {
                Session::setFlash('error', 'Error en comprobante de pago: ' . ($up['error'] ?? ''));
                $this->redirect('solicitar?paquete=' . $packageId . ($proveedorId > 0 ? '&proveedor=' . $proveedorId : ''));
                return;
            }
            $compPath = $up['path'];
        }

        if ($proveedorId > 0 && $refPago === '' && $compPath === null) {
            Session::setFlash('error', 'Las solicitudes directas a un profesional requieren adjuntar el pago o pre-pago (referencia o comprobante) para que pueda aprobar o rechazar.');
            $this->redirect('solicitar?paquete=' . $packageId . '&proveedor=' . $proveedorId);
            return;
        }

        $estadoPago = ($refPago !== '' || $compPath !== null) ? 'prepagado' : 'sin_pago';
        $settlement = SettlementService::calculate($tarifaAcordada, $unidades, $isActiveFamily);

        $newReqId = RequestModel::create([
            'usuario_id'              => $userId,
            'package_id'              => $packageId,
            'proveedor_id'            => $proveedorId > 0 ? $proveedorId : null,
            'provincia_id'            => $provinciaId,
            'municipio_id'            => $municipioId,
            'nombre_solicitante'      => $nombre,
            'telefono_contacto'       => $telefono,
            'fecha_servicio'          => $fecha,
            'hora_inicio'             => $hora,
            'cantidad_unidades'       => $unidades,
            'subtipo_servicio'        => $subtipo,
            'es_familia_activa'       => $isActiveFamily ? 1 : 0,
            'subtotal_rd'             => $settlement['subtotal_rd'],
            'descuento_rd'            => $settlement['descuento_rd'],
            'pago_familia_rd'         => $settlement['pago_familia_rd'],
            'retencion_plataforma_rd' => $settlement['retencion_plataforma_rd'],
            'pago_proveedor_rd'       => $settlement['pago_proveedor_rd'],
            'detalles_caso'           => $detalles,
            'estado_pago'             => $estadoPago,
            'referencia_pago'         => $refPago !== '' ? $refPago : null,
            'comprobante_pago'        => $compPath,
        ]);

        Session::setFlash(
            'success',
            sprintf(
                'Solicitud #%d registrada (%s). Pago familiar transparente: RD$ %s (9%% plataforma / 91%% cuidador).',
                $newReqId,
                $estadoPago === 'prepagado' ? 'Pre-pagada · Chat habilitado' : 'Pendiente de pago · Chat bloqueado hasta confirmar pago',
                number_format($settlement['pago_familia_rd'], 2, '.', ',')
            )
        );
        $this->redirect($userId ? 'mi-perfil' : 'catalogo');
    }
}
