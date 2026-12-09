<?php
require_once("modelo/Veiculo.php");

class Carro extends Veiculo
{
    private $id;



    public function __toString()
    {
        $dados = "ID: " . $this->getId()  . "\n";
        $dados .= "Nome: " . $this->getCliente() . "\n";
        $dados .= "Marca: " . $this->getMarca() . "\n";
        $dados .= "Modelo: " . $this->getModelo() . "\n";
        $dados .= "Ano: " . $this->getAno() . "\n";
        $dados .= "Problema:" . $this->getProblema() . "\n";
        return $dados;
    }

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
