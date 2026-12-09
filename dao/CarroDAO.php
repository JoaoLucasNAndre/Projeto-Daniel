<?php
require_once("util/Conexao.php");
require_once("modelo/Carro.php");

class CarroDAO
{
    //CADASTRAR
    public function inserir($carro)
    {
        $con = Conexao::getConexao();

        $sql = "INSERT INTO carros (cliente, marca, modelo, ano, problema) VALUES (?, ?, ?, ?, ?)";
        $comando = $con->prepare($sql);

        $comando->execute([
            $carro->getCliente(),
            $carro->getMarca(),
            $carro->getModelo(),
            (int) $carro->getAno(),
            $carro->getProblema()
        ]);
    }

    //LISTAR
    public function listarTodos()
    {
        $con = Conexao::getConexao();

        $resultado = $con->query("SELECT * FROM carros");
        $carros = $resultado->fetchAll();

        if (empty($carros)) {
            echo "Nenhum carro cadastrado.\n";
            return;
        }

        foreach ($carros as $carro) {
            $this->mostrarCarro($carro);
            echo "-------------------------\n";
        }
    }

    //BUSCAR
    public function buscarPorId($id)
    {
        $con = Conexao::getConexao();

        $sql = "SELECT * FROM carros WHERE id = ?";
        $consulta = $con->prepare($sql);

        $consulta->execute([(int) $id]);
        $carro = $consulta->fetch();

        if ($carro) {
            $this->mostrarCarro($carro);
        } else {
            echo "Nenhum carro encontrado com esse ID.\n";
        }
    }

    //APAGAR
    public function excluir($id)
    {
        $con = Conexao::getConexao();

        $sql = "DELETE FROM carros WHERE id = ?";
        $comando = $con->prepare($sql);

        $comando->execute([(int) $id]);

        if ($comando->rowCount() > 0) {
            echo "Carro excluído com sucesso.\n";
        } else {
            echo "Nenhum carro encontrado com esse ID.\n";
        }
    }

    //DADOS
    private function mostrarCarro($carro)
    {
        echo "ID: " . $carro["id"] . "\n";
        echo "Cliente: " . $carro["cliente"] . "\n";
        echo "Marca: " . $carro["marca"] . "\n";
        echo "Modelo: " . $carro["modelo"] . "\n";
        echo "Ano: " . $carro["ano"] . "\n";
        echo "Problema: " . $carro["problema"] . "\n";
    }
}
