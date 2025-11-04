<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/PersonRepository.php';

class PersonController extends Controller {
    public function findByDni($request) {
        $dni = $request['dni'] ?? null;
        if (!$dni) {
            return $this->errorResponse("Debe enviar un DNI", 400);
        }

        $repo = new PersonRepository();
        $person = $repo->findByDni($dni);

        if ($person) {
            return $this->jsonResponse([
                "dni" => $person->getDni(),
                "name" => $person->getName(),
                "age" => $person->getAge(),
                "email" => $person->getEmail()
            ]);
        }

        return $this->errorResponse("Persona no encontrada", 404);
    }

    public function getAll() {
        $repo = new PersonRepository();
        $people = $repo->all();
        return $this->jsonResponse($people);
    }
}
