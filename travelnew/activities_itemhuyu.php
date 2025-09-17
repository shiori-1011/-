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
</head>
<body>
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>
<div class="snow-container">
    <div id="container">
    <div id="contents" class="bg2">
    <main>
        <h2>冬<span class="small">Winter</span></h2>
        <!--大きな画像を読み込む為のボックスなので削除しないで下さい-->
        <div class="thumbnail-view-parts"></div>
        <!--サムネイルブロック-->
        <div class="thumbnail-parts">
        <img src="images/irumi.jpg" alt="">
        <img src="images/hatumoude.jpg" alt="">
        <img src="images/setubun.jpg" alt="">
        </div>
    <section>
            <h6>特徴</h6>
            <div class="center">
                <p>冬は澄んだ空気とともに、日本各地で美しい雪景色が広がります。寒さが厳しくなる一方で、温泉や冬の味覚、イルミネーションなど、この季節ならではの楽しみが満載です。北日本では本格的な雪景色が広がり、南日本でも冬の静かな自然が堪能できます。</p>
                <br>
                <h5>• 気候:</h5>
                <p>12月はまだ秋の余韻を感じますが、1月・2月には全国的に冷え込みが厳しくなります。北海道や東北、北陸地方では雪が降り積もり、関東や西日本でも雪がちらつくことがあります。</p>
                <br>
                <h5>• 自然の変化:</h5>
                <p>雪化粧をした山々や街並み、凍った湖、枯れ木に積もる雪が美しい静寂の風景を作り出します。</p>
            </div>
            <h6>魅力</h6>
            <div class="center">
                <h5>1. 雪景色の絶景</h5>
                <p>日本ならではの白銀の世界が広がる冬。銀山温泉（山形）や白川郷（岐阜）など、雪に包まれた街並みはまるで絵画のようです。</p>
                <br>
                <h5>2. 温泉で癒されるひととき</h5>
                <p>冬は温泉のベストシーズン。雪見露天風呂は日本ならではの贅沢な体験です。<br>• おすすめ温泉地: <br>• 草津温泉（群馬）<br>• 乳頭温泉（秋田）<br>• 別府温泉（大分）</p>
                <br>
                <h5>3. 冬の味覚</h5>
                <p>カニ、フグ、あんこう、牡蠣など、体を温める冬の鍋料理が絶品。熱燗やおでんも冬の風物詩です。</p>
                <br>
                <h5>4. 幻想的なイルミネーション</h5>
                <p>全国各地で大規模なイルミネーションイベントが行われ、クリスマスや新年を彩ります。</p>
            </div>
            <h6>イベント</h6>
            <div class="center">
                <h5>1. さっぽろ雪まつり（2月）</h5>
                <p>北海道・札幌で行われる日本最大級の冬の祭典。巨大な雪像や氷像が街中に並び、幻想的な風景を作り出します。</p>
                <br>
                <h5>2. イルミネーション（12月～2月）</h5>
                <p>東京ミッドタウンや長崎ハウステンボスなどのライトアップ。</p>
                <br>
                <h5>3. 初詣（1月1日～）</h5>
                <p>新年の始まりに神社やお寺へ参拝し、一年の健康と幸せを願います。<br>• 有名な初詣スポット: 明治神宮（東京）、伏見稲荷大社（京都）、成田山新勝寺（千葉）</p>
                <br>
                <h5>4. 節分（2月3日頃）</h5>
                <p>邪気を払い、福を招く行事。豆まきや恵方巻を食べる風習があります。</p>
            </div>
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
<!--雪-->
<script src="js/snow.js"></script></body>
</html>
