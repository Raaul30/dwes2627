<?php

/*
    fichero: Producto.php
    @autor: Raúl Bueno García
    @fecha: 
    @proyecto: proyecto51

    Clase: Producto
    Modalidad: Sin encapsulamiento

    Atributos (públicos):
        - id (int unsigned)
        - nombre (string)
        - descripcion (string)
        - precio (decimal)
        - stock (int)
        - categoria_id (int)

    Métodos:
        - __construct(): parámetros opcionales. Usa ?? para conservar los valores
          que fetch_object('Producto') ya ha asignado antes de llamar al constructor.
*/

class Producto
{
    public ?int $id;
    public ?string $nombre;
    public ?string $descripcion;
    public ?float $precio;
    public ?int $stock;
    public ?int $categoria_id;

    public function __construct(
        ?int $id = null,
        ?string $nombre = null,
        ?string $descripcion = null,
        ?float $precio = null,
        ?int $stock = null,
        ?int $categoria_id = null
    ) {
        $this->id = $id ?? $this->id ?? null;
        $this->nombre = $nombre ?? $this->nombre ?? null;
        $this->descripcion = $descripcion ?? $this->descripcion ?? null;
        $this->precio = $precio ?? $this->precio ?? null;
        $this->stock = $stock ?? $this->stock ?? null;
        $this->categoria_id = $categoria_id ?? $this->categoria_id ?? null;
    }
}