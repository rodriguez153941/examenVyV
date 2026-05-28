<?php
class Restaurante{
    public function __construct(){

    }

    public function procesarComanda(string $comanda): string{
        $comandaMinus = strtolower($comanda);
        $partes = explode(" ",$comandaMinus);
        if($partes[0]=="añadir"){
            if(count($partes)==3){
                return $partes[1] . " x" .$partes[2];
            }
            else{
                return $partes[1] . " x1";
            }
        }
        return "";
    }
}

?>