<?php
session_start();
$pdo = new PDO('mysql:host=localhost;dbname=travel', 'root', ''); // DB接続

$user_id = 1; // 仮のユーザーID（ログイン機能を追加する場合はセッションから取得）

// お気に入り商品を取得
$query = $pdo->prepare('
    SELECT p.* 
    FROM products p
    JOIN favorites f ON p.id = f.product_id
    WHERE f.user_id = :user_id
');
$query->execute(['user_id' => $user_id]);
$favorite_products = $query->fetchAll(PDO::FETCH_ASSOC);

// 画像の存在確認関数
function image_exists($path) {
    return file_exists($path) && is_file($path);
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お気に入り一覧</title>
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
    <h1>お気に入り商品一覧</h1>
    
    <!-- 商品一覧に戻るボタン -->
    <a href="index.php" class="back-button">商品一覧に戻る</a>

    <?php if (empty($favorite_products)): ?>
        <p>お気に入りの商品はありません。</p>
    <?php else: ?>
        <div class="products">
            <?php foreach ($favorite_products as $product): ?>
                <div class="product">
                    <a href="detail.php?id=<?= $product['id'] ?>">
                        <?php
                        $image_path = 'images/' . basename($product['image_url']);
                        if (image_exists($image_path)) {
                            $image_url = $image_path;
                        } else {
                            $image_url = 'images/default.png'; // デフォルト画像のパス
                        }
                        ?>
                        <img src="images/<?php echo basename($product['image_url']); ?>" alt="<?= $product['name'] ?>" width="100">
                        <h2><?= $product['name'] ?></h2>
                        <p><?= $product['access'] ?></p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>
