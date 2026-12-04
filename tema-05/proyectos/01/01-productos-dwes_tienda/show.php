<?php

/*
    Controlador: show.php
    Descripción: Muestra los detalles de un producto en modo solo lectura
    Parámetros en URL (método GET):
        - id - producto que quiero mostrar
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion, la clase Producto y el modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {
    // Obtengo el id del producto
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->getConexion());

    // Obtener objeto del producto
    $producto = $productoModel->readProducto($id);

    if ($producto === null) {
        throw new Exception('Producto no encontrado');
    }

    // Nombre de la categoría a partir de su id
    $categorias = $productoModel->obtenerCategorias();
    $nombre_categoria = array_column($categorias, 'categoria', 'id')[$producto->categoria_id] ?? '';

    // Carga de la vista
    require_once __DIR__ . '/views/show.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if (isset($db)) {
        $db->cerrarConexion();
    }
}