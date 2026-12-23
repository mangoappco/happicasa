<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\DonationModel;
use App\Models\GeoModel;

/**
 * Controlador de Donaciones Estructuradas para Centros Regionales y Organizaciones (Fase 4)
 */
class DonationController extends Controller
{
    public function index(): void
    {
        $tipoDestino = trim((string)$this->request->input('tipo', ''));
        if (!in_array($tipoDestino, ['', 'centro', 'organizacion'], true)) {
            $tipoDestino = '';
        }

        $region = trim((string)$this->request->input('region', ''));
        if ($region !== '' && !array_key_exists($region, DonationModel::REGIONES)) {
            $region = '';
        }

        $estado = $this->request->input('estado');
        $provinciaId = $this->request->input('provincia');
        $q = $this->request->input('q');

        $filters = [
            'tipo'         => $tipoDestino,
            'region'       => $region !== '' ? $region : null,
            'estado'       => !empty($estado) ? (string)$estado : null,
            'provincia_id' => !empty($provinciaId) ? (int)$provinciaId : null,
            'q'            => !empty($q) ? (string)$q : null,
        ];

        $centers = ($tipoDestino === 'organizacion') ? [] : DonationModel::getCenters($filters);
        $organizations = ($tipoDestino === 'centro') ? [] : DonationModel::getOrganizations($filters);

        $allCenters = DonationModel::getCenters([]);
        $allOrganizations = DonationModel::getOrganizations([]);
        $recentDonations = DonationModel::getRecentDonations(15);
        $provincias = GeoModel::getProvincias();

        $selectedDestino = '';
        $preCentro = (int)$this->request->input('centro', 0);
        $preOrg = (int)$this->request->input('organizacion', 0);
        if ($preOrg > 0) {
            $selectedDestino = 'org:' . $preOrg;
        } elseif ($preCentro > 0) {
            $selectedDestino = 'centro:' . $preCentro;
        } elseif (!empty($allCenters)) {
            $selectedDestino = 'centro:' . (int)$allCenters[0]['id'];
        }

        $this->render('donations.index', [
            'title'            => 'Centros Regionales y Organizaciones - AmorPeludo',
            'centers'          => $centers,
            'organizations'    => $organizations,
            'allCenters'       => $allCenters,
            'allOrganizations' => $allOrganizations,
            'selectedDestino'  => $selectedDestino,
            'recentDonations'  => $recentDonations,
            'provincias'       => $provincias,
            'regiones'         => DonationModel::REGIONES,
            'insumosCatalogo'  => DonationModel::INSUMOS_CATALOGO,
            'filters'          => $filters,
        ]);
    }

    public function store(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }

        $destinoValor = trim((string)$this->request->input('destino_valor', ''));
        $destinoTipo = 'centro';
        $centroId = 0;
        $orgId = 0;
        $municipioId = 0;

        if (str_starts_with($destinoValor, 'org:')) {
            $destinoTipo = 'organizacion';
            $orgId = (int)substr($destinoValor, 4);
            $org = DonationModel::findOrganizationById($orgId);
            if (!$org) {
                Session::setFlash('error', 'Selecciona una organización o refugio válido.');
                $this->redirect('donaciones-centros');
                return;
            }
            $municipioId = (int)$org['municipio_id'];
        } else {
            $centroId = str_starts_with($destinoValor, 'centro:')
                ? (int)substr($destinoValor, 7)
                : (int)$this->request->input('centro_id', 0);
            $centro = DonationModel::findCenterById($centroId);
            if (!$centro) {
                Session::setFlash('error', 'Selecciona un centro veterinario regional válido.');
                $this->redirect('donaciones-centros');
                return;
            }
            $municipioId = (int)$centro['municipio_id'];
        }

        $tipo = (string)$this->request->input('tipo_aporte', 'dinero');
        if (!in_array($tipo, ['dinero', 'insumo'], true)) {
            Session::setFlash('error', 'Tipo de aporte inválido.');
            $this->redirect('donaciones-centros');
            return;
        }

        $moneda = (string)$this->request->input('moneda', 'RD$');
        if (!in_array($moneda, ['RD$', 'USD'], true)) {
            $moneda = 'RD$';
        }

        $monto = (float)$this->request->input('monto', 0);
        $insumo = (string)$this->request->input('insumo_estructurado', 'ninguno');
        $cantidad = (int)$this->request->input('cantidad_insumo', 0);
        $nombrePublico = trim((string)$this->request->input('nombre_donante_publico', ''));

        if ($tipo === 'dinero' && $monto <= 0) {
            Session::setFlash('error', 'Ingresa un monto mayor a cero para tu aporte.');
            $this->redirect('donaciones-centros');
            return;
        }

        if ($tipo === 'insumo') {
            if (!array_key_exists($insumo, DonationModel::INSUMOS_CATALOGO) || $cantidad <= 0) {
                Session::setFlash('error', 'Selecciona un insumo válido del catálogo y una cantidad mayor a cero.');
                $this->redirect('donaciones-centros');
                return;
            }
        }

        DonationModel::registerDonation([
            'destino_tipo'           => $destinoTipo,
            'centro_id'              => $centroId,
            'organizacion_id'        => $orgId,
            'usuario_id'             => $this->userId(),
            'nombre_donante_publico' => $nombrePublico,
            'tipo_aporte'            => $tipo,
            'monto'                  => $monto,
            'moneda'                 => $moneda,
            'insumo_estructurado'    => $insumo,
            'cantidad_insumo'        => $cantidad,
            'municipio_destino_id'   => $municipioId,
        ]);

        Session::setFlash('success', '¡Aporte registrado con transparencia! El progreso ha sido actualizado.');
        $this->redirect('donaciones-centros');
    }
}
