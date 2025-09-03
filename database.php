<?php

namespace Sheeya\Remindate;

use PDO;
use exception;

class Database
{
    public function getConnection():PDO
    {
        try
        {
            $pdo=new PDO(dsn: "mysql:host=localhost;port=3306;dbname=remindate",username:"root",password:"SM44@sia");
            $pdo->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } 
        catch(Exception $e)
        {
            dump(vars: $e);
            die();
        }
    }

    public function query($sql,$data=[]):bool
    {
        $conn=$this->getConnection();
        $stmt=$conn->prepare(query:$sql);
        return $stmt->execute(params: $data);
    }
}