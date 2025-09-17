<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>観光案内サイト・旅行会社向け 無料ホームページテンプレート tp_travel1</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="ここにサイト説明を入れます">
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>

<div id="container">

<div id="contents">

<main>

<section>

<h2>お問い合わせ<span class="small">Contact</span></h2>
<section class="contact">
    <form method="post" action="check_form.php" id="form" class="topBefore">
        <input id="name" type="text" name="name" value="" placeholder="NAME">
        <input id="email" type="text" name="email" value="" placeholder="E-MAIL">
        <input id="tel" type="tel" name="tel" value="" placeholder="TEL">
        <textarea id="message" type="text" name="message" placeholder="MESSAGE"></textarea>
        <input id="submit" type="submit" name="confirm" value="確認画面へ">
    </form>
</section>


</section>

</main>

</div>
<!--/#contents-->

</div>
<!--/#container-->

<?php require_once dirname(__FILE__) . '../temp/footer.php'; ?>

<!--ページの上部へ戻るボタン-->
<div class="pagetop"><a href="#"><i class="fas fa-angle-double-up"></i></a></div>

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
