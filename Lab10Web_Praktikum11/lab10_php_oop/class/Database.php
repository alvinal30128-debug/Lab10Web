<?php
/**
 * Class Database - mengelola koneksi dan operasi data (MySQLi).
 * Semua operasi yang menerima input memakai prepared statement.
 */
class Database
{
    protected $conn;
    protected $lastError = "";
    public $affectedRows = 0;
    public $insertId = 0;

    // Nama tabel yang boleh dipakai method generik (identifier tidak bisa jadi parameter)
    private const TABLES = ["users", "artikel"];

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_OFF);   // error ditangani manual
        $this->conn = @new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    // ---------- Query dasar ----------
    // Hanya untuk SQL tetap (tanpa input pengguna)
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // Menjalankan INSERT/UPDATE/DELETE dengan prepared statement
    public function execute($sql, array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            $this->lastError = $this->conn->error;
            error_log($this->lastError);
            return false;
        }
        if ($params) {
            $stmt->bind_param($this->types($params), ...$params);
        }
        $ok = $stmt->execute();
        if (!$ok) {
            $this->lastError = $stmt->error;
            error_log($this->lastError);
        }
        $this->affectedRows = $stmt->affected_rows;
        $this->insertId     = $stmt->insert_id;
        $stmt->close();
        return $ok;
    }

    // Menjalankan SELECT dengan prepared statement, hasil berupa array
    public function fetchAll($sql, array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            $this->lastError = $this->conn->error;
            error_log($this->lastError);
            return [];
        }
        if ($params) {
            $stmt->bind_param($this->types($params), ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getLastError()
    {
        return $this->lastError;
    }

    // ---------- Method khusus tabel users (sesuai modul) ----------
    public function getAllUsers()
    {
        return $this->fetchAll("SELECT id, nama, email, role, alamat FROM users ORDER BY id ASC");
    }

    // Catatan Praktikum 11: kolom password_hash wajib terisi. Jika tidak diberikan (mis. Latihan 3),
    // dibuat hash dari string acak sehingga akun tersebut tidak dapat dipakai login.
    public function insertUser($nama, $email, $alamat = "", $passwordHash = null)
    {
        $passwordHash = $passwordHash ?? password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        return $this->execute(
            "INSERT INTO users (nama, email, alamat, password_hash, role) VALUES (?, ?, ?, ?, 'user')",
            [$nama, $email, $alamat, $passwordHash]
        );
    }

    public function deleteUser($id)
    {
        return $this->execute("DELETE FROM users WHERE id = ?", [(int)$id]);
    }

    // ---------- Autentikasi (Praktikum 11) ----------
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        if (!$stmt) {
            $this->lastError = $this->conn->error;
            error_log($this->lastError);
            return null;
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc() ?: null;
        $stmt->close();
        return $user;
    }

    // Registrasi publik: role selalu "user" (tidak boleh ditentukan dari form)
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        if (!$stmt) {
            $this->lastError = $this->conn->error;
            error_log($this->lastError);
            return false;
        }
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        if (!$ok) {
            $this->lastError = $stmt->error;
            error_log($this->lastError);
        }
        $stmt->close();
        return $ok;
    }

    // ---------- Method generik (tabel dibatasi whitelist) ----------
    public function all($table, $orderBy = "id ASC")
    {
        $table = $this->checkTable($table);
        if (!preg_match('/^[a-z_]+( (ASC|DESC))?$/i', $orderBy)) {
            $orderBy = "id ASC";
        }
        return $this->fetchAll("SELECT * FROM `$table` ORDER BY $orderBy");
    }

    public function get($table, $id)
    {
        $table = $this->checkTable($table);
        $rows  = $this->fetchAll("SELECT * FROM `$table` WHERE id = ? LIMIT 1", [(int)$id]);
        return $rows[0] ?? null;
    }

    public function insert($table, array $data)
    {
        $table = $this->checkTable($table);
        $cols  = $this->checkColumns(array_keys($data));
        $mark  = implode(", ", array_fill(0, count($cols), "?"));
        $sql   = "INSERT INTO `$table` (`" . implode("`, `", $cols) . "`) VALUES ($mark)";
        return $this->execute($sql, array_values($data));
    }

    public function update($table, $id, array $data)
    {
        $table = $this->checkTable($table);
        $cols  = $this->checkColumns(array_keys($data));
        $set   = implode(", ", array_map(fn($c) => "`$c` = ?", $cols));
        $vals  = array_values($data);
        $vals[] = (int)$id;
        return $this->execute("UPDATE `$table` SET $set WHERE id = ?", $vals);
    }

    public function delete($table, $id)
    {
        $table = $this->checkTable($table);
        return $this->execute("DELETE FROM `$table` WHERE id = ?", [(int)$id]);
    }

    // Cek apakah nilai kolom sudah ada (mis. email unik), abaikan id tertentu saat edit
    public function exists($table, $column, $value, $exceptId = 0)
    {
        $table  = $this->checkTable($table);
        $column = $this->checkColumns([$column])[0];
        $rows = $this->fetchAll(
            "SELECT COUNT(*) AS n FROM `$table` WHERE `$column` = ? AND id <> ?",
            [$value, (int)$exceptId]
        );
        return (int)$rows[0]["n"] > 0;
    }

    public function count($table)
    {
        $table = $this->checkTable($table);
        $rows = $this->fetchAll("SELECT COUNT(*) AS n FROM `$table`");
        return (int)$rows[0]["n"];
    }

    public function close()
    {
        $this->conn->close();
    }

    // ---------- Internal ----------
    private function checkTable($table)
    {
        if (!in_array($table, self::TABLES, true)) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
        return $table;
    }

    private function checkColumns(array $cols)
    {
        foreach ($cols as $c) {
            if (!preg_match('/^[a-z_]+$/', $c)) {
                throw new InvalidArgumentException("Nama kolom tidak valid.");
            }
        }
        return $cols;
    }

    private function types(array $params)
    {
        $t = "";
        foreach ($params as $p) {
            $t .= is_int($p) ? "i" : (is_float($p) ? "d" : "s");
        }
        return $t;
    }
}
