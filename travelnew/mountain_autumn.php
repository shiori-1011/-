<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>観光案内サイト・旅行会社向け 無料ホームページテンプレート tp_travel1</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="ここにサイト説明を入れます">
<link rel="stylesheet" href="css/aki.css">
<link rel="stylesheet" href="css/siki.css">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/activities.css">
<script src="js/header.js"></script>
</head>
<body>
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>
    <div class="leaves-container">
        <div id="container">
        <div id="contents" class="bg2">
        <main>
        <h2>秋のアクティビティ<span class="small">Autumn Activities</span></h2>
            <!--大きな画像を読み込む為のボックスなので削除しないで下さい-->
            <!-- <div class="thumbnail-view-parts"></div> -->
            <!--サムネイルブロック-->
            <!-- <div class="thumbnail-parts">
                <img src="images/akikouyou.jpg" alt="">
                <img src="images/tukimi.jpg" alt="">
                <img src="images/unndoukai.jpg" alt="">
            </div> -->
            <section>
                        <h1>秋 – 森での紅葉狩り</h1>
                        <p>秋は森の中で色とりどりの紅葉を楽しめる季節です。。<br>特に森林浴をしながらの紅葉狩りは、心身のリフレッシュにぴったりです。美しい紅葉の景色を眺めながら、ゆったりとした時間を過ごせます。</p>
                        <h6>秋（9月～11月）</h6>
                        <div class="center">
                        <br>
                        <h5> 長野・上高地</h5>
                        <img src="images/秋_上高地.jpg" alt="上高地">
                        <h7><span class="font">アクティビティ:</span>紅葉登山・散策</h7>
                        <p class="activity"><span class="font">見どころ: </span>秋の上高地では、澄んだ空気の中、紅葉が美しく色づき、特に河童橋から望む山々が圧巻です。水面に映る紅葉と山々のコントラストが絶妙で、静かな自然に癒されます。上高地は、紅葉だけでなく、心地よい秋風とともに自然の静けさも楽しめる場所です。</p>
                        <br>
                        <h5> 京都・嵐山</h5>
                        <img src="images/秋_嵐山.jpg" alt="嵐山">
                        <h7><span class="font">アクティビティ:</span>紅葉散策</h7>
                        <p class="activity"><span class="font">見どころ: </span>秋の嵐山は、竹林の道や川沿いを散策しながら、色づいた紅葉を楽しめます。竹林の中を歩くと、風に揺れる紅葉と落ち葉が幻想的な光景を作り出します。紅葉と竹の緑のコントラストが美しく、秋の深まりを感じることができます。</p>
                        <br>
                        <h5> 新潟・妙高山</h5>
                        <img src="images/秋_妙高山.jpg" alt="妙高山">
                        <h7><span class="font">アクティビティ:</span> ハイキング・紅葉観賞</h7>
                        <p class="activity"><span class="font">見どころ: </span> 六甲山は秋に美しい紅葉で染まり、ハイキングしながらその景色を堪能できます。山頂からは神戸市街や海を一望でき、紅葉とともに絶景が広がります。特に秋風を感じながら歩くことができ、心地よいハイキングが楽しめます。</p>
                </section>
        </main>
    </div>
</div>
<!--/#contents-->
</div>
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
<!--紅葉-->
<script src="js/aki.js"></script><!-- JS読み込み -->
</body>
</html>
