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
        <img src="images/登山.jpg" alt="登山">
        <img src="images/湖.jpg" alt="湖">
        <img src="images/キャンプ.jpg" alt="キャンパス">
        </div>
    <section>
            <h6>種類</h6>
            <div class="center">
                <h5>それぞれの各場所で楽しめるアクティビティをさらに詳しく紹介します。</h5>
                <br>
                <h5>山</h5>
                <br>
                <h7>• ハイキング・トレッキング:</h7>
                <p class="activity">山の中を歩きながら、自然を楽しむアクティビティ。四季折々の風景が楽しめます。</p>
                <br>
                <h7>• 登山:</h7>
                <p class="activity">本格的な山登りが好きな方には、登山が最適。高山植物や雄大な景色を堪能できます。</p>
                <br>
                <h7>• ロッククライミング:</h7>
                <p class="activity">スリル満点のアクティビティで、山の岩壁を登る楽しさがあります。</p>
                <br>
                <h5>森</h5>
                <br>
                <h7>• 森林浴:</h7>
                <p class="activity">深い森の中を歩きながら、リラックスする活動。自然の中で心身のリフレッシュができます。</p>
                <br>
                <h7>• ジップライン:</h7>
                <p class="activity">木々の間を滑空するスリリングな体験ができます。</p>
                <br>
                <h7>• バードウォッチング:</h7>
                <p class="activity">静かな森で、野鳥の観察を楽しむことができます。</p>
                <br>
                <h5>高原</h5>
                <br>
                <h7>•サイクリング:</h7>
                <p class="activity">広がる高原の道をサイクリングして、自然の景色を満喫できます。</p>
                <br>
                <h7>• ピクニック:</h7>
                <p class="activity">高原の爽やかな空気の中で、のんびりピクニックを楽しむことができます。</p>
                <br>
                <h7>• 乗馬:</h7>
                <p class="activity">広々とした高原での乗馬体験も人気です。</p>

            </div>

            <h6>季節ごとのアクティビティスポット</h6>
            <h5>四季ごとに人気観光地をご紹介します。</h5>

            <p class="btn"><a href="mountain_spring.php">春のアクティビティ</a></p>
            <p class="btn"><a href="mountain_summer.php">夏のアクティビティ</a></p>
            <p class="btn"><a href="mountain_autumn.php">秋のアクティビティ</a></p>
            <p class="btn"><a href="mountain_winter.php">冬のアクティビティ</a></p>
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
