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

<div id="contents">

<main>

<section>

<h2 class="l">list_freeスタイルの解説</h2>
<p><a href="destinations.php">観光地ページ（destinations.）</a>で使っているスタイルですが、お好みでclassをふりわけて臨機応変に使うことができます。</p>

<h3 class="marker">list_freeを使うための必須条件</h3>
<p><span class="look">&lt;div class=&quot;list-free&quot;&gt;</span><br>
の中にコンテンツを入れる必要があります。</p>

<h3 class="marker">list_freeの中で使えるコンテンツは以下の３つのコンテンツです。</h3>
<ul>
<li><span class="color-check">&lt;h3&gt;</span>…縦書きの見出し。（小さな端末では横書き）</li>
<li><span class="color-check">&lt;div class=&quot;text&quot;&gt;</span>…テキストが入ったブロック。</li>
<li><span class="color-check">&lt;div class=&quot;image&quot;&gt;</span>…画像が入ったブロック。</li>
</ul>

<h3 class="marker">表示順を操作するclass　<span class="color-check">order1</span>〜<span class="color-check">order3</span></h3>
<p>３つのコンテンツに対して、classでorder1〜order3を割り当てることができます。<br>
orderは数字の小さな順番で表示されます。<br>
※小さな端末ではすべて共通で、「h3」→「text」→「image」の順番で表示されます。</p>

<h3 class="marker">上マージンを操作するclass　<span class="color-check">mt1</span>と<span class="color-check">mt2</span></h3>
<p>３つのコンテンツに対し、上にマージンをとってななめに配置させるのに役立つスタイルです。<br>
※小さな端末ではこの設定は無効です。</p>

<h3 class="marker">主に画像幅を指定するclass　<span class="color-check">w1</span>と<span class="color-check">w2</span></h3>
<p>幅を指定する為に、classでw1(width: 30%)とw2(width: 50%)が準備されています。<br>
imageブロックにお好みで追加して下さい。<br>
※小さな端末ではこの設定は無効です。</p>

</section>

<section>

<h2 class="l">実際に使ってみましょう。</h2>
<p>※画面幅600px以上向けのレイアウトです。600px未満だと全て同じレイアウトになります。</p>

<h3 class="marker mb30">サンプル１</h3>

	<div class="list-free">

	<h3 class="order1">h3見出し</h3>

	<div class="text order2">
	<ul>
	<li>h3…<span class="color-check">order1</span>を指定。</li>
	<li>text…<span class="color-check">order2</span>を指定。</li>
	<li>image…<span class="color-check">order3</span>と幅を指定するための<span class="color-check">w2</span>を指定。</li>
	</ul>
	</div>

	<div class="image w2 order3">
	<img src="images/1.jpg" alt="">
	</div>

	</div>
	<!--/.list-free-->

<h3 class="marker mb30">サンプル２</h3>

	<div class="list-free">

	<h3 class="order1">h3見出し</h3>

	<div class="text order2">
	<ul>
	<li>h3…<span class="color-check">order1</span>を指定。</li>
	<li>text…<span class="color-check">order2</span>を指定。</li>
	<li>image…<span class="color-check">order3</span>と幅を指定するための<span class="color-check">w1</span>を指定。</li>
	</ul>
	</div>

	<div class="image w1 order3">
	<img src="images/1.jpg" alt="">
	</div>

	</div>
	<!--/.list-free-->

<h3 class="marker mb30">サンプル３</h3>

	<div class="list-free">

	<h3 class="order3">h3見出し</h3>

	<div class="text order2">
	<ul>
	<li>h3…<span class="color-check">order3</span>を指定。</li>
	<li>text…<span class="color-check">order2</span>を指定。</li>
	<li>image…<span class="color-check">order1</span>と幅を指定するための<span class="color-check">w2</span>を指定。</li>
	</ul>
	</div>

	<div class="image w2 order1">
	<img src="images/1.jpg" alt="">
	</div>

	</div>
	<!--/.list-free-->

<h3 class="marker mb30">サンプル４</h3>

	<div class="list-free">

	<h3 class="order2">h3見出し</h3>

	<div class="text order3">
	<ul>
	<li>h3…<span class="color-check">order2</span>を指定。</li>
	<li>text…<span class="color-check">order3</span>を指定。</li>
	<li>image…<span class="color-check">order1</span>と幅を指定するための<span class="color-check">w2</span>を指定。</li>
	</ul>
	</div>

	<div class="image w2 order1">
	<img src="images/1.jpg" alt="">
	</div>

	</div>
	<!--/.list-free-->

<h3 class="marker mb30">サンプル５</h3>

	<div class="list-free">

	<h3 class="order2 mt1">h3見出し</h3>

	<div class="text order3 mt2">
	<p>上の「サンプル４」と同じ構成ですが、h3に<span class="color-check">mt1</span>が、textブロックに<span class="color-check">mt2</span>が指定されています。これは上にスペース（マージン）をとるためのもので、縦方向のレイアウトを調整したい場合に使います。</p>
	<p>このブロックではちょっとわかりづらいかもしれませんが、ある程度のコンテンツがある場合におすすめのレイアウトです。</p>
	</div>

	<div class="image w2 order1">
	<img src="images/1.jpg" alt="">
	</div>

	</div>
	<!--/.list-free-->

<h3 class="marker mb30">サンプル５</h3>

	<div class="list-free">

	<div class="text order2">
	<h4>※これはh4見出しです</h4>
	<p>「サンプル１」と同じ内容ですが、見出しにh3を使わずh4を使っています。h4を使う場合は必ずtextブロック内に入れて下さい。</p>
	<p>h3がないので、縦型の見出しがなくなります。</p>
	</div>

	<div class="image w2 order3">
	<img src="images/1.jpg" alt="">
	</div>

	</div>
	<!--/.list-free-->

<h3 class="marker mb30">サンプル６</h3>

	<div class="list-free">

	<div class="text order2">
	<p>見出しなしでも使えます。<br>
	画像にコメントを入れたい場合は、imageブロック内にdivを追加してその中にコメントを入れて下さい。</p>
	</div>

	<div class="image w2 order3">
	<img src="images/1.jpg" alt="">
	<div>
	<p>画像にコメントを入れたい場合は、imageブロック内にdivを追加してその中にコメントを入れて下さい。</p>
	</div>
	</div>

	</div>
	<!--/.list-free-->

<h3 class="marker mb30">サンプル７</h3>

	<div class="list-free">

	<div class="text order2">
	<p>画像は複数入れられます。<br>
	ここでは入れていませんが、上の「サンプル６」のように、画像下コメントも入れることはできます。</p>
	</div>

	<div class="image w2 order3">
	<img src="images/1.jpg" alt="">
	<img src="images/1.jpg" alt="">
	</div>

	</div>
	<!--/.list-free-->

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
