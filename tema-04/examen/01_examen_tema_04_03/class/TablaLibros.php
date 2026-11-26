<?php

/*
Archivo: TablaLibros.php
Descripción: Clase TablaLibros, se trata de un array de objetos de la clase Libro.

*/

class TablaLibros
{
    public array $Tlibros;

    public function __construct()
    {
        $this->Tlibros = [];
    }

    // Añadir libro
    public function create(Libro $libro): void
    {
        $this->Tlibros[] = $libro;
    }

    // Leer libro
    public function read(int $indice): ?Libro
    {
        return $this->Tlibros[$indice] ?? null;
    }

    // Actualizar libro
    public function update(int $indice, Libro $libro): void
    {
        if (isset($this->Tlibros[$indice])) {
            $this->Tlibros[$indice] = $libro;
        }
    }

    // Eliminar libro
    public function delete(int $indice): void
    {
        if (isset($this->Tlibros[$indice])) {
            unset($this->Tlibros[$indice]);
            $this->Tlibros = array_values($this->Tlibros);
        }
    }

    // Libros de prueba
    public function addLibros(): void
    {
        $this->Tlibros = [
            new Libro(
                1,
                'Las estrellas',
                '2023-03-14',
                'Marta Corral',
                1,
                [0, 4],
                412,
                15,
                19.95
            ),

            new Libro(
                2,
                'Crónicas de la Historia',
                '2021-10-05',
                'Andrés Martín',
                2,
                [1, 5],
                528,
                8,
                24.50
            ),

            new Libro(
                3,
                'Historia de un Surfero',
                '2012-06-21',
                'Mario García',
                3,
                [3],
                296,
                20,
                17.90
            ),

            new Libro(
                4,
                'PHP Es Un Susto',
                '2026-11-25',
                'Raúl Bueno',
                4,
                [1, 4],
                350,
                12,
                29.00
            ),

            new Libro(
                5,
                'Mi casa',
                '2025-09-17',
                'Lucía Aguado',
                0,
                [2, 3],
                244,
                5,
                12.75
            )
        ];
    }

    // Obtener categorías
    public static function getCategorias(): array
    {
        return [
            0 => 'Novela',
            1 => 'Ciencia ficción',
            2 => 'Fantasía',
            3 => 'Historia',
            4 => 'Informática',
            5 => 'Ensayo'
        ];
    }

    // Obtener etiquetas
    public static function getEtiquetas(): array
    {
        return [
            0 => 'Bestseller',
            1 => 'Novedad',
            2 => 'Oferta',
            3 => 'Clásico',
            4 => 'Recomendado',
            5 => 'Edición especial'
        ];
    }

    // Buscar posición mediante id
    public function getIndiceById(int $id): ?int
    {
        foreach ($this->Tlibros as $indice => $libro) {
            if ($libro->id === $id) {
                return $indice;
            }
        }

        return null;
    }

    // Convertir índices de etiquetas en nombres
    public function indice_etiquetas_a_nombres(array $indices): array
    {
        $etiquetas = self::getEtiquetas();

        $nombres = [];

        foreach ($indices as $indice) {
            if (isset($etiquetas[$indice])) {
                $nombres[] = $etiquetas[$indice];
            }
        }

        return $nombres;
    }
}