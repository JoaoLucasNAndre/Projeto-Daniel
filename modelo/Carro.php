<?php
require_once("modelo/Veiculo.php");

class Carro extends Veiculo {
    private $id;

    public function getId()
    {
        return $this->id;
    }

    public function setId($id): self
    {
        $this->id = $id;

        return $this;
    }
}
