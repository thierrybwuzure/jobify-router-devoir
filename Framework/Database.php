<?php
namespace Framework;
use PDO;
use PDOException;
use Exception;

class Database{
    public $conn;

    /**
     * CONSTRUCTOR TO CONNECT TO DB
     * 
     * @param array $config
     */

    public function __construct($config){
        $dsn = "pgsql:host={$config['host']};"
             . "port={$config['port']};"
             . "dbname={$config['dbname']};"
             . "sslmode={$config['sslmode']}";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
        ];

        try{
            $this->conn = new PDO($dsn, $config['username'],$config['password'],$options);
            // echo 'connected';
        
            } catch(PDOException $e){
            throw new Exception("Database connection failed:{$e->getMessage()}");
        }
    }

    /**
     * QUERY THE DB
     * @param string $query
     * @return PDOStatement
     * @throws PDOException
     */

    public function query($query, $params=[]){
        try{
            $statement = $this->conn->prepare($query);

            // Before execution, bind names params
            // f.e.: bind :id to $id
            foreach($params as $param=>$value){
                $statement->bindValue(':'.$param,$value);
            }

            $statement-> execute();
            return $statement;
        } catch(PDOException $e){
            throw new Exception("Query failed to execute: {$e->getMessage()}");
        }
    }
}