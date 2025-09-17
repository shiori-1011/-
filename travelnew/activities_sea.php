<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>観光案内サイト・旅行会社向け 無料ホームページテンプレート tp_travel1</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="ここにサイト説明を入れます">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/activities.css">
</head>

<body>

<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>

<div id="container">
    <div id="contents" class="bg2">
    <main>
        <h2>アクティビティ<span class="small">activity</span></h2>
        <!--大きな画像を読み込む為のボックスなので削除しないで下さい-->
        <div class="thumbnail-view-parts"></div>
        <!--サムネイルブロック-->
        <div class="thumbnail-parts">
        <img src="images/ダイビング.jpg" alt="">
        <img src="images/サーフィン近jpg.jpg" alt="">
        <img src="images/釣り.jpg" alt="">
</div>

        <!--大きな画像を読み込む為のボックスなので削除しないで下さい-->

    <section>
            <h6>種類</h6>
            <div class="center">
                <h5>それぞれの各場所で楽しめるアクティビティをさらに詳しく紹介します。</h5>
                <br>
                <h5>海</h5>
                <br>
                <h7>• シュノーケリング:</h7>
                <p class="activity">透明な海の中で美しい魚やサンゴ礁を観察し、海の生物と触れ合うことができます。</p>
                <br>
                <h7>• サーフィン:</h7>
                <p class="activity">波に乗って海を駆け抜け、スリル満点の水上スポーツを楽しめます。</p>
                <br>
                <h7>• ジェットスキー:</h7>
                <p class="activity">海上を高速で走り、スピード感あふれる体験ができます。</p>
                <br>
                <h5>川</h5>
                <br>
                <h7>• ラフティング:</h7>
                <p class="activity">深い森の中を歩きながら、リラックスする活動。自然の中で心身のリフレッシュができます。</p>
                <br>
                <h7>• カヌー・カヤック:</h7>
                <p class="activity">穏やかな川を漕ぎ進み、静かな自然の中でリラックスできるアクティビティです。</p>
                <br>
                <h7>• フィッシング:</h7>
                <p class="activity">川辺で静かに過ごしながら、釣りを楽しんでのんびりとした時間を過ごせます。</p>
                <br>
                <h5>湖</h5>
                <br>
                <h7>•ボート・クルージング:</h7>
                <p class="activity">湖上をクルージングし、周囲の美しい風景を楽しみながらリラックスできます。</p>
                <br>
                <h7>• サイクリング:</h7>
                <p class="activity">湖周辺の道を自転車で走り、爽やかな風と美しい景色を楽しみながら快適に過ごせます。</p>
                <br>
                <h7>• 湖畔散策:</h7>
                <p class="activity">湖の周りをのんびり歩きながら、静かな景色や自然を堪能できます。</p>

            </div>

            <h6>季節ごとのアクティビティスポット</h6>
            <h5>四季ごとに人気観光地をご紹介します。</h5>

            <p class="btn"><a href="sea_spring.php">春のアクティビティ</a></p>
            <p class="btn"><a href="sea_summer.php">夏のアクティビティ</a></p>
            <p class="btn"><a href="sea_autumn.php">秋のアクティビティ</a></p>
            <p class="btn"><a href="sea_winter.php">冬のアクティビティ</a></p>
    </section>
</main>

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

</body>
</html>
