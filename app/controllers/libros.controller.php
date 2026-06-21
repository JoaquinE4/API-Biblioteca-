<?php
require_once __DIR__ . '/../models/libros.model.php';

class LibrosController
{
    private $model;
    private $escritoresModel;

    public function __construct()
    {
        global $pdo;
        $this->escritoresModel = new EscritoresModel($pdo);
        $this->model = new LibrosModel($pdo);
    }

    public function getAll($req, $res)
    {
        $libros = $this->model->getAll();
        return $res->json($libros, 200);
    }

    public function get($req, $res)
    {
        $id = $req->params->id ?? null;
        if (!$id) {
            return $res->json(['error' => 'ID no proporcionado'], 400);
        }
        $libro = $this->model->get($id);
        if (!$libro) {
            return $res->json(['error' => 'Libro no encontrado'], 404);
        }
        return $res->json($libro, 200);
    }

    public function insert($req, $res)
    {
        if (!isset($req->user->rol) && $req->user->rol !== 'admin') {
            return $res->json(['error' => 'No autorizado (se requiere rol admin)'], 403);
        }

        if (!$req->body->titulo || !$req->body->autor || !$req->body->genero) {
            return $res->json(['error' => 'Faltan datos (titulo, autor, genero)'], 400);
        }

        if ($this->model->getBy($req->body->titulo)) {
            return $res->json(['error' => 'Ya existe el libro con el titulo'], 400);
        }

        $escritor = $this->escritoresModel->getBy($req->body->autor);

        if (!$escritor) {

            return $res->json(['error' => 'El escritor no existe. Tenes que registrarlo primero.'], 400);
        }


        $id = $this->model->insert(
            $req->body->titulo,
            $req->body->sinopsis ?? null,
            $req->body->anio ?? null,
            $escritor->id,
            $req->body->genero,
            $req->body->img ?? null
        );
        if (!$id) {
            return $res->json(['error' => 'Error al insertar'], 500);
        }
        $nuevo = $this->model->get($id);
        return $res->json($nuevo, 201);
    }

    public function update($req, $res)
    {
        if (!isset($req->user->rol) && $req->user->rol !== 'admin') {
            return $res->json(['error' => 'No autorizado (se requiere rol admin)'], 403);
        }

        $id = $req->params->id ?? null;
        if (!$id) {
            return $res->json(['error' => 'ID no proporcionado'], 400);
        }

        $existente = $this->model->get($id);
        if (!$existente) {
            return $res->json(['error' => 'Libro no encontrado'], 404);
        }

        $escritor = $this->escritoresModel->getBy($req->body->autor);

        if (!$escritor) {

            return $res->json(['error' => 'El escritor no existe. Tenes que registrarlo primero.'], 400);
        }

        $this->model->update(
            $id,
            $req->body->titulo,
            $req->body->sinopsis ?? null,
            $req->body->anio ?? null,
            $escritor->id,
            $req->body->genero,
            $req->body->img ?? null
        );
        $actualizado = $this->model->get($id);
        return $res->json($actualizado, 200);
    }

    public function delete($req, $res)
    {
        if (!isset($req->user->rol) && $req->user->rol !== 'admin') {
            return $res->json(['error' => 'No autorizado (se requiere rol admin)'], 403);
        }

        $id = $req->params->id ?? null;
        if (!$id) {
            return $res->json(['error' => 'ID no proporcionado'], 400);
        }
        $this->model->delete($id);
        return $res->json(['message' => 'Libro eliminado'], 204);
    }
}