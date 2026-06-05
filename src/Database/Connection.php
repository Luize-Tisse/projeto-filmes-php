<?php

namespace App\Database;

use PDO;

class Connection
{
    public static function connect(): PDO
    {
        return new PDO(
            'sqlite:' . __DIR__ . '/../../database/app.db'
        );
    }
}