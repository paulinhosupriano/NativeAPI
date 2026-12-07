<?php
namespace Controller;

use Core\Response;

class ErrorController
{
    public function notFound(array $data): void
    {
        $errcode = $data['errcode'];
        Response::error("Erro", $errcode, ['code' => $errcode, 'message' => 'Erro!']);
    }
}
