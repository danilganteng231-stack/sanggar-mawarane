#!/usr/bin/env php
<?php

// Script untuk clean migration files dan setup database

$migrationsPath = __DIR__ . '/database/migrations';

// Files yang perlu dihapus (corrupt)
$filesToRemove = [
    '0001_01_01_000000_create_users_table.php',
    '0001_01_01_000001_create_cache_table.php',
    '0001_01_01_000002_create_jobs_table.php',
    '2026_05_24_211632_create_kegiatans_table.php',
    '2026_05_25_add_kategori_to_layanans_table.php',
];

foreach ($filesToRemove as $file) {
    $path = $migrationsPath . '/' . $file;
    if (file_exists($path)) {
        @unlink($path);
        echo "Deleted: $file\n";
    }
}

// Rename _fix files
$fixFiles = glob($migrationsPath . '/*_fix.php');
foreach ($fixFiles as $fixFile) {
    $newFile = str_replace('_fix.php', '.php', $fixFile);
    if (!file_exists($newFile)) {
        rename($fixFile, $newFile);
        echo "Renamed: " . basename($fixFile) . " -> " . basename($newFile) . "\n";
    }
}

echo "Done! Now run: php artisan migrate:fresh --seed\n";
