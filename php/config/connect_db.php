<?php
require_once(__DIR__.'/user_db.php');



function connect_db() {
    static $dbh = null;
    global $dsn, $user, $pass;
    try{
        $dbh = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        echo ('Database error: ' . $e->getMessage());
        echo ("データベースの接続に失敗しました");
    }

    return $dbh;
}