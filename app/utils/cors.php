<?php
    // CORS configuration for the application
    // 1. Permitir acceso desde cualquier origen (CORS) - Muy importante para apps móviles
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");

    // 2. Definir el tipo de contenido como JSON con codificación UTF-8
    header('Content-Type: application/json; charset=utf-8');