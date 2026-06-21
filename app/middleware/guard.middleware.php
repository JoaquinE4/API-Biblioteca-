<?php

class GuardMiddleware extends Middleware
{
    public function run($req, $res)
    {

        if (!$req->user) {
            return $res->json(['error' => 'No autorizado'], 401);
        }
    }
}