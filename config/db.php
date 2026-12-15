<?php
// config/db.php

$dbDir = __DIR__ . '/../database';
if (!is_dir($dbDir)) {
    mkdir($dbDir, 0775, true);
}

$dbPath = $dbDir . '/segundaradio.db';

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Habilitar claves foráneas y modo WAL (mejor rendimiento concurrente)
    $pdo->exec('PRAGMA foreign_keys = ON;');
    $pdo->exec('PRAGMA journal_mode = WAL;');

    // Crear tablas si no existen
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS equipos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            titulo TEXT NOT NULL,
            marca TEXT,
            categoria TEXT NOT NULL,
            precio TEXT NOT NULL,
            estado_etiqueta TEXT,
            descripcion TEXT,
            destacado INTEGER DEFAULT 0,
            vendido INTEGER DEFAULT 0,
            creado_en DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS equipo_imagenes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            equipo_id INTEGER NOT NULL,
            ruta TEXT NOT NULL,
            orden INTEGER DEFAULT 0,
            FOREIGN KEY (equipo_id) REFERENCES equipos(id) ON DELETE CASCADE
        );
    ");
} catch (PDOException $e) {
    die("Error de conexión con SQLite: " . $e->getMessage());
}
