<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\BannerModel;
use App\Models\CategoryModel;
use App\Models\GeoModel;
use App\Models\PublicationModel;

/**
 * Controlador del Catálogo Geolocalizado y Búsqueda en RD
 */
class CatalogController extends Controller
{
    public function donaciones(): void
    {
        $this->index('donacion');
    }

    public function voluntariado(): void
    {
        $this->index('voluntariado');
    }

    public function necesidades(): void
    {
        $this->index(null, 'necesito');
    }

    public function index(?string $forcedTipo = null, ?string $forcedIntencion = null): void
    {
        $provinciaId = $this->request->input('provincia');
        $municipioId = $this->request->input('municipio');
        $tipo = $forcedTipo ?? $this->request->input('tipo');
        $intencion = $forcedIntencion ?? $this->request->input('intencion');
        $categoriaId = $this->request->input('categoria');
        $disponibleHoy = $this->request->input('disponible_hoy');
        $b2b = $this->request->input('b2b');
        $rangoPrecio = $this->request->input('rango_precio');
        $q = $this->request->input('q');

        $filters = [
            'provincia_id'   => !empty($provinciaId) ? (int)$provinciaId : null,
            'municipio_id'   => !empty($municipioId) ? (int)$municipioId : null,
            'tipo'           => !empty($tipo) ? (string)$tipo : null,
            'intencion'      => !empty($intencion) ? (string)$intencion : null,
            'categoria_id'   => !empty($categoriaId) ? (int)$categoriaId : null,
            'disponible_hoy' => !empty($disponibleHoy) ? 1 : null,
            'b2b'            => !empty($b2b) ? 1 : null,
            'rango_precio'   => !empty($rangoPrecio) ? (string)$rangoPrecio : null,
            'q'              => !empty($q) ? (string)$q : null
        ];

        $items = PublicationModel::search($filters, 24);
        $totalItems = PublicationModel::countSearch($filters);

        $provincias = GeoModel::getProvincias();
        $municipios = [];
        if (!empty($filters['provincia_id'])) {
            $municipios = GeoModel::getMunicipiosByProvincia((int)$filters['provincia_id']);
        }

        $categorias = CategoryModel::getAllActive();

        // M3 Banners Publicitarios Hipersegmentados
        $banners = BannerModel::getActiveBanners($filters['provincia_id'], $filters['categoria_id'], 'top_catalogo', 2);

        $this->render('catalog.index', [
            'title'       => 'Explorar Trueques en República Dominicana - TruequeRD',
            'items'       => $items,
            'totalItems'  => $totalItems,
            'provincias'  => $provincias,
            'municipios'  => $municipios,
            'categorias'  => $categorias,
            'filters'     => $filters,
            'banners'     => $banners
        ]);
    }

    public function detail(string $slugOrId): void
    {
        $item = is_numeric($slugOrId)
            ? PublicationModel::findById((int)$slugOrId)
            : PublicationModel::findBySlug($slugOrId);

        if (!$item || ($item['estado'] !== 'activa' && ($this->userId() !== (int)$item['usuario_id']))) {
            http_response_code(404);
            $this->render('errors.404', ['title' => 'Publicación no encontrada - TruequeRD']);
            return;
        }

        PublicationModel::incrementViews((int)$item['id']);

        // Galería de imágenes adicionales si existe
        $galeria = [];
        if (!empty($item['imagenes_galeria'])) {
            $decoded = json_decode($item['imagenes_galeria'], true);
            if (is_array($decoded)) {
                $galeria = $decoded;
            }
        }

        $this->render('catalog.detail', [
            'title'   => e($item['titulo']) . ' - TruequeRD',
            'item'    => $item,
            'galeria' => $galeria
        ]);
    }
}
