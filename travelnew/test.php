<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>マイアカウント</title>
</head>
<body>
    <main>
        <?php
            require 'db_connect.php'; // DB接続

            session_start();
            if (!isset($_SESSION['user_id'])) {
                header("Location: login.php");
                exit();
            }
            try {
                $pdo = db_connect();
                $stmt = $pdo->prepare("SELECT * FROM user_login WHERE id = :id");
                $stmt->execute(['id' => $_SESSION['user_id']]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $error = "エラーが発生しました: " . $e->getMessage();
            }
        ?>
        <h1>マイアカウント</h1>
        <?php if (isset($user)): ?>
            <p>ようこそ、<?php echo htmlspecialchars($user['name']); ?>さん</p>
            <!-- ここにユーザー固有の情報や機能を追加 -->
        <?php else: ?>
            <p>ユーザー情報の取得に失敗しました。</p>
        <?php endif; ?>
        <a href="logout.php">ログアウト</a>
    </main>
</body>
</html>