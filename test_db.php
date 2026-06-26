<?php
$ports = ["3306", "3307"];
$passwords = ["", "Krish@23072006"];
foreach ($ports as $port) {
    foreach ($passwords as $pass) {
        try {
            $dsn = "mysql:host=127.0.0.1;port=$port;charset=utf8mb4";
            $conn = new PDO($dsn, "root", $pass);
            echo "Port $port (pass: '$pass'): Success\n";
        } catch(PDOException $e) {
            echo "Port $port (pass: '$pass'): " . $e->getMessage() . "\n";
        }
    }
}

