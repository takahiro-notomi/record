<?php
require_once(__DIR__ . '/../config/connect_db.php');
require_once(__DIR__ . '/../config/utile.php');



function erase_session() {
    $_SESSION = array();
    session_destroy();
}



function erase_cookie($cookieNmae) {
    setcookie($cookieNmae,"",time() - 1000, "/");
}



function erase_token($mail) {
    $stmt = connect_db()->prepare("UPDATE users SET token = NULL, device = NULL WHERE mail = :mail");
    $stmt->bindParam(":mail", $mail, PDO::PARAM_STR);
    $stmt->execute();
}



function set_cookie($cookieNmae, $cookieContents) {
    setcookie(
        $cookieNmae,
        $cookieContents,
        [
            'expires' => time() + 60 * 60 * 24 * 7, // 1週間
            'path' => '/',
            'domain' => 'localhost', // 自分のドメイン
            'secure' => true,      // HTTPS通信でのみ送信
            'httponly' => true,    // JavaScriptからアクセス不可
            'samesite' => 'Strict' // 外部からの送信ブロック
        ]
    );
}



// トークン生成とセットクッキー
function set_token($mail, $name) {
    $token = bin2hex(random_bytes(25));
    $device = hash('sha256', $_SERVER['HTTP_USER_AGENT']);

    $stmt = connect_db()->prepare("UPDATE users SET token = :token, device = :device WHERE mail = :mail");
    $stmt->bindParam(":token", $token, PDO::PARAM_STR);
    $stmt->bindParam(":device", $device, PDO::PARAM_STR);
    $stmt->bindParam(":mail", $mail, PDO::PARAM_STR);
    $stmt->execute();

    if($name == ""){
        $stmt = connect_db()->prepare("SELECT name FROM users WHERE mail = :mail");
        $stmt->bindParam(":mail", $mail, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::ATTR_AUTOCOMMIT);
        $name = $result[0]['name'];
    }

    $_SESSION["auth_name"] = $name;
    $_SESSION["auth_mail"] = $mail;
    $_SESSION["auth_device"] = $device;

    set_cookie("auth_name", $name);
    set_cookie("auth_mail", $mail);
    set_cookie("auth_token", $token);
}



// トークンの確認
function check_token() {
    $stmt = connect_db()->prepare("SELECT name, token, device FROM users WHERE mail = :mail");
    $stmt->bindParam(":mail", $_COOKIE['auth_mail'], PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::ATTR_AUTOCOMMIT);

    if($result[0]['device'] === hash('sha256', $_SERVER['HTTP_USER_AGENT']) && $result[0]['token'] === $_COOKIE['auth_token']){
        set_token($_COOKIE['auth_mail'], $result[0]['name']);
    } else {
        erase_session();
        redirect('http://localhost:8888/record/php/page/login.php');
    }
}