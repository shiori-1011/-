<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>季の旅</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="ここにサイト説明を入れます">
<link rel="sylesheet" href="css/reset.css">
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>

<body class="home">
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>
<!--スライドショー-->
<aside id="mainimg">

<div class="slide slide1">
<div>
  <h2>魅力的な目的地を発見<span>Discover Stunning Destinations</span></h2>
</div>
</div>

<div class="slide slide2">
<div>
  <h2>忘れられない思い出が待っている<span>Unforgettable memories await</span></h2>
</div>
</div>

<div class="slide slide3">
<div>
  <h2>あなたの究極の旅行ガイド<span>Your Ultimate Travel Guide</span></h2>
</div>
</div>

<div id="loading-text">loading...</div>

</aside>

<div id="container">

<div id="contents" class="bg1">

<main>

  <section>
    <h2>日本の四季<span class="small">Popular tourist destinations for this season</span></h2>
    <div class="list-grid1">
      <div class="list blur">
        <figure><img src="images/haru2.png" alt=""></figure>
        <div class="text">
          <h4>「桜と新緑の季節、日本の美しい始まり」</h4>
          <br>
          <p>満開の桜が彩る風景と、新しい命が芽吹く日本の春を楽しもう！</p>
        </div>
        <p class="btn"><a href="activities_itemharu.php">詳しくみる</a></p>
      </div>
      <div class="list blur">
        <figure><img src="images/natu2.png" alt=""></figure>
          <div class="text">
            <h4>「祭りと海、日本の熱い夏」</h4>
            <br>
            <p>賑やかな夏祭り、青い海、日本の夏は活気に満ちた冒険の季節！</p>
          </div>
        <p class="btn"><a href="activities_itemnatsu.php">詳しくみる</a></p>
      </div>
      <div class="list blur">
        <figure><img src="images/aki2.png" alt=""></figure>
          <div class="text">
            <h4>「紅葉と味覚、日本の秋は特別」</h4>
            <br>
            <p>黄金色に染まる風景と、旬の味覚が詰まった日本の秋を堪能しよう！</p>
          </div>
        <p class="btn"><a href="activities_itemaki.php">詳しくみる</a></p>
      </div>
      <div class="list blur">
        <figure><img src="images/huyu2.png" alt=""></figure>
          <div class="text">
            <h4>「雪景色と温泉、日本の冬の癒し」</h4>
            <br>
            <p>白銀の世界と温かい温泉、日本の冬は心と体を癒す季節です。</p>
          </div>
        <p class="btn"><a href="activities_itemhuyu.php">詳しくみる</a></p>
      </div>
    </div>
    <!--/.list-grid1-->
  </section> 
  <section>
    <h2 class="l">人気のアクティビティスポット<span class="small">Popular Activity Spots Now</span></h2>
    <div class="list-half">
      <h3>空気がおいしい！<i class="fa-solid fa-person-walking"></i></h3>
      <div class="text">
        <h4>山・森・高原のアクティビティ<img src="images/ryokou3.png" alt="" class="kazari"></h4>
        <h5 class="activities">大自然を満喫！</h5>
        <h5 class="activities">山・森・高原のアクティビティで心も体もリフレッシュ</h5>
        <p>日常から解放され、自然の美しさに包まれるひとときを楽しんでみませんか？</p>
        <p>日本には、四季折々の魅力を持つ山・森・高原のアクティビティが満載です。初心者から上級者まで楽しめる体験が揃っているので、どんな方にもぴったりのアクティビティが見つかります!</p>
        <p class="btn"><a href="activities_mountain.php">詳しくみる</a></p>
      </div>
      <div class="image">
        <img src="images/キャンプ.jpg" alt="">
      </div>
    </div>
    <!--/.list-half-->
    <div class="list-half reverse">
      <h3>水がきれい！<i class="fa-regular fa-face-smile-wink"></i></h3>
      <div class="text">
        <h4>海・川・湖のアクティビティ<img src="images/ryokou4.png" alt="" class="kazari4"></h4>
        <h5 class="activities">自然の恵みを感じる！</h5>
        <h5 class="activities">海・川・湖のアクティビティで心身をリフレッシュ</h5>
        <p>忙しい日常を忘れ、清らかな水の音に包まれて、大自然を感じてみませんか？</P>
        <p>日本の美しい水辺では、どんな季節でも楽しめる魅力的なアクティビティがたくさんあります。自然と一体になれる体験を通じて、心も体もリフレッシュしましょう！</p>
        <p class="btn"><a href="activities_sea.php">詳しくみる</a></p>
      </div>
      <div class="image">
        <img src="images/沖縄海.jpg" alt="">
      </div>
    </div>
    <!--/.list-half-->
  </section>
  <section class="bg3 blur">
  <h2><span class="kazari3-wrap">旅行者の声<span class="small">review list</span></span></h2>
  <?php
    require 'db_connect.php'; // DB接続
    $stmt = $pdo->query("SELECT * FROM report_date ORDER BY created_at DESC");
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
  ?>
  <?php foreach ($reviews as $review): ?>
      <div class="reviewcolor">
          <strong><?php echo (htmlspecialchars($review['item_id'], ENT_QUOTES, 'UTF-8')); ?></strong>
          <p><?php echo nl2br(htmlspecialchars($review['rating'], ENT_QUOTES, 'UTF-8')); ?></p>
          <p><?php echo nl2br(htmlspecialchars($review['review_text'], ENT_QUOTES, 'UTF-8')); ?></p>
          <p><em><?php echo $review['created_at']; ?></em></p>
      </div>
      <hr>
  <?php endforeach; ?>
    <a href="events.php" class="button">
    <div class="circle_btn"></div>
    <p class="btn_txt">書き込み画面へ</p></a>
 
</section>
  <!--画面右半分で回転する大きな円形のテキストアニメーション-->
  <img src="images/bg_text1.svg" alt="" class="animation-text spin">
</main>
</div>
<!--/#contents-->
</div>
<?php require_once dirname(__FILE__) . '../temp/footer.php'; ?>
<!--ページの上部へ戻るボタン-->
<!-- <div class="pagetop"><a href="#"><i class="fas fa-angle-double-up"></i></a></div> -->
<script>
      $(function(){
    $('a[href^="#"]').click(function(){
      var adjust = 0;
      var speed = 400;
      var href= $(this).attr("href");
      var target = $(href == "#" || href == "" ? 'html' : href);
      var position = target.offset().top + adjust;
      $('body,html').animate({scrollTop:position}, speed, 'swing');
      return false;
      });
    });
  </script>
</header>
<body>
  <button id="scrollToTopBtn" onclick="scrollToTop()">
    <div class="drop">
      <span class="drop_inner"></span>
    </div>
  </button>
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
