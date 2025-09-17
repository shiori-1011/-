<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>観光案内サイト・旅行会社向け 無料ホームページテンプレート tp_travel1</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="ここにサイト説明を入れます">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/siki.css">
<link rel="stylesheet" href="css/sakura.css">
<link rel="stylesheet" href="css/activities.css">
<script src="js/header.js"></script>
</head>
<body>
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>
    <div class="cherry-blossom-container">
    <span class="petal" style="width: 12px; height: 12px; left: 489px;"></span>
        <div id="container">
        <div id="contents" class="bg2">
            <main>
                <h2>春のアクティビティ<span class="small">Spring Activities</span></h2>
                <!--大きな画像を読み込む為のボックスなので削除しないで下さい-->
                <!-- <div class="thumbnail-view-parts"></div> -->
                <!--サムネイルブロック-->
                <!-- <div class="thumbnail-parts">
                    <img src="images/4.jpg" alt="春１">
                    <img src="images/randoseru.jpg" alt="春２">
                    <img src="images/koinobori.jpg" alt="春３">
                </div> -->
                <section>
                        <h1>春 – 海でのシュノーケリングと散策</h1>
                        <p>春の海では、暖かく穏やかな気候の中でシュノーケリングやビーチ散策が楽しめます。<br>海の透明度が高まり、春の陽気の中でリフレッシュできる季節です。穏やかな波と海風を感じながら、心身を癒すひとときが過ごせます。</p>
                        <h6>春（3月～5月）</h6>
                        <div class="center">
                        <h5>沖縄</h5>
                        <img src="images/沖縄.jpg" alt="沖縄">
                        <h7><span class="font">アクティビティ:</span>シュノーケリング・ダイビング</h7>
                        <p class="activity"><span class="font">見どころ: </span>沖縄の透明度が高く、春の暖かさの中でサンゴ礁や熱帯魚が楽しめます。穏やかな海に囲まれ、リラックスしながらシュノーケリングやダイビングを楽しむことができます。美しい水中世界を満喫できる春のシーズンです。</p>
                        <br>
                        <h5> 埼玉・長瀞</h5>
                        <img src="images/長瀞.jpg" alt="長瀞">
                        <h7><span class="font">アクティビティ:</span>ラフティング・カヌー</h7>
                        <p class="activity"><span class="font">見どころ: </span>見どころ: 春の長瀞では川沿いに咲く桜を眺めながら、ラフティングやカヌーを楽しめます。桜と新緑のコントラストが美しく、自然の中で春の息吹を感じながら川を下ることができます。穏やかな春の風とともにリフレッシュできます。</p>
                        <br>
                        <h5> 滋賀・琵琶湖</h5>
                        <img src="images/琵琶湖.jpg" alt="琵琶湖">
                        <h7><span class="font">アクティビティ:</span>サイクリング・ボートクルージング</h7>
                        <p class="activity"><span class="font">見どころ: </span>春の琵琶湖では桜と新緑が湖畔を彩り、爽やかな風を感じながら楽しめます。ボートクルージングでは湖面から美しい景色を堪能でき、サイクリングではのんびりと自然を満喫できます。春の暖かい日差しの中で心地よい時間を過ごせます。</p>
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
<!--sakura-->
<script src="sakura.js"></script>
</body>
</html>
