<?php

if (!function_exists('conectarDB')) {
    function conectarDB():mysqli{
        $db = new mysqli("localhost","root","","restaurante_admin");

        if ($db->connect_error){
            echo "Error De Conexion".$db->connect_error;
            exit;
        }
        return $db;
    }
}