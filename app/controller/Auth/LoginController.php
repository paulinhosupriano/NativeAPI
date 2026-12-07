<?php
namespace Controller\Auth;

use Core\Response;
use Services\Token\JwtService;

class LoginController
{
    public function login(?array $data = null): void
    {
        $data = (new \Services\AuthServices())->login($data['login'], $data['senha']);
        if ($data['success'] === true) {
            $jwt         = JwtService::gerar($data['records']);
            $data['jwt'] = $jwt;
            Response::success($data);
            return;
        }
        Response::error("Dados não encontrado", 200, $data);
    }

}
