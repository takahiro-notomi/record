<?php
session_start();

require_once(__DIR__ . '/../auth/auth_login.php');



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
        <section id="profil">
            <div class="profile_img">
                <img class="profileIcon" src="" alt="プロフィールアイコン">
            </div>

            <div class="user_inf">
                <p class="name">User Name</p>
                <p class="uid">UID - </p>
            </div>
            <div class="button_flex">
                <a href="">設定</a>
                <a href="">プロフィールを編集</a>
            </div>
        </section>

        <section id="profil">
            <!-- <img class="profileIcon" src="" alt="プロフィールアイコン"> -->
            <div class="userInfo">
                <p class="name">ユーザーネーム：<span class="user_inf"><?php echo $_SESSION['auth_name']; ?></span></p>
                <p class="mail">メールアドレス：<span class="user_inf"><?php echo $_SESSION['auth_mail']; ?></span></p>
            </div>
        </section>

        <!-- <section id="">

        </section> -->
    </main>

    <!-- ここからフッター -->
    <footer>

    </footer>
</body>

</html>