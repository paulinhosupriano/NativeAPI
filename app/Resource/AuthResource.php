<?php
namespace Resource;

use Core\Resource;

class AuthResource extends Resource
{
    protected static array $fields = [
        'id', 'name', 'email', 'profile',
    ];
    protected static string $primaryKey = 'id';
}
