<?php
require_once("util/Conexao.php");
require_once("modelo/Carro.php");

class CarroDAO
{

    // Cadastra um novo carro no banco
    public function inserir($carro)
    {
        $conexao = Conexao::getConexao();<?php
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

        $consulta = $con->prepare("SELECT * FROM carros WHERE id = ?");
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

        $comando = $con->prepare("DELETE FROM carros WHERE id = ?");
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

        $sql = "INSERT INTO carros (cliente, marca, modelo, ano, problema)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conexao->prepare($sql);
        $stmt->execute([
            $carro->getCliente(),
            $carro->getMarca(),
            $carro->getModelo(),
            (int) $carro->getAno(),
            $carro->getProblema()
        ]);
    }

    // Mostra todos os carros cadastrados
    public function listarTodos()
    {
        $conexao = Conexao::getConexao();

        $carros = $conexao->query("SELECT * FROM carros")->fetchAll(PDO::FETCH_ASSOC);

        if (empty($carros)) {
            echo "Nenhum carro cadastrado.\n";
            return;
        }

        foreach ($carros as $carro) {
            $this->mostrarCarro($carro);
            echo "-------------------------\n";
        }
    }

    // Procura um carro pelo ID e mostra os dados
    public function buscarPorId($id)
    {
        $conexao = Conexao::getConexao();

        $stmt = $conexao->prepare("SELECT * FROM carros WHERE id = ?");
        $stmt->execute([(int) $id]);
        $carro = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($carro) {
            $this->mostrarCarro($carro);
        } else {
            echo "Nenhum carro encontrado com esse ID.\n";
        }
    }

    // Exclui um carro pelo ID
    public function excluir($id)
    {
        $conexao = Conexao::getConexao();

        $stmt = $conexao->prepare("DELETE FROM carros WHERE id = ?");
        $stmt->execute([(int) $id]);

        if ($stmt->rowCount() > 0) {
            echo "Carro excluído com sucesso.\n";
        } else {
            echo "Nenhum carro encontrado com esse ID.\n";
        }
    }

    // Imprime os dados de um carro
    private function mostrarCarro($carro)
    {
        echo "ID: "       . $carro["id"]       . "\n";
        echo "Cliente: "  . $carro["cliente"]  . "\n";
        echo "Marca: "    . $carro["marca"]    . "\n";
        echo "Modelo: "   . $carro["modelo"]   . "\n";
        echo "Ano: "      . $carro["ano"]      . "\n";
        echo "Problema: " . $carro["problema"] . "\n";
    }
}
