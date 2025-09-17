<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>観光案内サイト・旅行会社向け 無料ホームページテンプレート tp_travel1</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="ここにサイト説明を入れます">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/mypage.css">
</head>
 
<body>
 
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>
 
<div class="container">
  <div class="welcome">
    <div class="pinkbox">
      <div class="signup nodisplay">
        <h1>register</h1>
        <form method="post" autocomplete="off">
            <input type="text" name="name" placeholder="username" required>
            <input type="email" name="email" placeholder="email" required>
             <input type="password" name="password" placeholder="password" required>
            <input type="submit" value="登録">
             <!-- <button class="button submit">create account </button> -->
        </form>
        <?php
            require 'db_connect.php'; // DB接続
   
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = isset($_POST['name']) ? $_POST['name'] : '';
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
       
            $sql = "INSERT INTO user_login (name, email, password) VALUES (:name, :email, :password)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['name' => $name, 'email' => $email, 'password' => $password]);
            echo "登録が完了しました";
            }
        ?>
      </div>
      <div class="signin">
        <h1>sign in</h1>
        <form action="login.php"class="more-padding" method="post" autocomplete="off">
            <input type="text" name="name" placeholder="username" required>
            <input type="password" name="password" placeholder="password" required>          
            <div class="checkbox">
            <input type="submit" value="ログイン">
        </div>
 
          <!-- <button class="button submit">login</button> -->
        </form>
      </div>
    </div>
    <div class="leftbox">
      <h2 class="title"><span>季の旅</span></h2>
      <p class="desc">すてきな旅を</p>
      <img class="flower smaller" src="https://image.ibb.co/d5X6pn/1357d638624297b.jpg" alt="1357d638624297b" border="0">
      <p class="account">have an account?</p>
      <button class="button" id="signin">login</button>
    </div>
    <div class="rightbox">
      <h2 class="title"><span>季の旅</span></h2>
      <p class="desc"> すてきな思い出を</p>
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
 
 