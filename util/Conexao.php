<?php

class Conexao
{
    private static ?PDO $conexao = null;

    public static function getConexao(): PDO
    {

        if (self::$conexao == null) {

            $opcoes = array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            );

            self::$conexao = new PDO(
                "mysql:host=localhost;port=3306;dbname=oficina;charset=utf8mb4",
                "root",
                "0104",
                $opcoes
            );
        }

        return self::$conexao;
    }
}
