<?php
$router->post('/person/find', 'PersonController@findByDni');
$router->get('/persons', 'PersonController@getAll');


// RUTAS DE LIBROS

$router->post('/libros', 'LibroController@create');           // CREATE
$router->get('/libros', 'LibroController@getAll');            // READ ALL
$router->post('/libros/find', 'LibroController@getById');     // READ ONE
$router->post('/libros/update', 'LibroController@update');    // UPDATE
$router->post('/libros/delete', 'LibroController@delete');    // DELETE
