<?php
function conectarBD() {
    $host = "localhost";
    $port = "5432";
    $dbname = "Biblioteca";  
    $user = "postgres";      
    $password = "123";        

    $conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

    if (!$conn) {
        die("Error al conectar con la base de datos.");
    }

    return $conn;
}
?>
