<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Categoria;
use App\Models\Producto;

class CategoriaModelTest extends TestCase
{
    use RefreshDatabase;

    // Test para consultar los productos pertenecientes a una categoria
    public function test_consultar_productos(): void{
        $categoria = Categoria::factory()->create([
            'nombre' => 'Tecnologicos'
        ]);

        $producto1 = Producto::factory()->create([
            'nombre' => 'Teclado mecanico',
            'precio' => 75.00,
            'categoria_id' => $categoria->id
        ]);

        $producto2 = Producto::factory()->create([
            'nombre' => 'Audifonos Lenovo',
            'precio' => 25.00,
            'categoria_id' => $categoria->id
        ]);

        $producto3 = Producto::factory()->create([
            'nombre' => 'Monitor LG',
            'precio' => 150.00,
            'categoria_id' => $categoria->id
        ]);

        // Se crea otra categoria con productos para que no se mezclen
        $otraCategoria = Categoria::factory()->create([
            'nombre' => 'Software'
        ]);

        Producto::factory()->create([
            'nombre' => 'Licencia Office',
            'categoria_id' => $otraCategoria->id
        ]);

        $productos = $categoria->productos;

        // Aseguramos que la categoria tenga 3 productos
        $this->assertCount(3, $productos);

        // Se verifica que los productos pertenecen a una categoria
        $this->assertTrue($productos->contains('id', $producto1->id));
        $this->assertTrue($productos->contains('id', $producto2->id));
        $this->assertTrue($productos->contains('id', $producto3->id));

        // Se verifica los nombres de los productos
        $nombresProductos = $productos->pluck('nombre')->toArray();
        $this->assertContains('Teclado mecanico', $nombresProductos);
        $this->assertContains('Audifonos Lenovo', $nombresProductos);
        $this->assertContains('Monitor LG', $nombresProductos);

        // Se verifica que no se mezclen los productos
        $this->assertFalse($productos->contains('nombre', 'Camisa'));
    }

    // Se verifica si una categoria esta vacia esta retorna sin nada
    public function test_categoria_sin_productos(): void{
        $categoria = Categoria::factory()->create([
            'nombre' => 'Categoría Vacía'
        ]);

        $productos = $categoria->productos;

        // Se verifica que la categoria no contenga productos
        $this->assertCount(0, $productos);
        $this->assertTrue($productos->isEmpty());
    }

    //Se fultran los productos activos en una categoria
    public function test_filtrar_productos_activos(): void{
        $categoria = Categoria::factory()->create();

        Producto::factory()->create([
            'nombre' => 'Producto 1',
            'activo' => true,
            'categoria_id' => $categoria->id
        ]);

        Producto::factory()->create([
            'nombre' => 'Producto 2',
            'activo' => true,
            'categoria_id' => $categoria->id
        ]);

        Producto::factory()->create([
            'nombre' => 'Producto 3',
            'activo' => false,
            'categoria_id' => $categoria->id
        ]);

        $productosActivos = $categoria->productos()->where('activo', true)->get();

        // Se verifica los productos activos
        $this->assertCount(2, $productosActivos);
        
        // Se verifica que los productos retornados esten activos por cada fila
        foreach ($productosActivos as $producto) {
            $this->assertTrue($producto->activo);
        }
    }
}