<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\BoostModel;
use App\Models\CategoryModel;
use App\Models\GeoModel;
use App\Models\PublicationModel;
use App\Models\UserModel;
use App\Services\ImageUploader;

/**
 * Controlador de Creación y Gestión de Publicaciones (Bienes y Talentos)
 */
class PublicationController extends Controller
{
    public function create(): void
    {
        $this->requireAuth();

        $user = UserModel::findById((int)$this->userId());
        if (empty($user['provincia_id'])) {
            Session::setFlash('info', 'Por favor selecciona tu provincia de residencia antes de publicar.');
            $this->redirect('perfil/editar');
        }

        $categorias = CategoryModel::getAllActive();
        $provincias = GeoModel::getProvincias();
        $municipios = GeoModel::getMunicipiosByProvincia((int)$user['provincia_id']);

        $intencion = $this->request->input('intencion', 'ofrecer') === 'necesito' ? 'necesito' : 'ofrecer';

        $this->render('catalog.create', [
            'title'      => $intencion === 'necesito' ? 'Publicar Necesidad - TruequeRD' : 'Publicar Bien o Talento para Trueque - TruequeRD',
            'user'       => $user,
            'categorias' => $categorias,
            'provincias' => $provincias,
            'municipios' => $municipios,
            'intencion'  => $intencion
        ]);
    }

    public function store(): void
    {
        $this->requireAuth();

        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$this->userId();
        $titulo = trim((string)$this->request->input('titulo', ''));
        $tipo = trim((string)$this->request->input('tipo', 'bien'));
        $intencion = $this->request->input('intencion', 'ofrecer') === 'necesito' ? 'necesito' : 'ofrecer';
        $categoriaId = (int)$this->request->input('categoria_id', 0);
        $provinciaId = (int)$this->request->input('provincia_id', 0);
        $municipioId = (int)$this->request->input('municipio_id', 0);
        $descripcion = trim((string)$this->request->input('descripcion', ''));
        $queBusco = trim((string)$this->request->input('que_busco_a_cambio', ''));
        $estadoBien = (string)$this->request->input('estado_bien', 'buen_estado');
        $valorRd = $this->request->input('valor_estimado_rd');
        $valorTrukes = $this->request->input('valor_estimado_trukes');
        $pesoKg = $this->request->input('peso_estimado_kg', 1.0);
        $permiteMixto = (int)$this->request->input('permite_trueque_mixto', 1);
        $disponibleHoy = (int)$this->request->input('disponible_hoy', 0);

        if (!in_array($tipo, ['bien', 'talento', 'donacion', 'voluntariado'], true)) {
            $tipo = 'bien';
        }

        $esGratuito = in_array($tipo, ['donacion', 'voluntariado'], true);
        if ($esGratuito) {
            if (empty($queBusco)) {
                $queBusco = ($tipo === 'donacion')
                    ? 'Donación comunitaria gratuita (Sin retribución)'
                    : 'Voluntariado comunitario (Sin retribución)';
            }
            $valorRd = 0.00;
            $valorTrukes = 0.00;
            $permiteMixto = 0;
            if ($tipo === 'voluntariado') {
                $estadoBien = 'no_aplica';
            }
        }

        // Validaciones básicas
        if (empty($titulo) || empty($descripcion) || (!$esGratuito && empty($queBusco))) {
            Session::setFlash('error', 'Por favor completa el título, la descripción y qué buscas a cambio.');
            $this->redirect('publicar');
        }

        if ($categoriaId <= 0 || $provinciaId <= 0 || $municipioId <= 0) {
            Session::setFlash('error', 'Debes seleccionar categoría, provincia y municipio.');
            $this->redirect('publicar');
        }

        // 1. Procesar Imagen Principal (Obligatoria)
        $mainImgFile = $this->request->file('imagen_principal');
        if (!$mainImgFile || $mainImgFile['error'] !== UPLOAD_ERR_OK) {
            Session::setFlash('error', 'Debes adjuntar al menos una foto principal para tu publicación.');
            $this->redirect('publicar');
        }

        $uploadFolder = in_array($tipo, ['talento', 'voluntariado'], true) ? 'talentos' : 'articulos';
        $mainUpload = ImageUploader::uploadAndConvertToWebP($mainImgFile, $uploadFolder, 1200, 85);

        if (!$mainUpload['success']) {
            Session::setFlash('error', 'Error al procesar la foto principal: ' . ($mainUpload['error'] ?? ''));
            $this->redirect('publicar');
        }

        // 2. Procesar Galería Opcional (Hasta 4 fotos adicionales)
        $galeriaRutas = [];
        $galeriaFiles = $this->request->file('galeria');
        if ($galeriaFiles && isset($galeriaFiles['name']) && is_array($galeriaFiles['name'])) {
            $count = min(count($galeriaFiles['name']), 4);
            for ($i = 0; $i < $count; $i++) {
                if ($galeriaFiles['error'][$i] === UPLOAD_ERR_OK) {
                    $itemFile = [
                        'name'     => $galeriaFiles['name'][$i],
                        'type'     => $galeriaFiles['type'][$i],
                        'tmp_name' => $galeriaFiles['tmp_name'][$i],
                        'error'    => $galeriaFiles['error'][$i],
                        'size'     => $galeriaFiles['size'][$i]
                    ];
                    $gUpload = ImageUploader::uploadAndConvertToWebP($itemFile, $uploadFolder, 1200, 80);
                    if ($gUpload['success']) {
                        $galeriaRutas[] = $gUpload['path'];
                    }
                }
            }
        }

        // 3. Generar slug único
        $slug = PublicationModel::generateUniqueSlug($titulo);

        // 4. Si se ingresó valor en RD$ y no en Trukes (o viceversa), calcular equivalencia 1 Truke ≈ 1 RD$ como referencia
        if (!empty($valorRd) && empty($valorTrukes)) {
            $valorTrukes = (float)$valorRd;
        } elseif (!empty($valorTrukes) && empty($valorRd)) {
            $valorRd = (float)$valorTrukes;
        }

        // 5. Guardar en Base de Datos
        $pubId = PublicationModel::create([
            'usuario_id'            => $userId,
            'tipo'                  => $tipo,
            'intencion'             => $intencion,
            'categoria_id'          => $categoriaId,
            'provincia_id'          => $provinciaId,
            'municipio_id'          => $municipioId,
            'titulo'                => $titulo,
            'slug'                  => $slug,
            'descripcion'           => $descripcion,
            'que_busco_a_cambio'    => $queBusco,
            'estado_bien'           => ($tipo === 'talento') ? 'no_aplica' : $estadoBien,
            'valor_estimado_rd'     => $valorRd,
            'valor_estimado_trukes' => $valorTrukes,
            'peso_estimado_kg'      => (float)$pesoKg,
            'imagen_principal'      => $mainUpload['path'],
            'imagenes_galeria'      => $galeriaRutas,
            'permite_trueque_mixto' => $permiteMixto,
            'disponible_hoy'        => $disponibleHoy
        ]);

        Session::setFlash('success', '¡Excelente! Tu publicación de trueque está en línea.');
        $this->redirect('publicacion/' . $slug);
    }

