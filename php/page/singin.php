<?php
session_start();

require_once(__DIR__.'/../auth/auth_singin.php');
require_once(__DIR__.'/../auth/auth_sessiions.php');
require_once(__DIR__.'/../config/utile.php');



// 新規登録
if(isset($_POST['name']) && isset($_POST['mail']) && isset($_POST['password'])) {
    $license = singin($_POST['name'], $_POST['mail'], $_POST['password']);

    if($license === true) {
        set_token($_POST['mail'], $_POST['name']);
        redirect('http://localhost:8888/record/php/page/home.php');
    } else {
        $massage = "このメールアドレスはすでに使用されているようです。";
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
    <title>RECORD | 新規登録</title>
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

        <form class="newRegistration" action="./singin.php" method="post">
            <h2 class="title">新規登録</h2>

            <section id="name" class="inputSection">
                <label class="inputLabel" for="name">ユーザー名</label>
                <input class="inputBox" type="text" name="name" placeholder="record" value="">
            </section>
            <section id="mail" class="inputSection">
                <label class="inputLabel" for="mail">メールアドレス</label>
                <input class="inputBox" type="text" name="mail" placeholder="sample@example.com" value="">
            </section>
            <section id="password" class="inputSection">
                <label class="inputLabel" for="userPass">パスワード</label>
                <input class="inputBox" type="password" name="password" placeholder="passwrod" value="">
            </section>

            <div class="butBox">
                <button type="submit" class="subBut">新規登録</button>
            </div>
        </form>

    </main>

    <!-- ここからフッター -->
    <footer>

    </footer>
</body>
</html>