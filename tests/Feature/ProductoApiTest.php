<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Producto;
use App\Models\Categoria;

class ProductoApiTest extends TestCase
{
    use RefreshDatabase;

    // Se consulta un producto por su ID
    public function test_consultar_producto_por_id(): void{
        $categoria = Categoria::factory()->create();
        $producto = Producto::factory()->create([
            'nombre' => 'Procesador i5',
            'precio' => 140.00,
            'categoria_id' => $categoria->id
        ]);

        $response = $this->getJson("/api/consultar-producto/{$producto->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'id' => $producto->id,
                     'nombre' => 'Procesador i5',
                     'precio' => 140.00,
                     'categoria_id' => $categoria->id
                 ]);
    }

    // Se elimmina un producto
    public function test_eliminar_producto(): void{
        $categoria = Categoria::factory()->create();
        $producto = Producto::factory()->create([
            'categoria_id' => $categoria->id
        ]);

        // Se comprueba que existe el producto
        $this->assertDatabaseHas('productos', [
            'id' => $producto->id
        ]);

        $response = $this->deleteJson("/api/eliminar-producto/{$producto->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'message' => 'Producto eliminado correctamente'
                 ]);

        // Se comprueba que no exista registro del producto
        $this->assertDatabaseMissing('productos', [
            'id' => $producto->id
        ]);
    }

    // Se consulta si un producto existe
    public function test_verificar_producto(): void{
        $categoria = Categoria::factory()->create([
            'nombre' => 'Perifericos'
        ]);
        
        $producto = Producto::factory()->create([
            'nombre' => 'Teclado inalambrico',
            'sku' => 'SKU-1000',
            'precio' => 30.00,
            'stock' => 25,
            'activo' => true,
            'categoria_id' => $categoria->id
        ]);

        $productoVerificado = Producto::find($producto->id);

        $this->assertNotNull($productoVerificado);
        
        // Se verifica los datos del producto
        $this->assertEquals('Teclado inalambrico', $productoVerificado->nombre);
        $this->assertEquals('SKU-1000', $productoVerificado->sku);
        $this->assertEquals(30.00, $productoVerificado->precio);
        $this->assertEquals(25, $productoVerificado->stock);
        $this->assertTrue($productoVerificado->activo);
        
        // Se verifica que este asociado a una categoria
        $this->assertNotNull($productoVerificado->categoria);
        $this->assertEquals('Perifericos', $productoVerificado->categoria->nombre);
        
        // Se verifica que se encuentre en la base de datos
        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'nombre' => 'Teclado inalambrico',
            'sku' => 'SKU-1000'
        ]);
    }

    // Retornar error 404 si el producto no existe
    public function test_error_404_producto_no_existente(): void{
        $response = $this->getJson('/api/consultar-producto/999');
        
        // Se retorna el error
        $response->assertStatus(404);
    }
}
