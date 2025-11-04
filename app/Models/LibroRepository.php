<?php
// app/Models/LibroRepository.php

require_once __DIR__ . '/Libro.php';
require_once __DIR__ . '/../../core/Model.php';
require_once __DIR__ . '/../../core/Database.php';

class LibroRepository extends Model
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // CREATE - Insertar nuevo libro
    public function create($datos)
    {
        $sql = "INSERT INTO libros (titulo, autor, genero, fecha_publicacion, cantidad_stock, precio) 
                VALUES (:titulo, :autor, :genero, :fecha_publicacion, :cantidad_stock, :precio)";

        $stmt = $this->db->prepare($sql);
        $resultado = $stmt->execute([
            'titulo' => $datos['titulo'],
            'autor' => $datos['autor'],
            'genero' => $datos['genero'],
            'fecha_publicacion' => $datos['fecha_publicacion'],
            'cantidad_stock' => $datos['cantidad_stock'],
            'precio' => $datos['precio']
        ]);

        if ($resultado) {
            return $this->findById($this->db->lastInsertId());
        }

        return null;
    }

    // READ - Obtener todos los libros
    public function all()
    {
        $sql = "SELECT * FROM libros ORDER BY idlibro ASC";
        //se prepara la consulta
        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        $libros = [];
        foreach ($rows as $row) {
            $libros[] = new Libro(
                $row['idlibro'],
                $row['titulo'],
                $row['autor'],
                $row['genero'],
                $row['fecha_publicacion'],
                $row['cantidad_stock'],
                $row['precio']
            );
        }

        return $libros;
    }

    // READ - Buscar libro por ID
    public function findById($id)
    {
        $sql = "SELECT * FROM libros WHERE idlibro = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();

        if ($row) {
            return new Libro(
                $row['idlibro'],
                $row['titulo'],
                $row['autor'],
                $row['genero'],
                $row['fecha_publicacion'],
                $row['cantidad_stock'],
                $row['precio']
            );
        }

        return null;
    }

    // UPDATE - Actualizar libro
    public function update($id, $datos)
    {
        $sql = "UPDATE libros 
                SET titulo = :titulo, 
                    autor = :autor, 
                    genero = :genero, 
                    fecha_publicacion = :fecha_publicacion, 
                    cantidad_stock = :cantidad_stock, 
                    precio = :precio 
                WHERE idlibro = :id";

        $stmt = $this->db->prepare($sql);
        $resultado = $stmt->execute([
            'id' => $id,
            'titulo' => $datos['titulo'],
            'autor' => $datos['autor'],
            'genero' => $datos['genero'],
            'fecha_publicacion' => $datos['fecha_publicacion'],
            'cantidad_stock' => $datos['cantidad_stock'],
            'precio' => $datos['precio']
        ]);

        if ($resultado) {
            return $this->findById($id);
        }

        return null;
    }

    // DELETE - Eliminar libro
    public function delete($id)
    {
        $sql = "DELETE FROM libros WHERE idlibro = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}