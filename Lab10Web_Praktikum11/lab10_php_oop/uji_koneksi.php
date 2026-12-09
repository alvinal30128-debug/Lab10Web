<?php
/** Latihan 3 - menguji koneksi class Database */
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.";
    $db->close();
} catch (RuntimeException $e) {
    echo $e->getMessage();
}
