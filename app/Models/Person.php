<?php
class Person {
    private $dni;
    private $name;
    private $age;
    private $email;

    public function __construct($dni, $name, $age, $email) {
        $this->dni = $dni;
        $this->name = $name;
        $this->age = $age;
        $this->email = $email;
    }

    public function getDni() {
        return $this->dni;
    }

    public function getName() {
        return $this->name;
    }

    public function getAge() {
        return $this->age;
    }

    public function getEmail() {
        return $this->email;
    }
}