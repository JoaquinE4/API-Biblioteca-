# API Biblioteca - TPE Parte 3

Backend RESTful en PHP  para administrar libros y escritores. Usa PDO/MySQL para persistencia y JWT para autenticación.


## Configuracion

Datos de conexion en `src/app/config/config.php`:

```
host: localhost
DB_NAME: mi_biblioteca
user: root
pass: (vacio)
```

Crear la base de datos `mi_biblioteca` antes de levantar el proyecto. El script crea la base si no existe, y a travez del archivo mi_biblioteca.sql crea y carga las tablas.

## Autenticacion

Los endpoints de lectura (GET) son publicos. Los de escritura (POST, PUT, DELETE) requieren un token JWT enviado en el header:

```
Authorization: Bearer <token>
```

### POST /api/auth/login

Body:
```json
{
  "usuario": "webadmin",
  "password": "admin"
}
```

Devuelve el token a usar en los endpoints protegidos.



## Endpoints

### Escritores

| Metodo | Ruta | Protegido | Descripcion |
|--------|------|-----------|-------------|
| GET | /api/escritores | No | Lista todos los escritores |
| GET | /api/escritores/orden?sort=ASC\|DESC | No | Lista ordenada por fecha de nacimiento (ASC por defecto) |
| GET | /api/escritores/:id | No | Busca un escritor por ID, 404 si no existe |
| POST | /api/escritores | Si | Crea un escritor |
| PUT | /api/escritores/:id | Si | Actualiza un escritor |
| DELETE | /api/escritores/:id | Si | Elimina un escritor, devuelve 204 |

Body para POST/PUT:
```json
{
  "nombre": "Julio Cortazar",
  "descripcion": "Escritor argentino de ficcion y poesia",
  "fecha_nac": "1914-12-26",
  "origen": "Bruselas, Belgica",
  "img": "https://ejemplo.com/cortazar.jpg"
}
```
Obligatorios: nombre, fecha_nac, origen.
Opcionales: descripcion, img.

### Libros

| Metodo | Ruta | Protegido | Descripcion |
|--------|------|-----------|-------------|
| GET | /api/libros | No | Lista todos los libros |
| GET | /api/libros/:id | No | Busca un libro por ID |
| POST | /api/libros | Si | Crea un libro |
| PUT | /api/libros/:id | Si | Actualiza un libro |
| DELETE | /api/libros/:id | Si | Elimina un libro, devuelve 204 |

Body para POST/PUT:
```json
{
  "titulo": "El Quijote",
  "sinopsis": "Las aventuras de Don Quijote de la Mancha",
  "anio": 1605,
  "id_escritor": 1,
  "genero": "Novela",
  "img": "https://ejemplo.com/quijote.jpg"
}
```
Obligatorios: titulo, id_escritor (referencia a un escritor existente), genero.
Opcionales: sinopsis, anio, img.

## Pruebas

Importar `Biblioteca API - Postman .json` en Postman para probar todos los endpoints, incluido el login.