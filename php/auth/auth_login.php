<?php
require_once(__DIR__.'/../config/connect_db.php');
require_once(__DIR__.'/../auth/auth_sessiions.php');



function login($mail, $password){
    $stmt = connect_db()->prepare("SELECT password FROM users WHERE mail = :mail");
    $stmt->bindParam(':mail', $mail, PDO::PARAM_STR);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($results) > 0) {
        $added_password = $results[0]['password'];
        if (password_verify($password, $added_password)) {
            $stmt = connect_db()->prepare("SELECT name FROM users WHERE mail = :mail");
            $stmt->bindParam(':mail', $mail, PDO::PARAM_STR);
            $stmt->execute();
            $license = true;
        } else {
            $license = false;
        }
    } else {
        $license = false;
    }
    
    return $license;
}



// 自動ログイン
function check_login() {
    if(isset($_SESSION['auth_mail']) && $_SESSION['auth_device'] === hash('sha256', $_SERVER['HTTP_USER_AGENT'])){
    } else if(isset($_COOKIE['auth_mail'])) {
        check_token();
    } else {
        redirect('http://localhost:8888/record/php/page/login.php');
    }
}
