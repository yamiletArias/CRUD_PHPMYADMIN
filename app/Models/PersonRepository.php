<?php
require_once __DIR__ . '/../../core/Model.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/Person.php';

class PersonRepository extends Model {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByDni($dni) {
        $sql = "SELECT dni, name, age, email FROM persons WHERE dni = :dni LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['dni' => $dni]);
        
        $row = $stmt->fetch();
        
        if ($row) {
            return new Person(
                $row['dni'],
                $row['name'],
                $row['age'],
                $row['email']
            );
        }
        
        return null;
    }

    public function all() {
        $sql = "SELECT dni, name, age, email FROM persons ORDER BY id ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}