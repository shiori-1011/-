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
                        <h1>夏 – 山登りと避暑</h1>
                        <p>夏の暑さを避けるために、高山登山が最適です。<br>涼しい風と雄大な景色の中で、登山を楽しむことができます。標高の高い場所では、暑さを忘れ、爽やかな気候の中でリフレッシュできます。</p>
                        <h6>夏（6月～8月）</h6>
                        <div class="center">
                        <br>
                        <h5> 長野・美ヶ原高原</h5>
                        <img src="images/夏_美ヶ原高原.jpg" alt="美ヶ原高原">
                        <h7><span class="font">アクティビティ:</span>高原散策・ドライブ</h7>
                        <p class="activity"><span class="font">見どころ: </span>美ヶ原高原は涼しい夏の避暑地。広がる高原の景色を楽しみながら散策やドライブができます。風に揺れる草花や開放感ある風景が、心地よい時間を提供してくれます。</p>
                        <br>
                        <h5> 東京・高尾山</h5>
                        <img src="images/夏_高尾山.jpg" alt="高尾山">
                        <h7><span class="font">アクティビティ:</span>ハイキング・自然観察</h7>
                        <p class="activity"><span class="font">見どころ: </span>都心から近い高尾山は、夏の新緑が美しいハイキングスポット。森林浴をしながら涼しい空気を感じ、途中の展望台からは素晴らしい景色を眺められます。自然との触れ合いが心を癒してくれます。</p>
                        <br>
                        <h5> 栃木・日光</h5>
                        <img src="images/夏_栃木・日光.jpg" alt="栃木・日光">
                        <h7><span class="font">アクティビティ:</span>登山・自然散策賞</h7>
                        <p class="activity"><span class="font">見どころ: </span>日光の山々は夏に登山や自然散策に最適。戦場ヶ原の広がる湿原や中禅寺湖の穏やかな湖面を楽しみながら、涼しい空気と自然の美しさを堪能できます。特に緑豊かな森林の中での散策は、心身をリフレッシュさせてくれます。</p>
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
