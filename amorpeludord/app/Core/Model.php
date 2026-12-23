<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Modelo Base para TruequeRD
 */
abstract class Model
{
    protected static function db(): PDO
    {
        return Database::getInstance();
    }
}
