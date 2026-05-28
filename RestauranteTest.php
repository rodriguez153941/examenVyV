<?php
require_once 'Restaurante.php';
require_once 'vendor/autoload.php';
use PHPUnit\Framework\TestCase;

class RestauranteTest extends TestCase{
    private Restaurante $restaurante;

    protected function setUp(): void{
        $this->restaurante = new Restaurante();
    } 

    public function test_devolver_comanda_vacia(){
        $resultado = $this->restaurante->procesarComanda("");
        $this->assertEquals("",$resultado);
    }

}

?>