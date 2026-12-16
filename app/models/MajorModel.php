<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors ORDER BY major_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM majors WHERE major_code = :code');
        $stmt->execute(['code' => $code]);
        return $stmt->fetch();
    }

    public function create($code, $name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare('INSERT INTO majors (major_code, major_name) VALUES (:code, :name)');
        $stmt->execute(['code' => $code, 'name' => $name]);
    }

    public function update($code, $name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare('UPDATE majors SET major_name = :name WHERE major_code = :code');
        $stmt->execute(['code' => $code, 'name' => $name]);
        return $stmt->rowCount() > 0 || $this->findById($code) !== false;
    }

    public function delete($code) {
        $pdo = $this->db->getConnection();
        $pdo->beginTransaction();
        try {
            // Khóa ngành trước để giao dịch khác không thể thêm lớp vào ngành đang xóa.
            $stmt = $pdo->prepare('SELECT 1 FROM majors WHERE major_code = :code FOR UPDATE');
            $stmt->execute(['code' => $code]);
            if (!$stmt->fetchColumn()) {
                return 'missing';
            }

            $stmt = $pdo->prepare('SELECT 1 FROM classes WHERE major_code = :code LIMIT 1 FOR UPDATE');
            $stmt->execute(['code' => $code]);
            if ($stmt->fetchColumn()) {
                return 'in_use';
            }

            $stmt = $pdo->prepare('DELETE FROM majors WHERE major_code = :code');
            $stmt->execute(['code' => $code]);
            $pdo->commit();
            return 'deleted';
        } finally {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
    }
}
