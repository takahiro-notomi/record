<?php
session_start();

require_once(__DIR__.'/../auth/auth_sessiions.php');
require_once(__DIR__.'/../auth/auth_login.php');
require_once(__DIR__.'/../config/utile.php');



// ログイン検証とセッション・トークン生成
if (isset($_POST['mail']) && isset($_POST['password'])) {
    $license = login($_POST['mail'], $_POST['password']);
    if($license === true) {
        set_token($_POST['mail'], "");
        redirect('http://localhost:8888/record/php/page/home.php');
        $massage = "ログイン成功！";
    } else {
        $massage = "パスワードとメールアドレスのいずれかに間違いがあるか、アカウントが存在しないようです。";
    }
}

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../../css/def/reset.css">
    <link rel="stylesheet" href="../../css/def/def.css">
    <link rel="stylesheet" href="../../css/page/singin.css">
    <title>RECORD | ログイン</title>
</head>

<body>
    <!-- ここからヘッダー -->
    <header>
        <img class="header_logo" src="../../img/logo/logo.png" alt="">
    </header>

    <!-- ここからフォーム -->
    <main>
        <section id="result">
            <?php
            if (isset($massage)) {
                echo $massage;
            }
            ?>
        </section>

        <form class="newRegistration" action="./login.php" method="post">
            <h2 class="title">ログイン</h2>

            <section id="mail" class="inputSection">
                <label class="inputLabel" for="mail">メールアドレス</label>
                <input class="inputBox" type="text" name="mail" placeholder="sample@example.com" value="">
            </section>
            <section id="password" class="inputSection">
                <label class="inputLabel" for="userPass">パスワード</label>
                <input class="inputBox" type="password" name="password" placeholder="passwrod" value="">
            </section>

            <div class="butBox">
                <button type="submit" class="subBut">ログイン</button>
            </div>
        </form>

    </main>

    <!-- ここからフッター -->
    <footer>

    </footer>
</body>

</html>