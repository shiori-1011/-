<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>
    <link rel="sylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/mypage.css">
    <script src="js/mypage.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body>
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>
<div class="container">
  <div class="welcome">
    <div class="pinkbox">
      <div class="signup nodisplay">
        <h1>register</h1>
        <form action="login.php" method="post" autocomplete="off">
            <input type="text" name="name" placeholder="ユーザー名" required>
            <input type="email" name="email" placeholder="メールアドレス" required>
             <input type="password" name="password" placeholder="パスワード" required>
            <input type="submit" value="登録">
             <!-- <button class="button submit">create account </button> -->
        </form>
      </div>
      <div class="signin">
        <h1>sign in</h1>
        <form action="my_account.php" class="more-padding" method="post" autocomplete="off">
            <input type="text" name="name" placeholder="ユーザー名" required>
            <input type="password" name="password" placeholder="パスワード" required>          <div class="checkbox">
        </div>

          <!-- <button  a href="login"class="button submit">login</button> -->
        </form>
        <?php
            require 'db_connect.php'; // DB接続
 
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $name = $_POST['name'];
                $password = $_POST['password'];
               
                $sql = "SELECT * FROM user_login WHERE name = :name";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['name' => $name]);
                $user = $stmt->fetch();
               
                if ($user && password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['name'] = $user['name'];
                // echo "ログインに成功しました";
                // $msg = "ようこそ" . htmlspecialchars($name, ENT_QUOTES) . "さん";
                // echo $msg;
                // $_SESSION['user_id'] = $user['id'];
                header("Location: my_account.php");
                } else {
                echo "ユーザー名またはパスワードが間違っています";
                }
            }
        ?>      
        </div>
    </div>
    <div class="leftbox">
      <h2 class="title"><span>BLOOM</span>&<br>BOUQUET</h2>
      <p class="desc">pick your perfect <span>bouquet</span></p>
      <img class="flower smaller" src="https://image.ibb.co/d5X6pn/1357d638624297b.jpg" alt="1357d638624297b" border="0">
      <p class="account">have an account?</p>
      <button class="button" id="signin">login</button>
    </div>
    <div class="rightbox">
      <h2 class="title"><span>BLOOM</span>&<br>BOUQUET</h2>
      <p class="desc"> pick your perfect <span>bouquet</span></p>
      <img class="flower" src="https://preview.ibb.co/jvu2Un/0057c1c1bab51a0.jpg"/>
      <p class="account">don't have an account?</p>
      <button class="button" id="signup">sign up</button>
    </div>
  </div>
 </div>

</div><!--jQueryの読み込み-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!--スライドショー（slick）-->
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script src="js/slick.js"></script>

<!--パララックス（inview）-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/protonet-jquery.inview/1.1.2/jquery.inview.min.js"></script>
<script src="js/jquery.inview_set.js"></script>

<!--このテンプレート専用のスクリプト-->
<script src="js/main.js"></script>
<!--デザイン-->
<script src="js/mypage.js"></script>

</body>
</html>
