<?php
require_once __DIR__ . '/../models/escritores.model.php';

class EscritoresController
{
    private $model;

    public function __construct()
    {
        global $pdo;
        $this->model = new EscritoresModel($pdo);
    }

    public function getAll($req, $res)
    {
        $data = $this->model->getAll();
        return $res->json($data, 200);
    }

    public function getAllBy($req, $res)
    {
        $orden = $req->query->short;

        if (!in_array($orden, ['ASC', 'DESC'])) {
            $orden = 'ASC';
        }
        $data = $this->model->getAllBy($orden);
        return $res->json($data, 200);
    }

    public function get($req, $res)
    {
        $id = $req->params->id ?? null;
        if (!$id) {
            return $res->json(['error' => 'ID requerido'], 400);
        }
        $item = $this->model->get($id);
        if (!$item) {
            return $res->json(['error' => 'No encontrado'], 404);
        }
        return $res->json($item);
    }

    public function insert($req, $res)
    {

        if (!isset($req->user->rol) && $req->user->rol !== 'admin') {
            return $res->json(['error' => 'No autorizado (se requiere rol admin)'], 403);
        }

        if (!$req->body->nombre || !$req->body->fecha_nac || !$req->body->origen) {
            return $res->json(['error' => 'Faltan datos (nombre, fecha_nac, origen)'], 400);
        }

        if ($this->model->getBy($req->body->nombre)) {
            return $res->json(['error' => 'Ya existe escritor con ese nombre'], 400);
        }

        $id = $this->model->insert(
            $req->body->nombre,
            $req->body->descripcion ?? null,
            $req->body->fecha_nac,
            $req->body->origen,
            $req->body->img ?? null
        );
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
            return $res->json(['error' => 'ID requerido'], 400);
        }


        $existente = $this->model->get($id);
        if (!$existente) {
            return $res->json(['error' => 'Escritor no encontrado'], 404);
        }

        $this->model->update(
            $id,
            $req->body->nombre,
            $req->body->descripcion ?? null,
            $req->body->fecha_nac,
            $req->body->origen,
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
            return $res->json(['error' => 'ID requerido'], 400);
        }

        $this->model->delete($id);
        return $res->json(['message' => 'Eliminado'], 200);
    }
}