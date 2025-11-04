# CRUD COMPLETO CON PHP Y MYADMIN

## PRUEBAS MEDIANTE POSTMAN

PASO 1

- GET: Obtener todos los libros

```bash
http://localhost/backend/public/libros

```

PASO 2

- POST: Registrar un nuevo libro

```bash
http://localhost/backend/public/libros

```

Body/raw/JSON
{
"titulo": "Crimen y Castigo",
"autor": "Fiódor Dostoievski",
"genero": "Novela psicológica",
"fecha_publicacion": "1866-01-01",
"cantidad_stock": 12,
"precio": 55.99
}

PASO 3

- POST: Obtener por ID

```bash
http://localhost/backend/public/libros/find

```

Body/raw/JSON
{
"idlibro": 5
}

PASO 4

- POST: Actualizar un registro

```bash
http://localhost/backend/public/libros/update

```

Body/raw/JSON
{
"idlibro": 5,
"titulo": "Crimen y Castigo",
"autor": "Fiódor Dostoievski",
"genero": "Novela psicológica",
"fecha_publicacion": "1866-01-01",
"cantidad_stock": 8,
"precio": 60.50
}

PASO 5

- POST: Eliminar un registro

```bash
http://localhost/backend/public/libros/delete

```

Body/raw/JSON
{
"idlibro": 5
}
