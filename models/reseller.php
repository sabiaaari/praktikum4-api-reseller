<?php
class reseller {
    private $conn;
    private $table_name = "reseller_baju";

    public $id;
    public $kode_pendaftaran;
    public $nama_lengkap;
    public $nama_toko;
    public $no_wa;
    public $status_pendaftaran;
    public $waktu_pendaftaran;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Membaca semua data
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Mendaftarkan Reseller Baru (Public)
    public function create() {
        // Otomatisasi Kode Pendaftaran
        $karakter = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $this->kode_pendaftaran = "RES-" . substr(str_shuffle($karakter), 0, 5);

        // KEAMANAN: Paksa status jadi Menunggu, abaikan input dari luar
        $this->status_pendaftaran = "Menunggu";

        $query = "INSERT INTO " . $this->table_name . " 
                  (kode_pendaftaran, nama_lengkap, nama_toko, no_wa, status_pendaftaran) 
                  VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);

        if ($stmt->execute([
            $this->kode_pendaftaran,
            $this->nama_lengkap,
            $this->nama_toko,
            $this->no_wa,
            $this->status_pendaftaran
        ])) {
            return true;
        }
        return false;
    }

    // Update Profil oleh Reseller (Public - Tanpa Status)
    public function update() {
        // KEAMANAN: Query ini TIDAK menyertakan status_pendaftaran
        $query = "UPDATE " . $this->table_name . " 
                  SET nama_lengkap = ?, nama_toko = ?, no_wa = ? 
                  WHERE id = ?";

        $stmt = $this->conn->prepare($query);

        if ($stmt->execute([
            $this->nama_lengkap,
            $this->nama_toko,
            $this->no_wa,
            $this->id
        ])) {
            return true;
        }
        return false;
    }

    // Menghapus data
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$this->id]);
    }
}