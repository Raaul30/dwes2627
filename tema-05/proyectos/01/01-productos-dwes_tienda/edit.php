<?php

/*
    Controlador: edit.php
    Descripción: Muestra un formulario con los detalles del producto seleccionado
    Parámetros en URL (método GET):
        - id - producto que quiero editar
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

    // Obtener objeto del producto a editar
    $producto = $productoModel->readProducto($id);

    if ($producto === null) {
        throw new Exception('Producto no encontrado');
    }

    // Categorías para generar la lista desplegable dinámica
    $categorias = $productoModel->obtenerCategorias();

    // Carga de la vista
    require_once __DIR__ . '/views/edit.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if (isset($db)) {
        $db->cerrarConexion();
    }
}