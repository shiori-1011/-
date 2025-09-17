<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>マイアカウント</title>
    <link rel="sylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/my_account.css">
    <link rel="stylesheet" href="css/cara.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body>
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>
    <main>
        <?php require 'db_connect.php'; // DB接続 ?>
        <h1>マイアカウント</h1>
        <?php
            session_start();
            // ログイン状態を確認
            if (isset($_SESSION['name'])) {
            // ログイン済みの場合
            echo "<h3>" . htmlspecialchars($_SESSION['name']) . "</h3>";
            echo "<a class='logout' href='logout.php'>ログアウト</a>";
            } else {
                // 未ログインの場合、アカウント作成・ログインページへリダイレクト
                header("Location: faq.php");
                exit;
            }
        ?>
        <div class="caption-icon-wrap caption-icon-1">
            <p>
                <a href="favorites.php" class="btn btn-svg">
                    <svg>
                        <rect x="2" y="2" rx="0" fill="none" width=200 height="50"></rect>
                    </svg>
                    <span>お気に入り</span>
                </a>
                <span class="img-caption">／<br>ここに画像の説明<br>＼</span><span class="caption-icon-img"><img src="images/s0050_30_0.png"></span>
            </p>
        </div>    
    </main>
    <?php require_once dirname(__FILE__) . '../temp/footer.php'; ?>
<script>
      // スクロールボタンを表示する
      window.onscroll = function() {
          const button = document.getElementById("scrollToTopBtn");
          if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
              button.style.display = "block"; // スクロールしたら表示
          } else {
              button.style.display = "none"; // 上に戻ったら非表示
          }
      };

      // ページの最上部にスクロールする関数
      function scrollToTop() {
          window.scrollTo({
              top: 0,
              behavior: 'smooth' // スムーズにスクロール
          });
      }
  </script>
<!--開閉ボタン（ハンバーガーアイコン）-->
  <div id="menubar_hdr">
    <div class="menu-icon">
      <span></span><span></span><span></span>
    </div>
  </div>
  <!--jQueryの読み込み-->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <!--スライドショー（slick）-->
  <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
  <script src="js/slick.js"></script>
  <!--パララックス（inview）-->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/protonet-jquery.inview/1.1.2/jquery.inview.min.js"></script>
  <script src="js/jquery.inview_set.js"></script>
  <!--このテンプレート専用のスクリプト-->
  <script src="js/main.js"></script>
</body>
</html>
