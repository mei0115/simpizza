<?php
session_start();
require 'db.php';

// POSTされたmodeを優先して保存
if (isset($_POST['mode'])) {
    $_SESSION['mode'] = $_POST['mode'];
}

$mode = $_SESSION['mode'] ?? 'diet';;
$stmt = $pdo->prepare("SELECT * FROM toppings WHERE mode = ?");
$stmt->execute([$mode]);
$toppings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>トッピング選択</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Baloo 2', cursive;
    background: linear-gradient(135deg, #ffcccc, #ffe680, #ccffcc, #66ccff, #cc66ff);
    background-size: 400% 400%;
    animation: bgRainbow 10s ease infinite;
    padding: 20px;
    transition: background 0.5s ease;
    text-align: center;
    color: #555; /* 全体文字色をグレーに */
    font-weight: bold;
}

/* タイトル */
h2 {
    font-size: 3em;
    color: #fff; /* タイトル白 */
    text-shadow: 2px 2px 5px rgba(0,0,0,0.3);
    margin-bottom: 0.2em;
}

h3 {
    font-size: 2em;
    color: #fff; /* サブタイトルも白にすると統一感 */
    margin-bottom: 1em;
}

/* 選択肢のコンテナ */
.toppings {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px; 
    margin-bottom: 30px;
}

/* 個別ラベル */
.toppings label {
    display: flex;
    align-items: center;
    justify-content: left;
    width: 250px;  /* 横幅を揃える */
    font-size: 1.2em;
    background: rgba(255, 255, 255, 0.2);
    padding: 15px 20px;
    border-radius: 12px;
    cursor: pointer;
    transition: transform 0.2s, background 0.3s;
}

.toppings label:hover {
    transform: scale(1.05);
    background: rgba(255, 255, 255, 0.4);
}

input[type="checkbox"] {
    width: 25px;
    height: 25px;
    accent-color: #ff9900;
    cursor: pointer;
    transform: scale(1.3);
    margin-right: 10px;
}

/* ボタン */
button {
    padding: 25px 50px;
    background: linear-gradient(45deg, #ff4d4d, #ff9900, #ffff66, #66ff66, #66ccff, #cc66ff);
    background-size: 300% 300%;
    border: none;
    color: white;
    font-weight: bold;
    font-size: 20px;
    cursor: pointer;
    border-radius: 12px;
    transition: all 0.3s ease;
    animation: rainbow 3s ease infinite;
}

button:hover {
    transform: scale(1.1);
    box-shadow: 0 0 20px rgba(255,255,255,0.8);
}

@keyframes rainbow {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes bgRainbow {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
</style>
</head>
<body class="<?= $mode ?>">
<h2><?= $mode === 'diet' ? '🧘 制限モード' : '🍔 爆食モード' ?></h2>
<h3>お気に入りのトッピングはなんですか？？</h3>

<form action="result.php" method="post">
    <div class="toppings">
        <?php foreach ($toppings as $t): ?>
            <label>
                <input type="checkbox" name="toppings[]" value="<?= $t['id'] ?>">
                <?= htmlspecialchars($t['name']) ?>（<?= $t['calories'] ?>kcal / ¥<?= $t['price'] ?>）
            </label>
        <?php endforeach; ?>
    </div>
    <button type="submit">It's my favorite Pizza!</button>
</form>
</body>
</html>
