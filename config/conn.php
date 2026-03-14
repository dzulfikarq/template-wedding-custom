<?php
$db_host = 'localhost';
$db_name = 'db_wedding';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    $db_error = "Koneksi database gagal: " . $e->getMessage();
}

// ==============================================
//  CREATE TABLE (jalankan sekali saja)
// ==============================================
if (isset($pdo)) {
    $pdo->exec("
            CREATE TABLE IF NOT EXISTS rsvp (
                id          INT AUTO_INCREMENT PRIMARY KEY,
                nama        VARCHAR(100)  NOT NULL,
                jumlah_tamu INT           NOT NULL DEFAULT 1,
                kehadiran   ENUM('hadir', 'tidak_hadir') NOT NULL,
                pesan       TEXT,
                created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
}
?>
