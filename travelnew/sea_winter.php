<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>観光案内サイト・旅行会社向け 無料ホームページテンプレート tp_travel1</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="ここにサイト説明を入れます">
<link rel="stylesheet" href="css/huyu.css">
<link rel="stylesheet" href="css/siki.css">
<link rel="stylesheet" href="css/style.css">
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
            <h2>冬のアクティビティ<span class="small">Winter Activities</span></h2>
            <!--大きな画像を読み込む為のボックスなので削除しないで下さい-->
            <!-- <div class="thumbnail-view-parts"></div> -->
            <!--サムネイルブロック-->
            <!-- <div class="thumbnail-parts">
                <img src="images/irumi.jpg" alt="">
                <img src="images/hatumoude.jpg" alt="">
                <img src="images/setubun.jpg" alt="">
            </div> -->
                <section>
                        <h1>冬 – 海でのダイビングとシュノーケリング</h1>
                        <p>冬の海では、ダイビングやシュノーケリングを楽しみながら、冬でも透明度の高い海の中で美しい水中世界を堪能できます。<br>寒い季節でも温暖な海域では、静かな海の中で冬の魅力を感じることができます。</p>
                        <h6>冬（12月～2月）</h6>
                        <div class="center">
                        <br>
                        <h5> 沖縄・宮古島</h5>
                        <img src="images/宮古島.png" alt="宮古島">
                        <h7><span class="font">アクティビティ:</span>ダイビング・シュノーケリング</h7>
                        <p class="activity"><span class="font">見どころ: </span> 宮古島は冬でも温暖な気候を楽しめる海のスポットで、ダイビングやシュノーケリングに最適な季節です。透明度の高い海で色とりどりの熱帯魚やサンゴを観察でき、冬でも心地よい海の世界を堪能できます。</p>
                        <br>
                        <h5> 高知・四万十川</h5>
                        <img src="images/高知・四万十川.jpg" alt="四万十川">
                        <h7><span class="font">アクティビティ:</span>カヌー・川沿い散策</h7>
                        <p class="activity"><span class="font">見どころ: </span> 冬の四万十川は静寂に包まれ、川沿いを散策しながら美しい景色を楽しむことができます。冷たい空気の中、静かな川の流れとともに、自然の美しさを感じながら過ごせる心安らぐ時間が広がります。</p>
                        <br>
                        <h5> 北海道・支笏湖</h5>
                        <img src="images/支笏湖2.png.jpg" alt="支笏湖">
                        <h7><span class="font">アクティビティ:</span>氷上アクティビティ・氷上トレッキング</h7>
                        <p class="activity"><span class="font">見どころ: </span>冬の支笏湖では湖面が凍り、氷上トレッキングや氷上アクティビティが楽しめます。雪景色の中で凍った湖面を歩き、冬ならではの美しい風景と静かな時間を楽しめます。冬のアクティビティにぴったりのスポットです。</p>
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
