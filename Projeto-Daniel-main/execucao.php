1<?php
require_once("modelo/Carro.php");
require_once("dao/CarroDAO.php");

$dao = new CarroDAO();

do {
    echo "\n===== OFICINA =====\n";
    echo "1 - Cadastrar carro\n";
    echo "2 - Listar carros\n";
    echo "3 - Buscar carro pelo ID\n";
    echo "4 - Excluir carro\n";
    echo "0 - Sair\n";

    $opcao = readline("Escolha uma opção: ");

    switch ($opcao) {
        case '1':
            $carro = new Carro();

            $carro->setCliente(readline("Nome do cliente: "));
            $carro->setMarca(readline("Marca do carro: "));
            $carro->setModelo(readline("Modelo do carro: "));
            $carro->setAno(readline("Ano do carro: "));
            $carro->setProblema(readline("Problema do carro: "));

            $dao->inserir($carro);
            echo "Carro cadastrado.\n";
            break;

        case '2':
            $carros = $dao->listarTodos();
            foreach($carros as $c){
                echo $c;
            }
            break;

        case '3':
            $id = readline("Digite o ID do carro: ");
            $busCarro = $dao->buscarPorId($id);
            echo $busCarro;
            break;

        case '4':
            $id = readline("Digite o ID do carro que deseja excluir: ");
            $dao->excluir($id);
            echo "carro excluido!!";
            break;

        case '0':
            echo "Programa encerrado.\n";
            break;

        default:
            echo "Opção inválida.\n";
    }
} while ($opcao != '0');
