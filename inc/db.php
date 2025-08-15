<?php

    $servername = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'win';
    
    try {
        $conn = mysqli_connect($servername, $username, $password, $dbname);
    } catch(mysqli_sql_exception $e) {
        echo 'Error: ' . $e->getMessage();
    exit;
    }
    
?>