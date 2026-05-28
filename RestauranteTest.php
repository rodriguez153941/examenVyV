<?php
require_once 'Restaurante.php';
require_once 'vendor/autoload.php';
use PHPUnit\Framework\TestCase;

class RestauranteTest extends TestCase{
    private Restaurante $restaurante;
    private Menu $menu;

    protected function setUp(): void{
        $this->restaurante = new Restaurante();
    } 

    public function test_devolver_comanda_vacia(){
        $resultado = $this->restaurante->procesarComanda("");
        $this->assertEquals("",$resultado);
    }

    public function test_añadir_plato_devolver_comanda_actualizada(){
        $resultado = $this->restaurante->procesarComanda("añadir Pizza");
        $this->assertEquals("pizza x1",$resultado);
    }

    public function test_eliminar_plato_devolver_comanda_actualizada(){
        $resultado = $this->restaurante->procesarComanda("añadir Pizza");
        $this->assertEquals("pizza x1",$resultado);

        $resultado2 = $this->restaurante->procesarComanda("añadir agua 2");
        $this->assertEquals("agua x2, pizza x1",$resultado2);

        $resultado3 = $this->restaurante->procesarComanda("eliminar agua");
        $this->assertEquals("pizza x1",$resultado3);

        $resultado3 = $this->restaurante->procesarComanda("eliminar pizza");
        $this->assertEquals("La comanda ha sido vaciada",$resultado3);
    }

    public function test_vaciar_comanda_devolver_comanda_actualizada(){
        $resultado = $this->restaurante->procesarComanda("añadir Pizza");
        $this->assertEquals("pizza x1",$resultado);

        $resultado2 = $this->restaurante->procesarComanda("añadir agua 2");
        $this->assertEquals("agua x2, pizza x1",$resultado2);

        $resultado3 = $this->restaurante->procesarComanda("vaciar comanda");
        $this->assertEquals("La comanda ha sido vaciada",$resultado3);
    }

    public function test_cuenta_devolver_cuenta_vacia(){
        $resultado = $this->restuarante->procesarComanda("cuenta");
        $this->assertEquals("Total: 0.00",$resultado);
    }


}

?>