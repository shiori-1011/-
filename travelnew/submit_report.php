<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>toukou</title>
    <link rel="sylesheet" href="css/reset.css">
    <link rel="stylesheet" href="./css/style.css">
    <script src="./js/form.js"></script>
</head>
<body>
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>
<div class="kutikomi">
    <?php
        require 'db_connect.php'; // DB接続

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $item_id = isset($_POST['item_id']) ? htmlspecialchars($_POST['item_id'], ENT_QUOTES, 'UTF-8') : '';
            $rating = isset($_POST['rating']) ? htmlspecialchars($_POST['rating'], ENT_QUOTES, 'UTF-8') : '';
            $review_text = isset($_POST['review_text']) ? htmlspecialchars($_POST['review_text'], ENT_QUOTES, 'UTF-8') : '';
            // データベースに挿入
            $sql = "INSERT INTO report_date (item_id, rating, review_text) VALUES (:item_id, :rating, :review_text)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':item_id', $item_id);
            $stmt->bindParam(':rating', $rating);
            $stmt->bindParam(':review_text', $review_text);
            if ($stmt->execute()) {
                echo "口コミが投稿されました。";
            } else {
                echo "エラーが発生しました。";
            }
        } else {
            echo "不正なリクエストです。";
        }
    ?>
    <button2>
        <a href = "index.php">TOPへ</a>
    </buttn2>
</div>
<?php require_once dirname(__FILE__) . '../temp/footer.php'; ?>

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

