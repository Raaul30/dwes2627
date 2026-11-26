<?php
// Cargar clases y librerias
require_once __DIR__ .'/class/Libro.php';
require_once __DIR__ .'/class/TablaLibros.php';

// Coger el id
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Crear la tabla
$tabla_libros = new TablaLibros();

$tabla_libros->addLibros();

// Buscar índice del libro
$indice = $tabla_libros->getIndiceById($id);

// Leer libro
$libro = $tabla_libros->read($indice);

// Obtener categorías y etiquetas
$categorias = TablaLibros::getCategorias();

$etiquetas = TablaLibros::getEtiquetas();

// Mostrar formulario
include 'views/edit.view.php';

?>