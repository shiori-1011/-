<?php
// データベース接続
$pdo = new PDO('mysql:host=localhost;dbname=travel', 'root', ''); // DB接続

// リクエストからデータを取得
$product_id = $_POST['product_id'];
$user_id = $_POST['user_id'];

// お気に入り情報を確認
$stmt = $pdo->prepare('SELECT * FROM favorites WHERE user_id = :user_id AND product_id = :product_id');
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
$stmt->execute();
$is_favorite = $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;

if ($is_favorite) {
    // お気に入り解除
    $stmt = $pdo->prepare('DELETE FROM favorites WHERE user_id = :user_id AND product_id = :product_id');
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
    $stmt->execute();
} else {
    // お気に入り追加
    $stmt = $pdo->prepare('INSERT INTO favorites (user_id, product_id) VALUES (:user_id, :product_id)');
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
    $stmt->execute();
}

// リダイレクトして詳細ページに戻す
header('Location: detail.php?id=' . $product_id);
exit();
