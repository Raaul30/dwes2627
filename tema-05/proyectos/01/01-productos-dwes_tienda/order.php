<?php

/*
    Controlador: order.php
    Descripción: Ordena los productos según el criterio seleccionado
    Parámetros en URL (método GET):
        - criterio - número de columna (1..6)
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {
    // Obtengo el criterio de ordenación
    $criterio = isset($_GET['criterio']) ? (int) $_GET['criterio'] : 1;

    $nombres_criterio = [
        1 => 'Id',
        2 => 'Nombre',
        3 => 'Descripción',
        4 => 'Categoría',
        5 => 'Stock',
        6 => 'Precio'
    ];

    if (!isset($nombres_criterio[$criterio])) {
        throw new Exception('Criterio de ordenación no válido');
    }

    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->getConexion());

    // Obtener productos ordenados
    $productos = $productoModel->orderProductos($criterio);

    $notify = 'Productos ordenados por: ' . $nombres_criterio[$criterio];

    // Carga de la vista
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if (isset($db)) {
        $db->cerrarConexion();
    }
}