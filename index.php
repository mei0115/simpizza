<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>Slim Pizza</title>
<style>
body {
    font-family: sans-serif;
    background-color: #fff8f0;
    text-align: center;
    padding: 50px;
}

/* ボタン共通 */
button.mode-btn {
    padding: 40px 60px;
    font-size: 28px;
    font-weight: bold;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.5s ease;
    color: white;
    width: 80%;
    max-width: 400px;
    margin: 20px 0;
}

/* ダイエットモード - 虹色から落ち着いた緑へ */
button.diet {
    background: linear-gradient(45deg, red, orange, yellow, green, blue, indigo, violet);
}
button.diet:hover {
    background: #44c767; /* 落ち着いた緑 */
    transform: scale(1.05);
}

/* デブ活モード - 虹色から落ち着いた赤へ */
button.bulk {
    background: linear-gradient(45deg, violet, indigo, blue, green, yellow, orange, red);
}
button.bulk:hover {
    background: #ff4d4d; /* 落ち着いた赤 */
    transform: scale(1.05);
}

h1 {
    font-size: 50px;
    margin-bottom: 10px;
}

h2 {
    font-size: 24px;
    margin-bottom: 30px;
    color: #333;
}

p {
    font-size: 18px;
    margin-bottom: 40px;
}
</style>
</head>
<body>

<h1>🍕Slim Pizza</h1>
<h2>「名前はスリム、心はデブ」</h2>
<p>どっちのモードで挑戦する？</p>

<form action="select.php" method="post">
    <button type="submit" name="mode" value="diet" class="mode-btn diet">🧘 ダイエットモード</button>
</form>

<form action="select.php" method="post">
    <button type="submit" name="mode" value="bulk" class="mode-btn bulk">🍔 デブ活モード</button>
</form>

</body>
</html>