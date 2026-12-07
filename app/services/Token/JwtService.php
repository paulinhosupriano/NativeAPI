<?php
namespace Services\Token;

use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    // private static array $config = JWT_CONFIG;

    public static function gerar(array $usuario): string
    {
        $agora = time();

        $payload = [
            'iss'      => JWT_CONFIG['issuer'],
            'iat'      => $agora,
            'exp'      => $agora + JWT_CONFIG['access_ttl'],
            'sub'      => (string) $usuario['id'],
            'data'     => $usuario,
            'httponly' => true,
            'secure'   => true,
        ];

        return JWT::encode(
            $payload,
            JWT_CONFIG['secret'],
            'HS256'
        );
    }

    public static function autenticar(): object
    {
        $token = self::obterToken();

        if (! $token) {
            throw new Exception('Token não informado');
        }

        return self::validar($token);
    }

    public static function obterToken(): ?string
    {
        return $_COOKIE['access_token'] ?? null;
    }

    public static function validar(string $token): object
    {
        $decoded = JWT::decode(
            $token,
            new Key(JWT_CONFIG['secret'], 'HS256')
        );

        if ($decoded->iss !== JWT_CONFIG['issuer']) {
            throw new Exception('Emissor do token inválido');
        }

        return $decoded;
    }
}
