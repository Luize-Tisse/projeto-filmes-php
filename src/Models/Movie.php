<?php

namespace App\Models;

use App\Database\Connection;
use PDO;

class Movie
{
    public static function getAll()
    {
        $pdo = Connection::connect();

        $stmt = $pdo->query("SELECT * FROM movies");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


}