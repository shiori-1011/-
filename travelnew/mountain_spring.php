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
                        <h1>春 – 高原での花々とハイキング</h1>
                        <p>春の高原は花々が咲き誇り、心地よい気温の中でハイキングが楽しめます。<br>新緑と春の花々が織りなす風景の中で、リフレッシュできる季節です。爽やかな空気を感じながら、自然の中で心も体も癒されます。</p>
                        <h6>春（3月～5月）</h6>
                        <div class="center">
                        <h5> 奈良・吉野山</h5>
                        <img src="images/春_吉野山.jpg" alt="吉野山">
                        <h7><span class="font">アクティビティ:</span>桜観賞・散策</h7>
                        <p class="activity"><span class="font">見どころ: </span>吉野山は春になると、山全体が桜で覆われ、その美しさに圧倒されます。上から下まで様々な種類の桜が次々に開花し、色とりどりの花々を散策しながら楽しめます。春の風に揺れる桜の花が、心を和ませてくれる場所です。</p>
                        <br>
                        <h5> 長野・八ヶ岳</h5>
                        <img src="images/春_八ヶ岳.png" alt="八ヶ岳">
                        <h7><span class="font">アクティビティ:</span>ハイキング・トレッキング</h7>
                        <p class="activity"><span class="font">見どころ: </span>春八ヶ岳の春は新緑が美しく、山道を歩きながら木々の芽吹きや高山植物を楽しめます。標高が高いため空気が澄んでおり、登るごとに見える絶景が魅力的。山頂からのパノラマビューも必見です。</p>
                        <br>
                        <h5> 福島・磐梯山</h5>
                        <img src="images/春_磐梯山.png" alt="磐梯山">
                        <h7><span class="font">アクティビティ:</span>花見・散策</h7>
                        <p class="activity"><span class="font">見どころ: </span>磐梯山の春は桜が満開となり、山麓や湖畔に広がる桜並木が絶景を作り出します。猪苗代湖のほとりを歩きながら、湖面に映る桜と磐梯山の雄大な景色を堪能できます。静かな自然の中で、ゆったりとした時間を過ごせます。</p>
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
