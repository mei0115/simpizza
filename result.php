<?php
session_start();
require 'db.php';

$ids = $_POST['toppings'] ?? [];

if (empty($ids)) {
    exit('トッピングが選ばれていません！');
}

// 数値に変換して安全に整形
$in = implode(',', array_map('intval', $ids));
$sql = "SELECT * FROM toppings WHERE id IN ($in)";
$toppings = $pdo->query($sql)->fetchAll();

$total_cal = array_sum(array_column($toppings, 'calories'));
$total_price = array_sum(array_column($toppings, 'price'));
$total_taste = array_sum(array_column($toppings, 'taste_score'));

// 🍕 生地＋チーズ分を追加
$base_cal = 1100;
$base_price = 2400;
$total_cal += $base_cal;
$total_price += $base_price;



// 🍱 比較用の定食リスト
$alternatives = [
    [
        'name' => 'しょうが焼き定食',
        'calories' => 680,
        'items' => ['しょうが焼き', 'ごはん', '味噌汁', 'サラダ', '漬物'],
        'img' => 'shogayaki.jpg',
    ],
    [
        'name' => 'レバニラ定食',
        'calories' => 720,
        'items' => ['レバニラ炒め', 'ごはん', '味噌汁', 'たくあん'],
        'img' => 'rebanira.jpg',
    ],
    [
        'name' => '蒸し鶏野菜定食',
        'calories' => 630,
        'items' => ['蒸し鶏', '白米', 'わかめスープ', '温野菜'],
        'img' => 'mushidori.jpg',
    ],
    [
        'name' => 'オムライス定食',
        'calories' => 690,
        'items' => ['オムライス', 'サラダ', 'スープ'],
        'img' => 'omurice.jpg',
    ]
];

// 🔀 配列をシャッフルして1件だけ選ぶ
$randomIndex = array_rand($alternatives);
$closest = $alternatives[$randomIndex];



