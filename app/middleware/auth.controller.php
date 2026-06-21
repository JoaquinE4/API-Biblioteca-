<?php
require_once __DIR__ . '/../models/usuarios.model.php';
require_once __DIR__ . '/../../libs/jwt/jwt.php';

class AuthController
{
    private $model;

    public function __construct()
    {
        global $pdo;
        $this->model = new UsuariosModel($pdo);
    }

    public function login($req, $res)
    {
        $body = $req->body;
        if (empty($body->usuario) || empty($body->password)) {
            return $res->json(['error' => 'Faltan usuario o contraseña'], 400);
        }

        $user = $body->usuario;
        $pass = $body->password;

        $userDB = $this->model->getByName($user);
        if (!$userDB) {
            return $res->json(['error' => 'Usuario incorrecto'], 401);
        }

        if (!password_verify($pass, $userDB->password)) {
            return $res->json(['error' => 'contraseña incorrecta'], 401);
        }

        $payload = [
            'user_id'  => $userDB->id,
            'username' => $userDB->usuario,
            'rol'    => [$userDB->rol ?? 'user'],
            'exp'      => time() + 3600
        ];

        $token = createJWT($payload);

        return $res->json([
            'token' => $token,
            'user'  => [
                'id'       => $userDB->id,
                'username' => $userDB->usuario,
                'rol'      => $userDB->rol ?? 'user'
            ]
        ], 200);
    }
}