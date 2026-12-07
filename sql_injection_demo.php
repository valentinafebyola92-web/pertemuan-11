<?php

declare(strict_types=1);

require_once __DIR__ . '/config/Database.php';

$db = new Database();
$pdo = $db->getConnection();

// Contoh payload input penyerang (SQL Injection tautologi)
$inputNisBerbahaya = "' OR '1'='1";

echo "=== 1. VERSI RENTAN (String Concatenation / query langsung) ===\n";
$sqlRentan = "SELECT id, nis, nama FROM siswa WHERE nis = '{$inputNisBerbahaya}'";
echo "Query terbentuk: {$sqlRentan}\n";

try {
    $rowsRentan = $pdo->query($sqlRentan)->fetchAll();
    echo "Jumlah baris terambil (berpotensi membocorkan seluruh data): " . count($rowsRentan) . "\n";
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n=== 2. VERSI AMAN (PDO Prepared Statement dengan Parameter Binding) ===\n";
$sqlAman = 'SELECT id, nis, nama FROM siswa WHERE nis = :nis';
echo "Query template: {$sqlAman}\n";

$stmtAman = $pdo->prepare($sqlAman);
$stmtAman->execute([':nis' => $inputNisBerbahaya]);
$rowsAman = $stmtAman->fetchAll();

echo "Jumlah baris terambil (diperlakukan sebagai literal string biasa): " . count($rowsAman) . "\n";
