<?php

interface Menu
    {
        public function getPrice(string $dish): ?float;
    }

class Restaurante implements Menu{
    private array $comanda;
    //private Menu $menu;
    public function __construct(){
        $this->comanda = [];
        //$this->menu = $menu;
    }
    public function getPrice(string $plato): float{}

    private function añadirPlato(string $plato, int $cantidad = 1 ){
        //if($this->menu->getPrice($plato)==null){
        //    return "El plato o existe";
        //}
        if(isset($this->comanda[$plato])){
            $this->comanda[$plato] += $cantidad;
       }
       else{
            $this->comanda[$plato] = $cantidad;
       }
    }

    private function eliminarPlato(string $plato){
        unset($this->comanda[$plato]);
        if(empty($this->comanda)){
            return "La comanda ha sido vaciada";
        }
    }

    private function vaciarComanda(){
        $this->comanda = [];
        return "La comanda ha sido vaciada";
    }

    private function mostrarComanda(): string{
        if(empty($this->comanda)){
            return "";
        }
        $comandas = [];
        ksort($this->comanda);
        foreach($this->comanda as $platos => $cantidad){
            $comandas[] = $platos . " x" . $cantidad;
        }
        $comandasActualizadas = implode(", ",$comandas);
        return $comandasActualizadas;
    }



    public function procesarComanda(string $comanda): string{
        $comandaMinus = strtolower($comanda);
        $partes = explode(" ",$comandaMinus);
        if($partes[0]=="añadir"){
            if(count($partes)==3){
                $this->añadirPlato($partes[1],(int)$partes[2]);
            }
            else{
                $this->añadirPlato($partes[1]);
            }
        }
        else if($partes[0]=="eliminar"){
            $eliminar = $this->eliminarPlato($partes[1]);
            if(is_string($eliminar)){
                return $eliminar;
            }
        }
        else if($partes[0]=="vaciar"){
            $vaciar = $this->vaciarComanda();
            return $vaciar;
        }
        else if($parte[0]=="cuenta"){
            return "Total: 0.00";
        }
        return $this->mostrarComanda();
    }
}

?>