    public function myPublications(): void
    {
        $this->requireAuth();
        $items = PublicationModel::getUserPublications((int)$this->userId());

        $this->render('catalog.my_publications', [
            'title' => 'Mis Publicaciones de Trueque - TruequeRD',
            'items' => $items
        ]);
    }

    /**
     * M2 Impulsor: Formulario para solicitar destacar publicación ("Disponible Hoy")
     */
    public function boostForm(string $id): void
    {
        $this->requireAuth();
        $pub = PublicationModel::findById((int)$id);

        if (!$pub || (int)$pub['usuario_id'] !== (int)$this->userId()) {
            Session::setFlash('error', 'Publicación no encontrada o no tienes permisos.');
            $this->redirect('mis-publicaciones');
            return;
        }

        $wallet = UserModel::getWallet((int)$this->userId());

        $this->render('catalog.boost', [
            'title'       => 'Impulsar con "Disponible Hoy" - TruequeRD',
            'publication' => $pub,
            'wallet'      => $wallet
        ]);
    }

    /**
     * M2 Impulsor: Guardar solicitud de destacado
     */
    public function boostStore(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $pub = PublicationModel::findById((int)$id);
        if (!$pub || (int)$pub['usuario_id'] !== (int)$this->userId()) {
            Session::setFlash('error', 'Publicación no válida.');
            $this->redirect('mis-publicaciones');
            return;
        }

        $dias = (int)$this->request->input('dias_duracion', 3);
        $metodo = (string)$this->request->input('metodo_pago', 'transferencia_bancaria');
        $referencia = trim((string)$this->request->input('referencia_pago', ''));

        // Tarifas estándar M2
        $precios = [
            3  => 150.00,
            7  => 300.00,
            15 => 550.00
        ];
        $montoRd = $precios[$dias] ?? 150.00;

        $comprobanteRuta = null;

        if ($metodo === 'trukes') {
            $wallet = UserModel::getWallet((int)$this->userId());
            if (!$wallet || (float)$wallet['saldo_trukes'] < $montoRd) {
                Session::setFlash('error', "Saldo insuficiente de Trukes. Requiere T$ {$montoRd}.");
                $this->redirect("publicacion/destacar/{$id}");
                return;
            }
            $referencia = 'Pago con Saldo Trukes';
        } else {
            // Transferencia bancaria: Comprobante
            $file = $this->request->file('comprobante_imagen');
            if ($file && $file['error'] === UPLOAD_ERR_OK) {
                $upload = ImageUploader::uploadAndConvertToWebP($file, 'comprobantes', 1200, 80);
                if ($upload['success']) {
                    $comprobanteRuta = $upload['path'];
                }
            }
            if (empty($comprobanteRuta) && empty($referencia)) {
                Session::setFlash('error', 'Por favor adjunta el comprobante o indica el número de referencia bancaria.');
                $this->redirect("publicacion/destacar/{$id}");
                return;
            }
        }

        BoostModel::createRequest([
            'publicacion_id'     => (int)$id,
            'usuario_id'         => (int)$this->userId(),
            'dias_duracion'      => $dias,
            'monto_rd'           => $montoRd,
            'metodo_pago'        => $metodo,
            'comprobante_imagen' => $comprobanteRuta,
            'referencia_pago'    => $referencia
        ]);

        Session::setFlash('success', '¡Solicitud recibida con éxito! Nuestro equipo revisará el comprobante para activar la insignia "Disponible Hoy".');
        $this->redirect('mis-publicaciones');
    }
}
