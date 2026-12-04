<?php

/*
    Controlador: index.php
    Descripción: Muestra todos los productos
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {
    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->getConexion());

    // Devuelve un mysqli_result
    $productos = $productoModel->obtenerProductos();

    // Carga de la vista
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if (isset($db)) {
        $db->cerrarConexion();
    }
}