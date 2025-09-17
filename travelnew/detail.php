<?php
// データベース接続
$pdo = new PDO('mysql:host=localhost;dbname=travel', 'root', ''); // DB接続

// 商品IDを取得
$product_id = $_GET['id'];

// 商品情報を取得
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
$stmt->bindParam(':id', $product_id, PDO::PARAM_INT);
$stmt->execute();
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// お気に入り情報を取得 (仮にユーザーID 1)
$user_id = 1; // ここでは仮に固定しています。実際にはログイン機能が必要です。
$stmt = $pdo->prepare('SELECT * FROM favorites WHERE user_id = :user_id AND product_id = :product_id');
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
$stmt->execute();
$is_favorite = $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?>の詳細</title>
    <style>
        .back-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #f0f0f0;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <a href="hokkaido.php" class="back-button">商品一覧に戻る</a>
    
    <h1><?php echo $product['name']; ?></h1>
    <img src="images/<?php echo basename($product['image_url']); ?>" alt="<?php echo $product['name']; ?>" />
    <p><?php echo $product['access']; ?></p>
    <form action="toggle_favorite.php" method="POST">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>" />
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>" />
        <button type="submit">
            <?php echo $is_favorite ? 'お気に入り解除' : 'お気に入り追加'; ?>
        </button>
    </form>
</body>
</html>
