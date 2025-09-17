<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>口コミ投稿フォーム</title>
    <!-- <link rel="stylesheet" href="css/style.css"> -->
    <link rel="sylesheet" href="css/reset.css">
    <link rel="sylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/report.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&display=swap" rel="stylesheet">
    <script src="js/report.js"></script>
</head>
<body>
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>
<h1>reviw form</h1>
<div class="postmark"></div>
<section>
    <form id="contact" class="form-horizontal" role="form" action="submit_report.php" method="post">
        <div class="form-group">  
            <div class="col-sm-12">
                <input id="item_id" name="item_id" type="text" placeholder="都道府県" class="form-control" required>
            </div>
        </div>
        <div class="stars">
            <span>
                <input id="review01" type="radio" name="rating" value="★★★★★"><label for="review01">★</label>
                <input id="review02" type="radio" name="rating" value="★★★★"><label for="review02">★</label>
                <input id="review03" type="radio" name="rating" value="★★★"><label for="review03">★</label>
                <input id="review04" type="radio" name="rating" value="★★"><label for="review04">★</label>
                <input id="review05" type="radio" name="rating" value="★"><label for="review05">★</label>
            </span>
        </div>        
        <div class="form-group">  
            <div class="col-sm-12">
                <textarea class="form-control" id="review_text" name="review_text" placeholder="REVIEW" required></textarea>
            </div>
        </div>
        <button id="send" name="send" type="submit" class="btn btn-block">send</button>
    </form>
</section>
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
