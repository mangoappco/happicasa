<?php
declare(strict_types=1);

$schemaFile = __DIR__ . '/schema.sql';
$seedsFile = __DIR__ . '/seeds_rd.sql';

$schema = file_get_contents($schemaFile);
$seeds = file_get_contents($seedsFile);

echo "=== VALIDACIÓN DE SCHEMA Y SEEDS TRUEQUERD ===\n";
echo "Archivo Schema: " . number_format(strlen($schema)) . " bytes\n";
echo "Archivo Seeds:  " . number_format(strlen($seeds)) . " bytes\n\n";

// 1. Tablas en schema.sql
preg_match_all('/CREATE TABLE `?([a-zA-Z0-9_]+)`?/i', $schema, $tables);
$tableList = $tables[1];
echo "1. Tablas creadas (" . count($tableList) . "):\n";
foreach ($tableList as $i => $tbl) {
    echo "   [" . str_pad((string)($i + 1), 2, ' ', STR_PAD_LEFT) . "] $tbl\n";
}

// 2. Foreign Keys
preg_match_all('/FOREIGN KEY\s*\(`?([a-zA-Z0-9_]+)`?\)\s*REFERENCES\s*`?([a-zA-Z0-9_]+)`?\s*\(`?([a-zA-Z0-9_]+)`?\)/i', $schema, $fks, PREG_SET_ORDER);
echo "\n2. Foreign Keys analizadas: " . count($fks) . "\n";
$fkErrors = 0;
foreach ($fks as $fk) {
    $column = $fk[1];
    $targetTable = $fk[2];
    $targetColumn = $fk[3];
    if (!in_array($targetTable, $tableList, true)) {
        echo "   [ERROR] FK $column apunta a tabla desconocida: $targetTable\n";
        $fkErrors++;
    }
}
if ($fkErrors === 0) {
    echo "   [OK] Todas las Foreign Keys apuntan a tablas existentes.\n";
}

// 3. Tablas en seeds_rd.sql
preg_match_all('/INSERT INTO `?([a-zA-Z0-9_]+)`?/i', $seeds, $seedInserts);
$seedTables = array_unique($seedInserts[1]);
echo "\n3. Tablas con Seeds iniciales (" . count($seedTables) . "):\n";
foreach ($seedTables as $st) {
    $exists = in_array($st, $tableList, true) ? "OK" : "NO EXISTE EN SCHEMA";
    echo "   - $st: $exists\n";
}

// Contar registros sembrados
preg_match_all('/\(\s*(\d+),\s*\'[^\']+\'/i', $seeds, $provMatches);
echo "\n4. Conteo de Provincias sembradas: ";
preg_match('/INSERT INTO `provincias`.*?VALUES\s*(.*?);/s', $seeds, $provBlock);
if (!empty($provBlock[1])) {
    $provRows = substr_count($provBlock[1], "\n");
    echo "$provRows registros detectados.\n";
}

preg_match('/INSERT INTO `municipios`.*?VALUES\s*(.*?);/s', $seeds, $muniBlock);
if (!empty($muniBlock[1])) {
    $muniCount = preg_match_all('/\(\d+,\s*\d+,\s*\'[^\']+\',\s*[01]\)/', $muniBlock[1]);
    echo "   Conteo de Municipios sembrados: $muniCount\n";
}

preg_match('/INSERT INTO `zonas_seguras`.*?VALUES\s*(.*?);/s', $seeds, $zonasBlock);
if (!empty($zonasBlock[1])) {
    $zonasCount = preg_match_all('/\(\d+,\s*\d+,\s*\d+,\s*\'[^\']+\'/', $zonasBlock[1]);
    echo "   Conteo de Zonas Seguras sembradas: $zonasCount\n";
}

preg_match('/INSERT INTO `categorias`.*?VALUES\s*(.*?);/s', $seeds, $catBlock);
if (!empty($catBlock[1])) {
    $catCount = preg_match_all('/\(\d+,\s*\'[^\']+\',\s*\'[^\']+\'/', $catBlock[1]);
    echo "   Conteo de Categorías sembradas: $catCount\n";
}

echo "\nValidación de integridad completada con éxito.\n";
