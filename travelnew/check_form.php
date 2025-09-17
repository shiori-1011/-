<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // フォームデータの取得
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') : '';
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : '';
    $tel = isset($_POST['tel']) ? htmlspecialchars($_POST['tel'], ENT_QUOTES, 'UTF-8') : '';
    $message = isset($_POST['message']) ? htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8') : '';
} else {
    echo "不正なアクセスです。";
    exit;
}
?>
<div id="container">

<div id="contents">

    <h1>CHECK</h1>
    <section class="contact">
        <form action="submit.php" method="post" id="form"class="topBefore">
            <p id="name">名前: <?php echo $name; ?></p>
            <p id="email">メールアドレス: <?php echo $email; ?></p>
            <p id="tel">電話番号: <?php echo $tel; ?></p>
            <p id="message">メッセージ:<?php echo nl2br($message); ?></textarea>
            <input type="hidden" name="name" value="<?php echo $name; ?>">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <input type="hidden" name="tel" value="<?php echo $tel; ?>">
            <input type="hidden" name="message" value="<?php echo $message; ?>">
            <input type="submit" value="送信">
            <button type="button" onclick="history.back();">修正する</button>
        </form>
    </section>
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