$pdo->prepare("INSERT INTO pizzas (mode, topping_ids, total_calories, total_price, total_taste)
  VALUES (?, ?, ?, ?, ?)")
  ->execute([
    $_SESSION['mode'],
    implode(',', $ids),
    $total_cal,
    $total_price,
    $total_taste
]);

$lastId = $pdo->lastInsertId();

// 投票数を取得
$stmt = $pdo->prepare("SELECT COUNT(*) FROM votes WHERE pizza_id = ?");
$stmt->execute([$lastId]);
$votes = $stmt->fetchColumn();

// もし ?json=1 でアクセスされたら JSON を出力して終わり
if (isset($_GET['json'])) {
    header('Content-Type: application/json');
    echo json_encode([
        'id' => $lastId,
        'mode' => $_SESSION['mode'],
        'toppings' => $toppings,
        'total_calories' => $total_cal,
        'total_price' => $total_price,
        'total_taste' => $total_taste,
        'votes' => $votes, // JSONにも含めると便利
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Your Pizza!!</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700&display=swap" rel="stylesheet">


    <style>

        /* 全体 */
        body {
            font-family: 'Baloo 2', cursive;
            background-color: #f7f2eb; /* 優しいセピア系 */
            color: #3e2f1c; /* 濃いブラウン */
            line-height: 1.8;
            padding: 50px;
            text-align: center; /* 全体中央寄せ */
        }

        /* タイトル */
        h2 {
            font-size: 2.5em;
            color: #ffffff;
            background-color: #8b5e3c;
            padding: 20px 0;
            border-radius: 4px;
            margin-bottom: 40px;
        }

        /* 小見出し */
        h3 {
            font-size: 1.8em;
            color: #8b5e3c;
            margin-top: 40px;
            margin-bottom: 20px;
        }

        /* リスト */
        .alt-items {
            margin: 10px 0 20px;
            font-size: 1.2em;
            text-align: center; /* 中央寄せ */
        }
        .alt-items span {
            margin: 0 4px;
        }
        /* 結果カード */
        .result-card {
            background-color: #f4ede1;
            padding: 30px;
            margin: 40px auto;
            display: inline-block;
            border-radius: 4px;
            text-align: center;
        }

        .result-card p {
            font-size: 1.5em;
            margin: 15px 0;
        }

        /* ボタン */
        button {
            display: inline-block;
            padding: 18px 50px;
            font-size: 1.3em;
            font-weight: 600;
            color: #fff;
            background-color: #8b5e3c;
            border: none;
            border-radius: 2px;
            cursor: pointer;
            margin: 15px 10px 15px 0;
        }

        button:hover {
            background-color: #6e4730;
        }

        /* 画像 */
        img {
            border-radius: 4px;
            margin-bottom: 60px;
            max-width: 100%;
        }

        /* リンク */
        a {
            color: #8b5e3c;
            font-weight: bold;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }


        /* 結果表示セクション */
        .result-section {
            text-align: center;       /* 中央寄せ */
            margin: 60px 0;           /* 上下マージン */
            font-family: 'Baloo 2', sans-serif;
        }

        .result-section ul {
            list-style: none;
            padding-left: 0;
            font-size: 1.8em;         /* 少し大きめ */
            margin-bottom: 30px;
        }

        .result-section li {
            margin-bottom: 10px;
        }

        .result-section p {
            font-size: 2em;           /* 合計カロリーや価格、満足度スコアを大きく */
            margin: 15px 0;
            font-weight: 700;
        }



    .vote-section h3 {
        margin: 50px 0 10px 0; /* 上50px、下20px */
    }

    .vote-section form,
    .vote-section p {
        margin: 50px 10px; /* 上下20px */
    }

    .choice-buttons {
        display: flex;
        justify-content: center; /* 中央揃え */
        gap: 20px; /* ボタン間のスペース */
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .choice-buttons form {
        margin: 0; /* フォーム自体の余白をリセット */
    }

    .choice-buttons button {
        padding: 20px 50px;
        font-size: 1.3em;
        font-weight: bold;
        border-radius: 12px;
        cursor: pointer;
        border: none;
        transition: all 0.3s ease;
    }

    /* ピザでいくボタン */
    .choice-buttons button[value="eat"] {
        background-color: #ff704d;
        color: #fff;
    }

    .choice-buttons button[value="eat"]:hover {
        background-color: #ff5722;
        transform: scale(1.05);
    }

    /* 正気に戻るボタン */
    .choice-buttons button[value="skip"] {
        background-color: #4da6ff; /* 青 */
        color: #fff;
    }

    .choice-buttons button[value="skip"]:hover {
        background-color: #1a8cff; /* 濃い青 */
        transform: scale(1.05);
    }

    .animated-title {
        font-size: 3em;
        color: #ffffff;
        text-align: center;
        background-color: #8b5e3c;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        animation: floatGlow 2.5s ease-in-out infinite;
    }

    /* ふわっと上下に浮かぶ＋少し輝く */
    @keyframes floatGlow {
        0%   { transform: translateY(0) scale(1); text-shadow: 0 0 5px #fff5; }
        25%  { transform: translateY(-5px) scale(1.05); text-shadow: 0 0 15px #fff8; }
        50%  { transform: translateY(0) scale(1); text-shadow: 0 0 5px #fff5; }
        75%  { transform: translateY(5px) scale(1.05); text-shadow: 0 0 15px #fff8; }
        100% { transform: translateY(0) scale(1); text-shadow: 0 0 5px #fff5; }
    }

</style>

</head>
<body>
    <h2 class="animated-title">🍕 It's Your Pizza!!</h2>
<div class="result-section">
    <ul>
        <?php foreach ($toppings as $t): ?>
            <li><?= htmlspecialchars($t['name']) ?>（<?= $t['calories'] ?>kcal / ¥<?= $t['price'] ?> / 満足<?= $t['taste_score'] ?>）</li>
        <?php endforeach; ?>
        <li>🍞 生地＋チーズ（<?= $base_cal ?>kcal / ¥<?= $base_price ?>）</li>
    </ul>

    <p>🍽 総カロリー: <?= $total_cal ?> kcal</p>
    <p>💰 価格: ¥<?= $total_price ?></p>
    <p>😋 満足度スコア: <?= $total_taste ?></p>
</div>



    <?php if ($closest): ?>
    <hr>
    <h3>😇 ちなみに… もう少し低いカロリーでこんな定食も食べられるよ！</h3>
    <!-- 定食名とカロリー -->
<h4><?= htmlspecialchars($closest['name']) ?>（<?= $closest['calories'] ?> kcal）</h4>

<!-- リストを横並びにする -->
<div class="alt-items">
    <?php foreach ($closest['items'] as $index => $item): ?>
        <span><?= htmlspecialchars($item) ?></span>
        <?php if ($index < count($closest['items']) - 1): ?>
            <span>・</span>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<img src="img/<?= htmlspecialchars($closest['img']) ?>" 
     alt="<?= htmlspecialchars($closest['name']) ?>" 
     width="300">

    <div class="choice-buttons">
        <form action="finalize.php" method="post">
            <input type="hidden" name="pizza_id" value="<?= $lastId ?>">
            <button type="submit" name="choice" value="eat">🍕 かまわんピザだ！</button>
        </form>

        <form action="finalize.php" method="post">
            <input type="hidden" name="pizza_id" value="<?= $lastId ?>">
            <button type="submit" name="choice" value="skip">😅 正気に戻る</button>
        </form>
    </div>

    <?php endif; ?>

</body>
</html>
