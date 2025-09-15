<?php
session_start();
require 'db.php';

// POSTで受け取ったchoiceを拾う（デフォルトは'eat'）
$choice = $_POST['choice'] ?? 'eat';

// modeもついでにセッションに保持
if (isset($_POST['mode'])) {
    $_SESSION['mode'] = $_POST['mode'];
}

$mode = $_SESSION['mode'] ?? 'diet';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ピザの最終選択</title>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Baloo 2', cursive;
            background-color: #f7f2eb;
            color: #3e2f1c;
            text-align: center;
            padding: 50px;
        }

        h2 {
            font-size: 2.5em;
            margin-bottom: 20px;
            padding: 20px;
            border-radius: 12px;
            color: #fff;
        }

        /* 選択ごとに色分け */
        .eat-title {
            background-color: #ff704d;
            box-shadow: 0 4px 12px rgba(255, 112, 77, 0.5);
        }
        .skip-title {
            background-color: #4da6ff;
            box-shadow: 0 4px 12px rgba(77, 166, 255, 0.5);
        }

        p {
            font-size: 1.3em;
            margin: 12px 0;
        }

        img {
            border-radius: 12px;
            margin: 20px 0;
            max-width: 100%;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        a {
            display: inline-block;
            margin: 15px;
            font-size: 1.2em;
            color: #8b5e3c;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        /* ピザ選択時のギラギラタイトル */
        .eat-title {
            background: linear-gradient(45deg, #ff512f, #f09819);
            color: #fff;
            text-shadow: 0 0 10px #fff, 0 0 20px #ff0, 0 0 30px #ff512f;
            animation: flash 1.2s infinite alternate, glow 2.5s ease-in-out infinite;
            border-radius: 15px;
            padding: 20px;
        }

        /* 点滅 */
        @keyframes flash {
            0%   { opacity: 1; }
            50%  { opacity: 0.7; }
            100% { opacity: 1; }
        }

        /* ギラギラ光る */
        @keyframes glow {
            0%   { text-shadow: 0 0 5px #fff, 0 0 15px #ff0, 0 0 30px #ff512f; }
            50%  { text-shadow: 0 0 20px #fff, 0 0 40px #ff0, 0 0 60px #ff512f; }
            100% { text-shadow: 0 0 5px #fff, 0 0 15px #ff0, 0 0 30px #ff512f; }
        }

    </style>
</head>
<body>

<?php if ($choice === 'eat'): ?>
    <h2 class="eat-title">🍕 それでこそピザLOVER！！！</h2>
    <p>うまいピザ、<strong>食ってこい！！！！</strong></p>
    <p>今日はその欲望を満たす日。それでいい！</p>
    <img src="img/fire.jpg" alt="ジャンキー最高" width="300">
<?php else: ?>
    <h2 class="skip-title">🌿 あなたはえらい！！！！</h2>
    <p>今日の選択、自分を大切にできてるよ。</p>
    <p>心も体も、きっとよろこんでるよ！</p>
    <img src="img/hug.jpg" alt="ヘルシー満足" width="300">
<?php endif; ?>

<br><br>
<a href="index.php">⬅️ もう一回ピザ作ってみる</a> |

</body>
</html>
