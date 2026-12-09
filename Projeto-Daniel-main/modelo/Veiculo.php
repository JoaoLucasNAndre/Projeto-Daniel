<?php
abstract class Veiculo
{
    protected $cliente;
    protected $marca;
    protected $modelo;
    protected $ano;
    protected $problema;



    public function getCliente()
    {
        return $this->cliente;
    }

    public function setCliente($cliente): self
    {
        $this->cliente = $cliente;

        return $this;
    }

    public function getMarca()
    {
        return $this->marca;
    }

    public function setMarca($marca): self
    {
        $this->marca = $marca;

        return $this;
    }

    public function getModelo()
    {
        return $this->modelo;
    }

    public function setModelo($modelo): self
    {
        $this->modelo = $modelo;

        return $this;
    }

    public function getAno()
    {
        return $this->ano;
    }

    public function setAno($ano): self
    {
        $this->ano = $ano;

        return $this;
    }

    public function getProblema()
    {
        return $this->problema;
    }

    public function setProblema($problema): self
    {
        $this->problema = $problema;

        return $this;
    }

    abstract function __toString();
}
