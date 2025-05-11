<?php 
require_once(__DIR__.'/../config/connect_db.php');
require_once(__DIR__.'/../auth/auth_sessiions.php');
require_once(__DIR__.'/../config/utile.php');



function singin($name, $mail, $password){
    $name = h($name);
    $mail = h($mail);
    $password = password_hash($password, PASSWORD_DEFAULT);

    // すでに登録されている場合はメッセージを表示する
    $stmt = connect_db()->prepare("SELECT COUNT(*) FROM users WHERE mail = :mail;");
    $stmt->bindParam(":mail", $mail, PDO::PARAM_STR);
    $stmt->execute();
    $count = $stmt->fetchColumn();
    if($count <= 0){
        // 入力内容をデータベースへ登録
        $stmt = connect_db()->prepare("INSERT INTO users (name, mail, password) VALUES (:name, :mail, :password);");
        $stmt->bindParam(":name",$name ,PDO::PARAM_STR);
        $stmt->bindParam(":mail",$mail ,PDO::PARAM_STR);
        $stmt->bindParam(":password",$password ,PDO::PARAM_STR);
        $stmt->execute();

        $license = true;

    } else {
        $massage = "このメールアドレスはすでに登録されているようです";
        $license = false;
    }

    return $license;
    if(isset($massage)) {
        return $massage;
    }
}