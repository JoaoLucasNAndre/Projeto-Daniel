<?php

require_once("modelo/Carro.php");
require_once("util/Conexao.php");

class CarroDAO {

    public function inserir(Carro $carro) {
        //Persistir o objeto $carro no banco de dados
        $sql = "INSERT INTO carros
                    (cliente, marca, modelo, ano, problema)
                VALUES (?, ?, ?, ?, ?)";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array(
            $carro->getCliente(),
            $carro->getMarca(),
            $carro->getModelo(),
            (int) $carro->getAno(),
            $carro->getProblema()
        ));
    }

    public function listarTodos() {
        $sql = "SELECT * FROM carros";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $carros = $this->mapear($dados);
        return $carros;
    }

    public function buscarPorId($idCarro) {
        $sql = "SELECT * FROM carros WHERE id = ?";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array((int) $idCarro));
        $dados = $stm->fetchAll();

        //NULL (caso não encontre um carro)
        if(count($dados) == 0)
            return null;

        //Objeto do carro encontrado
        $carros = $this->mapear($dados);
        return $carros[0];
    }

    public function excluir($id) {
        $sql = "DELETE FROM carros WHERE id = ?";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(array((int) $id));

        //true se apagou algum carro, false se o ID não existia
        return $stm->rowCount() > 0;
    }

    private function mapear(array $dados): array {
        $carros = array();

        foreach($dados as $d) {
            $carro = new Carro();
            $carro->setId($d["id"]);
            $carro->setCliente($d["cliente"]);
            $carro->setMarca($d["marca"]);
            $carro->setModelo($d["modelo"]);
            $carro->setAno($d["ano"]);
            $carro->setProblema($d["problema"]);

            array_push($carros, $carro);
        }

        return $carros;
    }

}
