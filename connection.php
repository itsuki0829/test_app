<?php
require_once('config.php');

function connectPdo()
{
    try {
        return new PDO(DSN, DB_USER, DB_PASSWORD);
    } catch (PDOException $e) {
     
        echo $e->getMessage();
        exit();
    }
}

function createTodoData($todoText)
{
    // var_dump($todoText);
    // exit;
    $dbh = connectPdo();
  
    $sql = 'INSERT INTO todos (content) VALUES ("' . $todoText . '")';
        // var_dump($sql);
        // exit;
    $dbh->query($sql);
}

function getAllRecords()
{
    $dbh = connectPdo();
    $sql = 'SELECT * FROM todos WHERE deleted_at IS NULL';
    // var_dump($dbh->query($sql)->fetchAll());
    return $dbh->query($sql)->fetchAll();
}

