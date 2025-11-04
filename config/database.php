<?php

return [
    'host' => 'localhost',
    'database' => 'db_libros',  /* base de datos */
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4', // Codificación
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, //MUESTRA ERRORES
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // DEVUELVE ARRAY ASOCIATIVOS
        PDO::ATTR_EMULATE_PREPARES => false, //CONSULTAS PREPARADAS
    ]
];  