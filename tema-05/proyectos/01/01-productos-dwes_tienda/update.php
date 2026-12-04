<?php

/*
    Controlador: update.php
    Descripción: Actualiza los detalles de un producto
    Parámetros en URL (método GET):
        - id - producto que quiero actualizar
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

    // Recoger datos del formulario (sin validación)
    $nombre = $_POST['nombre'] ?? null;
    $descripcion = $_POST['descripcion'] ?? null;
    $precio = isset($_POST['precio']) ? (float) $_POST['precio'] : null;
    $stock = isset($_POST['stock']) ? (int) $_POST['stock'] : null;
    $categoria_id = isset($_POST['categoria_id']) ? (int) $_POST['categoria_id'] : null;

    // Crear objeto Producto con los datos del formulario
    $producto = new Producto(
        $id,
        $nombre,
        $descripcion,
        $precio,
        $stock,
        $categoria_id
    );

    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->getConexion());

    // Actualizar producto
    if ($productoModel->updateProducto($producto, $id)) {
        $notify = 'Producto actualizado correctamente';
    } else {
        $error = 'Error al actualizar el producto';
    }

    // Obtener listado actualizado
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