<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>観光案内サイト・旅行会社向け 無料ホームページテンプレート tp_travel1</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="ここにサイト説明を入れます">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/siki.css">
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
                <h2>夏のアクティビティ<span class="small">Summer Activities</span></h2>
                <!--大きな画像を読み込む為のボックスなので削除しないで下さい-->
                <!-- <div class="thumbnail-view-parts"></div> -->
                <!--サムネイルブロック-->
                <!-- <div class="thumbnail-parts">
                    <img src="images/natsu.jpg" alt="">
                    <img src="images/kawaasobi.jpg" alt="">
                    <img src="images/3.jpg" alt="">
                </div> -->
                <section>
                        <h1>夏 – 海でのサーフィンとアクティビティ</h1>
                        <p>夏の海では、サーフィンやビーチバレーなどのアクティブなアクティビティが人気です。<br>賑やかなビーチで、爽やかな海風を感じながら楽しめます。夏の暑さを海で乗り切り、アクティブに過ごすには最適な季節です。</p>
                        <h6>夏（6月～8月）</h6>
                        <div class="center">
                        <br>
                        <h5> 神奈川・湘南原</h5>
                        <img src="images/湘南.png.jpg" alt="湘南">
                        <h7><span class="font">アクティビティ:</span>サーフィン・ビーチバレー・ジェットスキー</h7>
                        <p class="activity"><span class="font">見どころ: </span>夏の湘南はビーチスポーツに最適なシーズン。青い海と空が広がる中で、サーフィンやビーチバレーを楽しみながら、エネルギッシュな海を満喫できます。ジェットスキーで爽快に海を駆け抜け、夏の海の魅力を体験できます。</p>
                        <br>
                        <h5>徳島・吉野川</h5>
                        <img src="images/吉野川.png.jpg" alt="吉野川">
                        <h7><span class="font">アクティビティ:</span>ラフティング・カヌー・川遊び</h7>
                        <p class="activity"><span class="font">見どころ: </span>吉野川では、夏の暑さをしのぎながらラフティングやカヌーを楽しめます。川の清らかな水とともに、涼しさを感じながら冒険を楽しめる場所です。周囲の緑と川の流れが心地よく、自然と一体になれるスポットです。</p>
                        <br>
                        <h5> 山梨・河口湖</h5>
                        <img src="images/河口湖.png.jpg" alt="河口湖">
                        <h7><span class="font">アクティビティ:</span>ボート・カヌー</h7>
                        <p class="activity"><span class="font">見どころ: </span>河口湖は富士山を望む絶景スポットで、夏の澄んだ空気の中でボートやカヌーが楽しめます。湖面に映る富士山と湖畔の自然が美しく、穏やかな水面でリラックスできる夏のアクティビティにぴったりです。</p>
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
