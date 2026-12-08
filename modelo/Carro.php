<?php
require_once("modelo/Veiculo.php");

class Carro extends Veiculo {
    private $id;

    public function setId($id) {
        $this->id = $id;
    }

    public function getId() {
        return $this->id;
    }
}
