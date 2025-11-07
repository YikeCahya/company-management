<?php
/** 
 * FILE: config/database.php
 * Fungsi: Membuat koneksi ke database PostgreSQL
*/

class Database {
    // Informasi koneksi database - GANTI dengan setting lokal
    private $host = "localhost";
    private $port = "5432";
    private $db_name = "company_db";
    private $username = "postgres"; // Default username PostgreSQL
    private $password = "12345678"; // Ganti dengan password PostgreSQL anda
    public $conn;

    // Method untuk mendapatkan koneksi
    public function getConnection() {
        $this->conn = null;

        try {
            // Membuat koneksi PDO ke PostgreSQL
            $dsn = "pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
            $this->conn = new PDO($dsn, $this->username, $this->password);

            // Set error mode ke exception untuk handlind error yang lebih baik
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // echo "Koneksi database berhasil!";
        } catch (PDOException $exception) {
            echo "Error koneksi databse: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
}
?>