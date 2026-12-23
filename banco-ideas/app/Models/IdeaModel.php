<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Modelo Principal de Banco de Ideas RD
 * Gestiona categorías, ideas, privacidad granular, votos, colaboraciones, bitácora y denuncias.
 */
class IdeaModel
{
    public const DEVELOPMENT_STAGES = [
        'idea_inicial'            => 'Idea inicial',
        'en_desarrollo'           => 'En desarrollo',
        'buscando_colaboradores'  => 'Buscando colaboradores',
        'buscando_asesoramiento'  => 'Buscando asesoramiento',
        'buscando_patrocinadores' => 'Buscando patrocinadores',
        'en_ejecucion'            => 'En ejecución',
        'completado'              => 'Completado',
    ];

    public const COLLABORATION_INTENTIONS = [
        'me_interesa'           => 'Me interesa seguir / apoyar esta idea',
        'colaborar_desarrollo'  => 'Quiero colaborar en el desarrollo',
        'aportar_conocimientos' => 'Puedo aportar conocimientos técnicos',
        'ofrecer_asesoramiento' => 'Quiero ofrecer asesoramiento / mentoría',
        'patrocinar_invertir'   => 'Quiero patrocinar / invertir en el proyecto',
    ];

    public const MILESTONE_TYPES = [
        'avance_logrado'    => 'Avance logrado',
        'necesidad_actual'  => 'Necesidad actual',
        'objetivo_cumplido' => 'Objetivo cumplido',
        'proximo_paso'      => 'Próximo paso',
    ];

    public const REPORT_REASONS = [
        'plagio'             => 'Posible plagio o copia no autorizada',
        'fraude'             => 'Fraude o estafa',
        'contenido_enganoso' => 'Contenido engañoso',
        'inapropiado'        => 'Contenido inapropiado u ofensivo',
        'otro'               => 'Otro motivo',
    ];

