<!doctype html>
<html lang="es">

<head>
    <!-- Cargar HEAD, meta etiquetas y diseño de la aplicación -->
    <?php require_once __DIR__ . '/../layouts/head.layout.php'; ?>
    <title>Examen Tema 04 - CRUD Libros - POO Sin Encapsulamiento</title>
</head>

<body>
    <!-- capa principal de la aplicación -->
    <div class="container mt-3">

        <!-- cabecera HEADER de la aplicación -->
        <?php require_once __DIR__ . '/../partials/header.partial.php'; ?>

        <?php require_once __DIR__ . '/../partials/menu.partial.php'; ?>

        <!-- contenido principal de la aplicación -->
        <main>
            <div class="content">
                <legend>Formulario Edición Libro</legend>

                <form action="update.php?id=<?= $id ?>" method="post">

                    <!-- Título -->
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título:</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" value="<?= $libro->titulo ?>" required>
                    </div>

                    <!-- Autor -->
                    <div class="mb-3">
                        <label for="autor" class="form-label">Autor:</label>
                        <input type="text" class="form-control" id="autor" name="autor" value="<?= $libro->autor ?>" required>
                    </div>

                    <!-- Fecha de publicación -->
                    <div class="mb-3">
                        <label for="fecha_publicacion" class="form-label">Fecha de publicación:</label>
                        <input type="date" class="form-control" id="fecha_publicacion" name="fecha_publicacion" value="<?= $libro->fecha_publicacion ?>" required>
                    </div>

                    <!-- Número de páginas -->
                    <div class="mb-3">
                        <label for="numero_paginas" class="form-label">Número de páginas:</label>
                        <input type="number" class="form-control" id="numero_paginas" name="numero_paginas" value="<?= $libro->numero_paginas ?>" required>
                    </div>

                    <!-- Stock -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" class="form-control" id="stock" name="stock" value="<?= $libro->stock ?>" required>
                    </div>

                    <!-- Precio -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio (€):</label>
                        <input type="number" class="form-control" id="precio" name="precio" step="0.01" value="<?= $libro->precio ?>" required>
                    </div>

                    <!-- Categoría -->
                    <!-- Genera dinámicamente el select de categorías a partir del array $categorias -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>

                        <select name="categoria" id="categoria" class="form-select" required>

                            <option value="">Seleccione categoría ...</option>

                            <?php foreach ($categorias as $indice => $categoria) : ?>

                                <option value="<?= $indice ?>">
                                    <?= ($libro->categoria == $indice) ? 'selected' : null ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>
                    <!-- Etiquetas -->
                    <!-- Genera dinámicamente una lista checkbox de etiquetas a partir del array $etiquetas -->
                    <div class="mb-3">
                        <label class="form-label">Etiquetas:</label>

                        <?php foreach ($etiquetas as $indice => $etiqueta) : ?>

                            <div class="form-check">
                                <div class="form-field">

                                    <input type="checkbox" id="etiqueta_<?= $indice ?>" class="check theme-secondary" name="etiquetas[]" value="<?= $indice ?>"
                                        <?= in_array($indice, $libro->etiquetas) ? 'checked' : null ?> />
                                    <label for="etiqueta_<?= $indice ?>"><?= $etiqueta ?></label>

                                </div>
                            </div>

                        <?php endforeach; ?>

                    </div>

                    <br>

                    <div class="btn-group" role="group" aria-label="Basic example">

                        <a class="btn-solid theme-danger" href="index.php" role="button">Cancelar</a>

                        <button type="reset" class="btn-solid theme-warning">Borrar</button>

                        <button type="submit" class="btn-solid theme-primary">Actualizar Libro</button>

                    </div>

                </form>
            </div>

        </main>

        <!-- pie de página de la aplicación -->
        <?php require_once __DIR__ . '/../partials/footer.partial.php'; ?>

        <!-- js bootstrap básico 6.0 -->
        <?php require_once __DIR__ . '/../layouts/js_bootstrap.php'; ?>

    </div>
</body>

</html>