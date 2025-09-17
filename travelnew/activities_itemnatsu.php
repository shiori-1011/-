<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>観光案内サイト・旅行会社向け 無料ホームページテンプレート tp_travel1</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="ここにサイト説明を入れます">
<link rel="stylesheet" href="css/siki.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>
<div id="container">
<div id="contents" class="bg2">
<main>
    <h2>夏<span class="small">Summer</span></h2>
    <!--大きな画像を読み込む為のボックスなので削除しないで下さい-->
    <div class="thumbnail-view-parts"></div>
    <!--サムネイルブロック-->
    <div class="thumbnail-parts">
    <img src="images/natsu.jpg" alt="">
    <img src="images/kawaasobi.jpg" alt="">
    <img src="images/3.jpg" alt="">
    </div>
<section>
        <h6>特徴</h6>
        <div class="center">
            <p>夏は高温多湿の気候が特徴で、活気とエネルギーに満ちた季節です。海や山でのアクティビティが楽しめる一方、梅雨（6月中旬～7月初旬）の雨も風情を感じさせます。</p>
            <br>
            <h5>• 気候:</h5>
            <p>7月中旬からは本格的な夏が始まり、気温は30℃を超える日が続きます。沖縄や九州では早くから夏が到来します。</p>
            <br>
            <h5>• 自然の変化:</h5>
            <p>緑が生い茂り、紫陽花やヒマワリが見頃を迎えます。夕方には夏の風物詩である花火が夜空を彩ります。</p>
        </div>
        <h6>魅力</h6>
        <div class="center">
            <h5>1. ビーチや海でのアクティビティ</h5>
            <p>海水浴、シュノーケリング、SUP（スタンドアップパドル）などが楽しめます。沖縄や湘南、九十九里浜が人気。</p>
            <br>
            <h5>2. 山や高原での涼を求めた旅行</h5>
            <p>長野や北海道の高原での避暑やキャンプ、トレッキングは爽やかでおすすめ。</p>
            <br>
            <h5>3. 伝統的な夏祭りの華やかさ</h5>
            <p>太鼓や踊り、神輿などの夏祭りは地域ごとの特色があり、日本文化の魅力を存分に楽しめます。</p>
            <br>
            <h5>4. 旬の味覚</h5>
            <p>スイカ、冷やし中華、かき氷など、涼しさを感じる夏グルメが豊富です。</p>
        </div>
        <h6>イベント</h6>
        <div class="center">
            <h5>1. 花火大会（7月～8月）</h5>
            <p>夏の風物詩で、夜空に大輪の花が咲く景色は圧巻。隅田川花火大会（東京）、長岡花火大会（新潟）が有名。</p>
            <br>
            <h5>2. 夏祭り</h5>
            <p>青森ねぶた祭（青森）、徳島阿波おどり（徳島）、祇園祭（京都）は観光客にも人気。</p>
            <br>
            <h5>3. 海開き（7月上旬）</h5>
            <p>海水浴シーズンの幕開け。沖縄や湘南のビーチが賑わいます。</p>
            <br>
            <h5>4. 七夕祭り（7月7日頃）</h5>
            <p>•短冊に願い事を書いて笹に飾る伝統行事。仙台七夕祭りが有名。</p>
            <br>
            <h5>5. お盆（8月中旬）</h5>
            <p>先祖を供養する期間で、墓参りや盆踊りが行われます。</p>
        </div>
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
