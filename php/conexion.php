<?php

    $servername = "localhost";
    $database = "lotificacion";
    $username = "root";
    $password = "";
    $charset = "utf8mb4";

    $dsn = "mysql:host=$servername;dbname=$database;charset=$charset";
    $cnx = new PDO($dsn, $username, $password);

    $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $cnx->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

?>