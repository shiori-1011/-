<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>観光案内サイト・旅行会社向け 無料ホームページテンプレート tp_travel1</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="ここにサイト説明を入れます">
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>

<div id="container">

<div id="contents" class="bg2">

<main>

<section>

<h2>四季<span class="small">Season</span></h2>

<div class="list-normal">

<div class="list blur">
<figure class="image"><a href="activities_itemharu.php"><img src="images/haru.jpg" alt=""></a></figure>
<div class="text">
<h4><a href="activities_itemharu.php">春</a></h4>
<p>春は、まるで大きな花束をもらったような気分！寒い冬を乗り越えて、あたたかい日差しが顔を出すと、自然も人も元気いっぱいに。桜が咲き誇り、ピンク色の世界に包まれる瞬間、心が踊ります！ピクニックやお花見、ウキウキしながら外に出かけたくなる季節です。春風に乗って、新しい冒険が待っている予感がしますよ！</p>
</div>
</div>

<div class="list blur reverse">
<figure class="image"><a href="activities_itemnatsu.php"><img src="images/natsu.jpg" alt=""></a></figure>
<div class="text">
<h4><a href="activities_itemnatsu.php">夏</a></h4>
<p>夏が来ると、まるでエネルギーが爆発したかのよう！太陽の光が眩しく、ビーチで泳いだり、バーベキューをしたり、自由に楽しめる最高の季節です！夏祭りや花火大会、友達と一緒に過ごす時間は何にも代えがたい思い出に。アイスクリームやかき氷で暑さをしのぎながら、心も体も全開で楽しんじゃいましょう！夏は、笑顔と冒険がいっぱいの季節です！</p>
</div>
</div>

<div class="list blur">
<figure class="image"><a href="activities_itemaki.php"><img src="images/aki.jpg" alt=""></a></figure>
<div class="text">
<h4><a href="activities_itemaki.php">秋</a></h4>
<p>秋は、自然がカラフルな絵画のように変身する魔法の季節！紅葉が山や公園を鮮やかに彩り、どこを見ても美しい景色が広がります。秋の風は爽やかで、散歩したり、おしゃれなカフェで温かい飲み物を楽しんだりするのが最高に幸せ！そして、秋の味覚は、栗やさつまいも、かぼちゃ…食欲も大爆発！秋は、自然の美しさと美味しいものがいっぱいの楽しい季節です。</p>
</div>
</div>

<div class="list blur reverse">
<figure class="image"><a href="activities_itemhuyu.php"><img src="images/huyu.jpg" alt=""></a></figure>
<div class="text">
<h4><a href="activities_itemhuyu.php">冬</a></h4>
<p>冬は、雪の降る静かな世界に包まれたまるでおとぎ話のような時間！雪景色を見ると、心がぽかぽかしてきますよね。寒さの中で温かいココアを飲んだり、こたつでぬくぬくしたり、冬の楽しみはたくさん！そして、クリスマスや年越しの瞬間は、みんなが笑顔で過ごす特別な時間。冬は、家族や友達との絆が深まる、心温まる季節です！
</div>
</div>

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
