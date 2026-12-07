<?php
namespace Services\Token;

class RefreshTokenService
{
    public function gerar(): string
    {
        return bin2hex(random_bytes(32));
    }

    public function gerarHash(string $token): string
    {
        return hash('sha256', $token);
    }
}
