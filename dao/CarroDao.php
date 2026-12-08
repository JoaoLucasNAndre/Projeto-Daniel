<?php
require_once("util/Conexao.php");
require_once("modelo/Carro.php");

class CarroDAO {
    public function inserir($carro) {
        $conexao = conectar();

        $cliente = mysqli_real_escape_string($conexao, $carro->getCliente());
        $marca = mysqli_real_escape_string($conexao, $carro->getMarca());
        $modelo = mysqli_real_escape_string($conexao, $carro->getModelo());
        $ano = (int) $carro->getAno();
        $problema = mysqli_real_escape_string($conexao, $carro->getProblema());

        $sql = "INSERT INTO carros (cliente, marca, modelo, ano, problema)
                VALUES ('$cliente', '$marca', '$modelo', $ano, '$problema')";

        mysqli_query($conexao, $sql);
        mysqli_close($conexao);
    }

    public function listarTodos() {
        $conexao = conectar();
        $sql = "SELECT * FROM carros";
        $resultado = mysqli_query($conexao, $sql);

        while ($dados = mysqli_fetch_assoc($resultado)) {
            echo "ID: " . $dados["id"] . "\n";
            echo "Cliente: " . $dados["cliente"] . "\n";
            echo "Marca: " . $dados["marca"] . "\n";
            echo "Modelo: " . $dados["modelo"] . "\n";
            echo "Ano: " . $dados["ano"] . "\n";
            echo "Problema: " . $dados["problema"] . "\n";
            echo "-------------------------\n";
        }

        if (mysqli_num_rows($resultado) == 0) {
            echo "Nenhum carro cadastrado.\n";
        }

        mysqli_close($conexao);
    }

    public function buscarPorId($id) {
        $conexao = conectar();
        $id = (int) $id;
        $sql = "SELECT * FROM carros WHERE id = $id";
        $resultado = mysqli_query($conexao, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            $dados = mysqli_fetch_assoc($resultado);
            echo "ID: " . $dados["id"] . "\n";
            echo "Cliente: " . $dados["cliente"] . "\n";
            echo "Marca: " . $dados["marca"] . "\n";
            echo "Modelo: " . $dados["modelo"] . "\n";
            echo "Ano: " . $dados["ano"] . "\n";
            echo "Problema: " . $dados["problema"] . "\n";
        } else {
            echo "Nenhum carro encontrado com esse ID.\n";
        }

        mysqli_close($conexao);
    }

    public function excluir($id) {
        $conexao = conectar();
        $id = (int) $id;
        $sql = "DELETE FROM carros WHERE id = $id";
        mysqli_query($conexao, $sql);

        if (mysqli_affected_rows($conexao) > 0) {
            echo "Carro excluído com sucesso.\n";
        } else {
            echo "Nenhum carro encontrado com esse ID.\n";
        }

        mysqli_close($conexao);
    }
}
