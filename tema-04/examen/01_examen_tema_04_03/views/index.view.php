<!doctype html>
<html lang="es">

<head>
    <!-- Head layout -->
    <title>Proyecto 4.3 - CRUD Libros - POO Sin Encapsulamiento</title>
    <?php require_once __DIR__ . '/../layouts/head.layout.php'; ?>
</head>

<body>
    <div class="container mt-3">

        <!-- header y menu layout -->
        <?php require_once __DIR__ . '/../partials/header.partial.php'; ?>

        <?php require_once __DIR__ . '/../partials/menu.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Tabla de libros - POO</legend>

                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col" class="text-end">Id</th>
                            <th scope="col">Título</th>
                            <th scope="col">Autor</th>
                            <th scope="col">Fecha publicación</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Etiquetas</th>
                            <th scope="col" class="text-end">Páginas</th>
                            <th scope="col" class="text-end">Stock</th>
                            <th scope="col" class="text-end">Precio</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- Detalles libros -->
                        <?php foreach ($libros as $indice => $libro): ?>

                            <tr>

                                <th scope="row" class="text-end"><?= $libro->id ?></th>
                                <td><?= $libro->titulo ?></td>

                                <td><?= $libro->autor ?></td>

                                <td><?= date($libro->fecha_publicacion) ?></td>

                                <td><?= $categorias[$libro->categoria] ?></td>

                                <td><?= implode(', ', $tabla_libros->indice_etiquetas_a_nombres($libro->etiquetas)) ?></td>

                                <td class="text-end"><?= $libro->numero_paginas ?></td>

                                <td class="text-end"><?= $libro->stock ?></td>

                                <td class="text-end"><?= number_format(($libro->precio) ?? 0, 2, ',', '.') ?> €</td>

                                <!-- botones de acción -->
                                <td>
                                    <!-- editar -->
                                    <a href="edit.php?id=<?= $libro->id ?>" class="btn-solid theme-primary"><i class="bi bi-pencil-square"></i></a>
                                    <!-- borrar -->
                                    <a href="#" class="btn-solid theme-danger"><i class="bi bi-trash"></i></a>
                                    <!-- editar -->
                                    <a href="#" class="btn-solid theme-info"><i class="bi bi-eye"></i></a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <!-- mostrar el total de libros en la tabla -->
                            <td colspan="9"><?= count($libros) ?></td>
                        </tr>
                    </tfoot>

                </table>
            </div>
        </main>
        <!-- footer y js bootstrap layout -->
        <!-- pie de página de la aplicación -->
        <?php require_once __DIR__ . '/../partials/footer.partial.php'; ?>

        <!-- js bootstrap básico 6.0 -->
        <?php require_once __DIR__ . '/../layouts/js_bootstrap.php'; ?>

    </div>
</body>

</html>