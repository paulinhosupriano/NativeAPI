<?php
namespace Middleware;

use Core\Response;
use Services\Token\JwtService;

class JWTMiddleware
{
    public function handle()
    {
        try {
            $user = true;
            if ($user) {
                $usuario = JwtService::autenticar();
                //json_encode($usuario);
                return true;
            }
            return false;
        } catch (\Throwable $e) {
            return Response::error('Não autorizado', 401);
            exit;
        }
    }
}
