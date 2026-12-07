<?php
namespace Services;

use Core\Response;
use Models\Users;
use PaulinhoSupriano\passwordCryptPHP\Password;
use Resource\AuthResource;

class AuthServices
{
    public function login(string $mail, string $senha)
    {
        $user = (new Users)->find(' email = :e ', "e={$mail}")->fetch();
        if (! $user) {
            return Response::get(false, 'dados incorretos');
        }

        if ($user->status <= 0) {
            return Response::get(false, 'Usuário inativo.');
        }

        if (! Password::check($senha, $user->password)) {
            return Response::get(false, 'Dados incorretos.');
        }

        return Response::get(true, 'Dados localizados', AuthResource::resource($user));
    }

    public function forgot($mail)
    {

    }

}
