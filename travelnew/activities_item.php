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

<h2>アクティビティスポット詳細<span class="small">Popular Activity Spots Now</span></h2>

<!--大きな画像を読み込む為のボックスなので削除しないで下さい-->
<div class="thumbnail-view-parts"></div>

<!--サムネイルブロック-->
<div class="thumbnail-parts">
<img src="images/1.jpg" alt="">
<img src="images/2.jpg" alt="">
<img src="images/3.jpg" alt="">
</div>

<h3>サムネイルチェンジの使い方</h3>
<p>html側を参考に、表示させたい画像は全て「thumbnail-parts」内に入れて下さい。<br>
大きな画像も兼用するので、ある程度大きめにしておきます。</p>
<p>※必ずthumbnail-view-partsブロックの直後にthumbnail-partsブロックを配置して下さい。<br>
間に他のタグがあると正常に動作しません。</p>

</section>

<section>

<h2>予約状況</h2>

<div class="ta-box">
<table class="ta2">
<caption>大見出しが必要ならcaptionを使う。不要ならcaptionの１行削除。</caption>
<tr>
<th>&nbsp;</th>
<th>8/1</th>
<th>8/2</th>
<th>8/3</th>
<th>8/4</th>
<th>8/5</th>
<th>8/6</th>
</tr>
<tr>
<th>午前</th>
<td>×</td>
<td>△</td>
<td>○</td>
<td>○</td>
<td>○</td>
<td>○</td>
</tr>
<tr>
<th>午後</th>
<td>×</td>
<td>△</td>
<td>○</td>
<td>○</td>
<td>△</td>
<td>×</td>
</tr>
</table>
</div>

<p>このテーブル（.ta2）は、画面幅が狭くなると自動で横スクロールが出ます。<br>
横スクロールさせたい場合は、ta2の外側のta-boxと必ずセットで使って下さい。逆に横スクロールさせたくなければta-boxを外して下さい。</p>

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
