<?php

class Database {

    private $host = "sql207.infinityfree.com";
    private $dbname = "if0_42016109_utspraktik";
    private $username = "if0_42016109";
    private $password = "mAItjcRd0P";

    public function connect() {

        try {

            $pdo = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname",
                $this->username,
                $this->password
            );

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $pdo;

        } catch(PDOException $e) {

            die($e->getMessage());

        }

    }

}