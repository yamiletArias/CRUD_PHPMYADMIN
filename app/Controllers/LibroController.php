<?php
// app/Controllers/LibroController.php

require_once __DIR__ . '/../Models/LibroRepository.php';

class LibroController
{
    private $repository;

    public function __construct()
    {
        $this->repository = new LibroRepository();
    }

    // CREATE
    public function create()
    {
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents('php://input'), true);

        $libro = $this->repository->create($data);

        if ($libro) {
            http_response_code(201);
            echo json_encode($libro->toArray());
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Error al crear el libro']);
        }
    }

    // READ ALL
    public function getAll()
    {
        header('Content-Type: application/json');

        $libros = $this->repository->all();
        $librosArray = array_map(fn($libro) => $libro->toArray(), $libros);

        http_response_code(200);
        echo json_encode($librosArray);
    }

    // READ ONE
    public function getById()
    {
        // Obtener datos del body
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!isset($datos['idlibro'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID de libro requerido']);
            return;
        }

        $libro = $this->repository->findById($datos['idlibro']);

        if ($libro) {
            http_response_code(200);
            echo json_encode($libro->toArray());
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Libro no encontrado']);
        }
    }

    // UPDATE
    public function update()
    {
        // Obtener datos del body
        $datos = json_decode(file_get_contents('php://input'), true);

        // Validar que existe el ID
        if (!isset($datos['idlibro'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID de libro requerido']);
            return;
        }

        // Extraer el ID (asegurarse de que sea un valor simple)
        $id = $datos['idlibro'];

        // Si idlibro es un array, tomar el primer elemento
        if (is_array($id)) {
            $id = $id[0] ?? null;
        }

        // Validar campos requeridos
        $camposRequeridos = ['titulo', 'autor', 'genero', 'fecha_publicacion', 'cantidad_stock', 'precio'];
        foreach ($camposRequeridos as $campo) {
            if (!isset($datos[$campo])) {
                http_response_code(400);
                echo json_encode(['error' => "Campo '$campo' requerido"]);
                return;
            }
        }

        try {
            $libro = $this->repository->update($id, $datos);

            if ($libro) {
                http_response_code(200);
                echo json_encode([
                    'message' => 'Libro actualizado exitosamente',
                    'libro' => $libro->toArray()
                ]);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Error al actualizar el libro']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
        }
    }

    // DELETE
    public function delete()
    {
        // Obtener datos del body
        $datos = json_decode(file_get_contents('php://input'), true);

        // Validar que existe el ID
        if (!isset($datos['idlibro'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID de libro requerido']);
            return;
        }

        // Extraer el ID y asegurarse de que sea un valor simple
        $id = $datos['idlibro'];

        // Si idlibro es un array, tomar el primer elemento
        if (is_array($id)) {
            $id = $id[0] ?? null;
        }

        // Convertir a entero para mayor seguridad
        $id = (int) $id;

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'ID de libro inválido']);
            return;
        }

        try {
            // Verificar si el libro existe antes de eliminar
            $libro = $this->repository->findById($id);

            if (!$libro) {
                http_response_code(404);
                echo json_encode(['error' => 'Libro no encontrado']);
                return;
            }

            $resultado = $this->repository->delete($id);

            if ($resultado) {
                http_response_code(200);
                echo json_encode(['message' => 'Libro eliminado correctamente']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Error al eliminar el libro']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
        }
    }
}