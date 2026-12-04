<?php

/*
    Controlador: filter.php
    Descripción: Filtra los productos que coincidan con la expresión de búsqueda
    Parámetros en URL (método GET):
        - expresion - texto a buscar
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {
    // Obtengo la expresión de búsqueda
    $expresion = trim($_GET['expresion'] ?? '');

    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->getConexion());

    // Obtener productos filtrados
    $productos = $productoModel->filterProductos($expresion);

    // Se escapa porque el texto lo escribe el usuario y se imprime en la vista
    $notify = 'Productos filtrados por: ' . htmlspecialchars($expresion);

    // Carga de la vista
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if (isset($db)) {
        $db->cerrarConexion();
    }
}