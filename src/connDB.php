<?php

    $host = "db";
    $usuario = "usuario_exemplo";
    $banco = "banco_exemplo";
    $senha = "senha_exemplo";

    try {
        // sgbd:host;port;dbname
        // usuario
        // senha
        // errmode

        $pdo = new PDO(
            "pgsql:host=$host;port=5432;dbname=$banco",
            $usuario, $senha, 
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    
    } catch (PDOException $e) {
        echo "Falha ao conectar!!! <br/>";
        die($e->getMessage());
    }