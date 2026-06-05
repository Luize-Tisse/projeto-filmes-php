<?php

$pdo = new PDO('sqlite:database/app.db');

$pdo->exec("
    CREATE TABLE IF NOT EXISTS movies (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        descriptions TEXT NOT NULL
    );
");