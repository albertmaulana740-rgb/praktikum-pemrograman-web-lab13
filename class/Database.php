<?php
require_once __DIR__ . "/../config.php";

/**
 * Class Database (Praktikum 10 + perluasan Praktikum 11)
 * Membungkus koneksi MySQLi dan operasi CRUD dengan prepared statement.
 */
class Database
{
    protected $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $this->conn->set_charset("utf8mb4");
    }

    public function getConnection()
    {
        return $this->conn;
    }

    /* ---------------- CRUD generik (Praktikum 10) ---------------- */

    // Nama tabel/kolom tidak bisa di-bind, jadi hanya dibolehkan karakter aman.
    private function ident($name)
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Nama tabel/kolom tidak valid.");
        }
        return "`" . $name . "`";
    }

    private function bind($stmt, array $values)
    {
        if (!$values) {
            return;
        }
        $types = "";
        foreach ($values as $v) {
            $types .= is_int($v) ? "i" : (is_float($v) ? "d" : "s");
        }
        $stmt->bind_param($types, ...array_values($values));
    }

    public function getAll($table, $orderBy = "id", $dir = "DESC")
    {
        $dir = strtoupper($dir) === "ASC" ? "ASC" : "DESC";
        $sql = "SELECT * FROM " . $this->ident($table)
             . " ORDER BY " . $this->ident($orderBy) . " " . $dir;
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($table, $id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM " . $this->ident($table) . " WHERE id = ? LIMIT 1"
        );
        $id = (int) $id;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function insert($table, array $data)
    {
        $cols = array_map([$this, "ident"], array_keys($data));
        $marks = implode(",", array_fill(0, count($data), "?"));
        $stmt = $this->conn->prepare(
            "INSERT INTO " . $this->ident($table)
            . " (" . implode(",", $cols) . ") VALUES ($marks)"
        );
        $this->bind($stmt, $data);
        return $stmt->execute();
    }

    public function update($table, array $data, $id)
    {
        $set = implode(",", array_map(function ($c) {
            return $this->ident($c) . " = ?";
        }, array_keys($data)));
        $stmt = $this->conn->prepare(
            "UPDATE " . $this->ident($table) . " SET $set WHERE id = ?"
        );
        $values = array_values($data);
        $values[] = (int) $id;
        $this->bind($stmt, $values);
        return $stmt->execute();
    }

    public function delete($table, $id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM " . $this->ident($table) . " WHERE id = ?"
        );
        $id = (int) $id;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------------- Tambahan Praktikum 11 ---------------- */

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    // Untuk latihan role admin: daftar pengguna TANPA kolom password_hash.
    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email, role FROM users ORDER BY id ASC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