    public static function getCategories(): array
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT * FROM categorias_ideas ORDER BY orden ASC")->fetchAll();
    }

    public static function getSubcategories(?int $categoryId = null): array
    {
        $pdo = Database::getConnection();
        if ($categoryId) {
            $stmt = $pdo->prepare("SELECT * FROM subcategorias_ideas WHERE categoria_id = :cid ORDER BY id ASC");
            $stmt->execute(['cid' => $categoryId]);
            return $stmt->fetchAll();
        }
        return $pdo->query("SELECT * FROM subcategorias_ideas ORDER BY categoria_id ASC, id ASC")->fetchAll();
    }

    public static function getFeaturedIdeas(int $limit = 3): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT i.*, c.nombre AS categoria_nombre, c.icono AS categoria_icono,
                   p.nombre AS provincia_nombre, m.nombre AS municipio_nombre,
                   u.nombre AS autor_nombre, u.verificado AS autor_verificado,
                   (i.es_destacada * 100 + i.colaboraciones_count * 5 + i.votos_count * 2) AS score_relevancia
            FROM ideas i
            INNER JOIN categorias_ideas c ON c.id = i.categoria_id
            INNER JOIN provincias p ON p.id = i.provincia_id
            INNER JOIN municipios m ON m.id = i.municipio_id
            INNER JOIN usuarios u ON u.id = i.usuario_id
            WHERE i.estado_moderacion = 'aprobada'
            ORDER BY score_relevancia DESC, i.created_at DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function search(array $filters = []): array
    {
        $pdo = Database::getConnection();
        $sql = "
            SELECT i.*, c.nombre AS categoria_nombre, c.icono AS categoria_icono,
                   sc.nombre AS subcategoria_nombre,
                   p.nombre AS provincia_nombre, m.nombre AS municipio_nombre,
                   u.nombre AS autor_nombre, u.verificado AS autor_verificado,
                   (i.es_destacada * 100 + i.colaboraciones_count * 5 + i.votos_count * 2) AS score_relevancia
            FROM ideas i
            INNER JOIN categorias_ideas c ON c.id = i.categoria_id
            LEFT JOIN subcategorias_ideas sc ON sc.id = i.subcategoria_id
            INNER JOIN provincias p ON p.id = i.provincia_id
            INNER JOIN municipios m ON m.id = i.municipio_id
            INNER JOIN usuarios u ON u.id = i.usuario_id
            WHERE i.estado_moderacion = 'aprobada'
        ";
        $params = [];

        if (!empty($filters['categoria_id'])) {
            $sql .= " AND i.categoria_id = :cat_id";
            $params['cat_id'] = (int)$filters['categoria_id'];
        }
        if (!empty($filters['provincia_id'])) {
            $sql .= " AND i.provincia_id = :prov_id";
            $params['prov_id'] = (int)$filters['provincia_id'];
        }
        if (!empty($filters['municipio_id'])) {
            $sql .= " AND i.municipio_id = :mun_id";
            $params['mun_id'] = (int)$filters['municipio_id'];
        }
        if (!empty($filters['estado_desarrollo']) && isset(self::DEVELOPMENT_STAGES[$filters['estado_desarrollo']])) {
            $sql .= " AND i.estado_desarrollo = :estado";
            $params['estado'] = $filters['estado_desarrollo'];
        }
        if (!empty($filters['q'])) {
            $sql .= " AND (i.titulo LIKE :q1 OR i.descripcion_general LIKE :q2 OR i.problema_resuelve LIKE :q3 OR i.necesidades_trueque LIKE :q4)";
            $like = '%' . $filters['q'] . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
        }

        $order = $filters['orden'] ?? 'destacadas';
        $sql .= match ($order) {
            'apoyadas'  => " ORDER BY i.votos_count DESC, i.created_at DESC",
            'recientes' => " ORDER BY i.created_at DESC",
            default     => " ORDER BY score_relevancia DESC, i.created_at DESC",
        };

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT i.*, c.nombre AS categoria_nombre, c.icono AS categoria_icono,
                   sc.nombre AS subcategoria_nombre,
                   p.nombre AS provincia_nombre, m.nombre AS municipio_nombre,
                   u.nombre AS autor_nombre, u.verificado AS autor_verificado, u.avatar AS autor_avatar
            FROM ideas i
            INNER JOIN categorias_ideas c ON c.id = i.categoria_id
            LEFT JOIN subcategorias_ideas sc ON sc.id = i.subcategoria_id
            INNER JOIN provincias p ON p.id = i.provincia_id
            INNER JOIN municipios m ON m.id = i.municipio_id
            INNER JOIN usuarios u ON u.id = i.usuario_id
            WHERE i.slug = :slug
            LIMIT 1
        ");
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function canViewPrivateParts(int $ideaId, int $viewerId, bool $isAdmin = false): bool
    {
        if ($isAdmin) {
            return true;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT usuario_id, visibility_mode FROM ideas WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $ideaId]);
        $idea = $stmt->fetch();
        if (!$idea) {
            return false;
        }
        if ($idea['visibility_mode'] === 'abierta_completa') {
            return true;
        }
        if ($viewerId > 0 && (int)$idea['usuario_id'] === $viewerId) {
            return true;
        }
        if ($viewerId <= 0) {
            return false;
        }

        $colStmt = $pdo->prepare("
            SELECT id FROM idea_colaboraciones
            WHERE idea_id = :idea_id AND usuario_id = :uid AND estado = 'aprobada'
            LIMIT 1
        ");
        $colStmt->execute(['idea_id' => $ideaId, 'uid' => $viewerId]);
        return (bool)$colStmt->fetch();
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO ideas (
                usuario_id, categoria_id, subcategoria_id, provincia_id, municipio_id,
                titulo, slug, descripcion_general, problema_resuelve, solucion_propuesta,
                visibility_mode, necesidades_trueque, estado_desarrollo,
                es_destacada, estado_moderacion, aviso_legal_aceptado,
                idea_hash, hash_timestamp, imagen_portada
            ) VALUES (
                :usuario_id, :categoria_id, :subcategoria_id, :provincia_id, :municipio_id,
                :titulo, :slug, :descripcion_general, :problema_resuelve, :solucion_propuesta,
                :visibility_mode, :necesidades_trueque, :estado_desarrollo,
                0, 'aprobada', :aviso_legal_aceptado,
                :idea_hash, :hash_timestamp, :imagen_portada
            )
        ");
        $stmt->execute([
            'usuario_id'           => $data['usuario_id'],
            'categoria_id'         => $data['categoria_id'],
            'subcategoria_id'      => $data['subcategoria_id'] ?: null,
            'provincia_id'         => $data['provincia_id'],
            'municipio_id'         => $data['municipio_id'],
            'titulo'               => $data['titulo'],
            'slug'                 => $data['slug'],
            'descripcion_general'  => $data['descripcion_general'],
            'problema_resuelve'    => $data['problema_resuelve'],
            'solucion_propuesta'   => $data['solucion_propuesta'],
            'visibility_mode'      => $data['visibility_mode'],
            'necesidades_trueque'  => $data['necesidades_trueque'] ?: null,
            'estado_desarrollo'    => $data['estado_desarrollo'],
            'aviso_legal_aceptado' => $data['aviso_legal_aceptado'],
            'idea_hash'            => $data['idea_hash'],
            'hash_timestamp'       => $data['hash_timestamp'],
            'imagen_portada'       => $data['imagen_portada'] ?: null,
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function addAttachment(int $ideaId, array $att, int $isPrivate): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO idea_adjuntos (idea_id, nombre_original, archivo_ruta, tipo_mime, es_privado)
            VALUES (:idea_id, :nombre, :ruta, :mime, :privado)
        ");
        $stmt->execute([
            'idea_id' => $ideaId,
            'nombre'  => $att['nombre_original'],
            'ruta'    => $att['archivo_ruta'],
            'mime'    => $att['tipo_mime'],
            'privado' => $isPrivate,
        ]);
    }

    public static function getAttachments(int $ideaId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM idea_adjuntos WHERE idea_id = :id ORDER BY id ASC");
        $stmt->execute(['id' => $ideaId]);
        return $stmt->fetchAll();
    }

    public static function findAttachmentByFilename(string $filename): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM idea_adjuntos WHERE archivo_ruta = :ruta LIMIT 1");
        $stmt->execute(['ruta' => 'adjuntos/' . basename($filename)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function hasVoted(int $ideaId, int $userId): bool
    {
        if ($userId <= 0) {
            return false;
        }
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT id FROM idea_votos WHERE idea_id = :iid AND usuario_id = :uid LIMIT 1");
        $stmt->execute(['iid' => $ideaId, 'uid' => $userId]);
        return (bool)$stmt->fetch();
    }

    public static function toggleVote(int $ideaId, int $userId): bool
    {
        $pdo = Database::getConnection();
        $voted = self::hasVoted($ideaId, $userId);
        if ($voted) {
            $stmt = $pdo->prepare("DELETE FROM idea_votos WHERE idea_id = :iid AND usuario_id = :uid");
            $stmt->execute(['iid' => $ideaId, 'uid' => $userId]);
            $pdo->prepare("UPDATE ideas SET votos_count = GREATEST(0, votos_count - 1) WHERE id = :iid")->execute(['iid' => $ideaId]);
            return false;
        }

        $stmt = $pdo->prepare("INSERT INTO idea_votos (idea_id, usuario_id) VALUES (:iid, :uid)");
        $stmt->execute(['iid' => $ideaId, 'uid' => $userId]);
        $pdo->prepare("UPDATE ideas SET votos_count = votos_count + 1 WHERE id = :iid")->execute(['iid' => $ideaId]);
        return true;
    }

    public static function addCollaboration(int $ideaId, int $userId, string $intencion, string $mensaje): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO idea_colaboraciones (idea_id, usuario_id, intencion, mensaje, estado)
            VALUES (:iid, :uid, :intencion, :mensaje, 'pendiente')
        ");
        $stmt->execute([
            'iid'       => $ideaId,
            'uid'       => $userId,
            'intencion' => $intencion,
            'mensaje'   => $mensaje,
        ]);
        $pdo->prepare("UPDATE ideas SET colaboraciones_count = colaboraciones_count + 1 WHERE id = :iid")->execute(['iid' => $ideaId]);
        return (int)$pdo->lastInsertId();
    }

    public static function getCollaborationsForIdea(int $ideaId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT c.*, u.nombre AS colaborador_nombre, u.telefono AS colaborador_telefono,
                   u.habilidades AS colaborador_habilidades, p.nombre AS provincia_nombre
            FROM idea_colaboraciones c
            INNER JOIN usuarios u ON u.id = c.usuario_id
            LEFT JOIN provincias p ON p.id = u.provincia_id
            WHERE c.idea_id = :iid
            ORDER BY c.created_at DESC
        ");
        $stmt->execute(['iid' => $ideaId]);
        return $stmt->fetchAll();
    }

    public static function updateCollaborationStatus(int $collabId, int $ownerId, string $status, bool $isAdmin = false): bool
    {
        if (!in_array($status, ['aprobada', 'rechazada'], true)) {
            return false;
        }
        $pdo = Database::getConnection();
        if ($isAdmin) {
            $stmt = $pdo->prepare("UPDATE idea_colaboraciones SET estado = :st WHERE id = :id");
            return $stmt->execute(['st' => $status, 'id' => $collabId]);
        }

        $stmt = $pdo->prepare("
            UPDATE idea_colaboraciones c
            INNER JOIN ideas i ON i.id = c.idea_id
            SET c.estado = :st
            WHERE c.id = :id AND i.usuario_id = :uid
        ");
        return $stmt->execute(['st' => $status, 'id' => $collabId, 'uid' => $ownerId]);
    }

    public static function getBitacora(int $ideaId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT b.*, u.nombre AS autor_nombre
            FROM idea_bitacora b
            INNER JOIN usuarios u ON u.id = b.usuario_id
            WHERE b.idea_id = :iid
            ORDER BY b.created_at DESC
        ");
        $stmt->execute(['iid' => $ideaId]);
        return $stmt->fetchAll();
    }

    public static function addBitacoraEntry(int $ideaId, int $userId, string $tipoHito, string $titulo, string $detalle): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO idea_bitacora (idea_id, usuario_id, tipo_hito, titulo, detalle)
            VALUES (:iid, :uid, :tipo, :titulo, :detalle)
        ");
        $stmt->execute([
            'iid'     => $ideaId,
            'uid'     => $userId,
            'tipo'    => $tipoHito,
            'titulo'  => $titulo,
            'detalle' => $detalle,
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function addReport(int $ideaId, int $userId, string $motivo, string $detalle): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO idea_denuncias (idea_id, usuario_id, motivo, detalle, estado)
            VALUES (:iid, :uid, :motivo, :detalle, 'pendiente')
        ");
        $stmt->execute([
            'iid'     => $ideaId,
            'uid'     => $userId,
            'motivo'  => $motivo,
            'detalle' => $detalle,
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function getIdeasByUser(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT i.*, c.nombre AS categoria_nombre, p.nombre AS provincia_nombre
            FROM ideas i
            INNER JOIN categorias_ideas c ON c.id = i.categoria_id
            INNER JOIN provincias p ON p.id = i.provincia_id
            WHERE i.usuario_id = :uid
            ORDER BY i.created_at DESC
        ");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }

    public static function getCollaborationsByUser(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT c.*, i.titulo AS idea_titulo, i.slug AS idea_slug, i.estado_desarrollo
            FROM idea_colaboraciones c
            INNER JOIN ideas i ON i.id = c.idea_id
            WHERE c.usuario_id = :uid
            ORDER BY c.created_at DESC
        ");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }

    // --- Métodos Admin ---
    public static function getAllForAdmin(): array
    {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT i.*, c.nombre AS categoria_nombre, p.nombre AS provincia_nombre, u.nombre AS autor_nombre
            FROM ideas i
            INNER JOIN categorias_ideas c ON c.id = i.categoria_id
            INNER JOIN provincias p ON p.id = i.provincia_id
            INNER JOIN usuarios u ON u.id = i.usuario_id
            ORDER BY i.created_at DESC
        ")->fetchAll();
    }

    public static function setModerationStatus(int $ideaId, string $status): bool
    {
        if (!in_array($status, ['aprobada', 'pendiente', 'rechazada'], true)) {
            return false;
        }
        $pdo = Database::getConnection();
        return $pdo->prepare("UPDATE ideas SET estado_moderacion = :st WHERE id = :id")->execute(['st' => $status, 'id' => $ideaId]);
    }

    public static function updateDevelopmentStage(int $ideaId, int $ownerId, string $stage, bool $isAdmin = false): bool
    {
        if (!isset(self::DEVELOPMENT_STAGES[$stage])) {
            return false;
        }
        $pdo = Database::getConnection();
        if ($isAdmin) {
            return $pdo->prepare("UPDATE ideas SET estado_desarrollo = :st WHERE id = :id")->execute(['st' => $stage, 'id' => $ideaId]);
        }
        return $pdo->prepare("UPDATE ideas SET estado_desarrollo = :st WHERE id = :id AND usuario_id = :uid")
            ->execute(['st' => $stage, 'id' => $ideaId, 'uid' => $ownerId]);
    }

    public static function updateCategory(int $ideaId, int $categoryId): bool
    {
        $pdo = Database::getConnection();
        return $pdo->prepare("UPDATE ideas SET categoria_id = :cid, subcategoria_id = NULL WHERE id = :id")
            ->execute(['cid' => $categoryId, 'id' => $ideaId]);
    }

    public static function updateCoverImage(int $ideaId, int $ownerId, string $path, bool $isAdmin = false): bool
    {
        $pdo = Database::getConnection();
        if ($isAdmin) {
            return $pdo->prepare("UPDATE ideas SET imagen_portada = :img WHERE id = :id")
                ->execute(['img' => $path, 'id' => $ideaId]);
        }
        return $pdo->prepare("UPDATE ideas SET imagen_portada = :img WHERE id = :id AND usuario_id = :uid")
            ->execute(['img' => $path, 'id' => $ideaId, 'uid' => $ownerId]);
    }

    public static function getRecentCollaborationsForAdmin(int $limit = 30): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT c.*, i.titulo AS idea_titulo, i.slug AS idea_slug,
                   u.nombre AS solicitante_nombre, u.telefono AS solicitante_telefono
            FROM idea_colaboraciones c
            INNER JOIN ideas i ON i.id = c.idea_id
            INNER JOIN usuarios u ON u.id = c.usuario_id
            ORDER BY c.created_at DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function toggleFeatured(int $ideaId): bool
    {
        $pdo = Database::getConnection();
        return $pdo->prepare("UPDATE ideas SET es_destacada = 1 - es_destacada WHERE id = :id")->execute(['id' => $ideaId]);
    }

    public static function getReportsForAdmin(): array
    {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT d.*, i.titulo AS idea_titulo, i.slug AS idea_slug, u.nombre AS reportante_nombre
            FROM idea_denuncias d
            INNER JOIN ideas i ON i.id = d.idea_id
            INNER JOIN usuarios u ON u.id = d.usuario_id
            ORDER BY d.created_at DESC
        ")->fetchAll();
    }

    public static function updateReportStatus(int $reportId, string $status): bool
    {
        if (!in_array($status, ['pendiente', 'revisada', 'desestimada'], true)) {
            return false;
        }
        $pdo = Database::getConnection();
        return $pdo->prepare("UPDATE idea_denuncias SET estado = :st WHERE id = :id")->execute(['st' => $status, 'id' => $reportId]);
    }

    public static function getMetricsByCategory(): array
    {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT c.nombre, COUNT(i.id) AS total_ideas, COALESCE(SUM(i.votos_count), 0) AS total_votos
            FROM categorias_ideas c
            LEFT JOIN ideas i ON i.categoria_id = c.id AND i.estado_moderacion = 'aprobada'
            GROUP BY c.id, c.nombre
            ORDER BY total_ideas DESC, c.orden ASC
        ")->fetchAll();
    }

    public static function getMetricsByProvince(): array
    {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT p.nombre, COUNT(i.id) AS total_ideas
            FROM provincias p
            INNER JOIN ideas i ON i.provincia_id = p.id AND i.estado_moderacion = 'aprobada'
            GROUP BY p.id, p.nombre
            ORDER BY total_ideas DESC
            LIMIT 10
        ")->fetchAll();
    }

    public static function slugExists(string $slug): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT id FROM ideas WHERE slug = :slug LIMIT 1");
        $stmt->execute(['slug' => $slug]);
        return (bool)$stmt->fetch();
    }
}
