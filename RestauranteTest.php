<?php
require_once 'vendor/autoload.php';
use PHPUnit\Framework\TestCase;

class RestauranteTest extends TestCase{
    private Restaurante $restaurante;

    protected function setUp(): void{
        $this->restaurante = new Restaurante();
    } 

}

?>