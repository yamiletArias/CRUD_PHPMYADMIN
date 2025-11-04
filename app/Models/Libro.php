<?php
// app/Models/Libro.php

class Libro
{
    private $idlibro;
    private $titulo;
    private $autor;
    private $genero;
    private $fecha_publicacion;
    private $cantidad_stock;
    private $precio;

    public function __construct($idlibro, $titulo, $autor, $genero, $fecha_publicacion, $cantidad_stock, $precio)
    {
        $this->idlibro = $idlibro;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->genero = $genero;
        $this->fecha_publicacion = $fecha_publicacion;
        $this->cantidad_stock = $cantidad_stock;
        $this->precio = $precio;
    }

    // Getters
    public function getIdLibro()
    {
        return $this->idlibro;
    }

    public function getTitulo()
    {
        return $this->titulo;
    }

    public function getAutor()
    {
        return $this->autor;
    }

    public function getGenero()
    {
        return $this->genero;
    }

    public function getFechaPublicacion()
    {
        return $this->fecha_publicacion;
    }

    public function getCantidadStock()
    {
        return $this->cantidad_stock;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    // Método para convertir a array
    public function toArray()
    {
        return [
            'idlibro' => $this->idlibro,
            'titulo' => $this->titulo,
            'autor' => $this->autor,
            'genero' => $this->genero,
            'fecha_publicacion' => $this->fecha_publicacion,
            'cantidad_stock' => $this->cantidad_stock,
            'precio' => $this->precio
        ];
    }
}