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
        <section id="profile">
            <div class="profile_img">
                <img class="profileIcon" src="../../img/user_icon/icon.jpg" alt="プロフィールアイコン">
            </div>

            <div class="user_inf">
                <p class="name"><?php echo $_SESSION['auth_name']; ?></p>
                <p class="mail"><?php echo $_SESSION['auth_mail']; ?></p>
            </div>

            <div class="button_flex">
                <a class="setting" href="">設定</a>
                <a class="edit_profile" href="">プロフィールを編集</a>
            </div>
        </section>

        <section id="user_post_list">

        </section>

    </main>

    <!-- ここからフッター -->
    <footer>

    </footer>
</body>

</html>