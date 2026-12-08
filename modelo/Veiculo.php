<?php
class Veiculo {
    protected $cliente;
    protected $marca;
    protected $modelo;
    protected $ano;
    protected $problema;

    public function setCliente($cliente) {
        $this->cliente = $cliente;
    }

    public function getCliente() {
        return $this->cliente;
    }

    public function setMarca($marca) {
        $this->marca = $marca;
    }

    public function getMarca() {
        return $this->marca;
    }

    public function setModelo($modelo) {
        $this->modelo = $modelo;
    }

    public function getModelo() {
        return $this->modelo;
    }

    public function setAno($ano) {
        $this->ano = $ano;
    }

    public function getAno() {
        return $this->ano;
    }

    public function setProblema($problema) {
        $this->problema = $problema;
    }

    public function getProblema() {
        return $this->problema;
    }
}
