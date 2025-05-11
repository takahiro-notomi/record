<?php
session_start();

require_once(__DIR__.'/../auth/auth_login.php');



// 自動ログイン(セッションorトークンの確認)
check_login();

?>


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../../css/def/reset.css">
    <link rel="stylesheet" href="../../css/def/def.css">
    <link rel="stylesheet" href="../../css/page/home.css">
    <title>RECORD</title>
</head>
<body>
    <!-- ここからヘッダー -->
    <header>
        <img class="header_logo" src="../../img/logo/logo.png" alt="">
    </header>

    <main>
        <h1 class="title">HOME</h1>

        <section id="profil">
            <h2>PROFIL</h2>
            <p class="name">ユーザーネーム：<span class="user_inf"><?php echo $_SESSION['auth_name'];?></span></p>
            <p class="mail">メールアドレス：<span class="user_inf"><?php echo $_SESSION['auth_mail'];?></span></p>
        </section>

        <!-- <section id="">

        </section> -->
    </main>

    <!-- ここからフッター -->
    <footer>

    </footer>
</body>
</html>