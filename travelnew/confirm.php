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

<h2>確認画面<span class="small">Contact</span></h2>

<!-- フォームの情報はここまでです -->
<form>
        <p>お名前：<?php echo $_POST['name']; ?></p>
        <p>メールアドレス：<?php echo $_POST['email']; ?></p>
        <p>電話番号: <?php echo $_POST['tel']; ?></p>
        <p>性別 : <?php echo $_POST['gender']; ?></p>
        <p>お問い合わせ内容 : <?php echo $_POST['comment']; ?></p>
        <P class="text-center">ご連絡ありがとうございます。</p>
    </form>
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
