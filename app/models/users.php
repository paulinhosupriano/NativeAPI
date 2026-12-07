<?php
namespace Models;

use PaulinhoSupriano\Orm\Orm;

class Users extends Orm
{

    public function __construct()
    {
        parent::__construct('users', [], 'id', true);
    }
}
