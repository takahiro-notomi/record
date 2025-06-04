<?php
session_start();

require_once(__DIR__ . '/../auth/auth_login.php');



// 自動ログイン(セッションorトークンの確認)
check_login();

?>


<section id="profil">
    <!-- <img class="profileIcon" src="" alt="プロフィールアイコン"> -->
    <div class="userInfo">
        <p class="name">ユーザーネーム：<span class="user_inf"><?php echo $_SESSION['auth_name']; ?></span></p>
        <p class="mail">メールアドレス：<span class="user_inf"><?php echo $_SESSION['auth_mail']; ?></span></p>
    </div>
</section>