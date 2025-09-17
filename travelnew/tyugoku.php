<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>季の旅</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ここにサイト説明を入れます">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/hokkaido.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
<?php require_once dirname(__FILE__) . '../temp/header.php'; ?>
<div id="double-slider">
    <main>
        <h1>中国・四国</h1>
        <h2>観光地</h2>
        <?php
// データベース接続
$pdo = new PDO('mysql:host=localhost;dbname=travel;charset=utf8', 'root', '');

// 商品情報を取得
$stmt = $pdo->query('SELECT * FROM products');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品一覧</title>
</head>
<body>
<h1>商品一覧</h1>
    <!-- お気に入りページへのリンクを追加 -->
    <nav>
        <a href="favorites.php">お気に入り一覧</a>
    </nav>
    <div class="products">
    <?php foreach ($products as $product): ?>
        <?php if ($product['id'] >= 44 && $product['id'] <= 51): ?>  <!-- IDが6以上12以下の場合のみ表示 -->
            <div class="product">
                <a href="detail.php?id=<?php echo $product['id']; ?>">
                    <img src="images/<?php echo basename($product['image_url']); ?>" alt="<?php echo $product['name']; ?>" />
                    <p><?php echo $product['name']; ?></p>
                    <p><?php echo $product['access']; ?></p>
                </a>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
    </div>            
    <!-- <?php
                require 'db_connect.php'; // DB接続
                $stmt = $pdo->query("SELECT * FROM tourist_hokkaido");
                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                ?>
            <table>
            <?php foreach($result as $column):?>
            <tr>
            <td><?php echo $column['City_Name']?></td>
            <td><?php echo $column['Tourist_Site_Name']?></td>
            <td><?php echo $column['Phone_Number']?></td>
            <td><?php echo $column['Access_From_Station']?></td>
            <td><?php echo $column['Access']?></td>
            <td><?php echo $column['Postal_Code']?></td>
            <tr>
            <?php endforeach; ?>
            </table> -->

        </section>
        <section>
            <h2>グルメ</h2>
        </section>
    </main>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
    <script>
    $("#main-slider").slick({
        //ここにオプション
        asNavFor:"#text-slider", //テキストスライダーを追従させる
        autoplay:true            //自動再生
    })
    $("#text-slider").slick({
        //ここにオプション
        draggable:false,         //ドラッグでのスライド禁止
        arrows:false             //矢印非表示
    })
    </script>
  <script>
      // スクロールボタンを表示する
      window.onscroll = function() {
          const button = document.getElementById("scrollToTopBtn");
          if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
              button.style.display = "block"; // スクロールしたら表示
          } else {
              button.style.display = "none"; // 上に戻ったら非表示
          }
      };

      // ページの最上部にスクロールする関数
      function scrollToTop() {
          window.scrollTo({
              top: 0,
              behavior: 'smooth' // スムーズにスクロール
          });
      }
  </script>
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
