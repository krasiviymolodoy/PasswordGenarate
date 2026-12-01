<?php
ob_start();
require_once __DIR__ . '/passwordGenerate/PasswordGenerate.php';

$generator = new PasswordGenerate();

$password = '';
$error = '';
$strength = '';
$strengthLabel = '';
$history = $generator->getHistory();

$savedLength = 8;
$savedSmall = true;
$savedBig = true;
$savedNumbers = false;
$savedSymbols = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['clear_history'])) {
        $generator->clearHistory();
        $history = [];
    } else {
        $length = (int)($_POST['length'] ?? 8);
        if ($length > 30) {
            $length = 30;
        }
        $lettersSmall = isset($_POST['letters_small']);
        $lettersBig = isset($_POST['letters_big']);
        $numbers = isset($_POST['numbers']);
        $symbols = isset($_POST['symbols']);

        $savedLength = $length;
        $savedSmall = $lettersSmall;
        $savedBig = $lettersBig;
        $savedNumbers = $numbers;
        $savedSymbols = $symbols;

        if ($length < 6) {
            $error = 'Длина пароля должна быть от 6 до 30 символов.';
        } elseif (!$lettersSmall && !$lettersBig && !$numbers && !$symbols) {
            $error = 'Включите хотя бы один набор символов.';
        } else {
            $passwords = $generator->generate($length, 1, $lettersSmall, $lettersBig, $numbers, $symbols);
            if (!empty($passwords)) {
                $password = $passwords[0];
                $generator->addToHistory($password);
                $history = $generator->getHistory();

                // оценка надёжности: по длине и числу наборов
                $types = ($lettersSmall ? 1 : 0) + ($lettersBig ? 1 : 0)
                       + ($numbers ? 1 : 0) + ($symbols ? 1 : 0);

                if ($length >= 12 && $types >= 3) {
                    $strength = 'strong';
                    $strengthLabel = 'Надёжный';
                } elseif ($length >= 8 && $types >= 2) {
                    $strength = 'medium';
                    $strengthLabel = 'Средний';
                } else {
                    $strength = 'weak';
                    $strengthLabel = 'Слабый';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<div class="wrap">

    <header>
        <h1>Генератор <span class="mark">паролей</span></h1>
    </header>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <section class="card">
        <h2>Настройки</h2>
        <form method="POST">
            <div class="field-top">
                <label for="length">Длина пароля</label>
                <output id="length-value" for="length"><?= $savedLength ?></output>
            </div>
            <input type="range" id="length" name="length" min="6" max="30" value="<?= $savedLength ?>">
            <div class="range-scale"><span>6</span><span>30</span></div>

            <div class="sets">
                <label class="check">
                    <input type="checkbox" name="letters_small" <?= $savedSmall ? 'checked' : '' ?>>
                    <span>Строчные (a-z)</span>
                </label>
                <label class="check">
                    <input type="checkbox" name="letters_big" <?= $savedBig ? 'checked' : '' ?>>
                    <span>Заглавные (A-Z)</span>
                </label>
                <label class="check">
                    <input type="checkbox" name="numbers" <?= $savedNumbers ? 'checked' : '' ?>>
                    <span>Цифры (0-9)</span>
                </label>
                <label class="check">
                    <input type="checkbox" name="symbols" <?= $savedSymbols ? 'checked' : '' ?>>
                    <span>Спецсимволы (!#$%)</span>
                </label>
            </div>

            <button type="submit" class="btn btn-generate">Сгенерировать</button>
        </form>
    </section>

    <?php if ($password): ?>
        <section class="card result strength-<?= $strength ?>">
            <h2>Твой пароль</h2>
            <div class="password-row">
                <code id="password-text" class="password-text"><?= htmlspecialchars($password) ?></code>
                <button type="button" id="copy-btn" class="btn btn-copy">Скопировать</button>
            </div>
            <div class="strength-row">
                <div class="meter"><i></i><i></i><i></i></div>
                <span class="strength-label"><?= $strengthLabel ?></span>
            </div>
        </section>
    <?php endif; ?>

    <section class="card history">
        <h2>История (последние 5)</h2>
        <?php if (!empty($history)): ?>
            <ul class="history-list">
                <?php foreach (array_reverse($history) as $i => $item): ?>
                    <li>
                        <button type="button" class="history-item" data-password="<?= htmlspecialchars($item, ENT_QUOTES) ?>">
                            <span class="hi-num"><?= $i + 1 ?></span>
                            <span class="hi-pass"><?= htmlspecialchars($item) ?></span>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>
            <form method="POST">
                <button type="submit" name="clear_history" class="btn btn-clear">Очистить историю</button>
            </form>
        <?php else: ?>
            <p class="empty">История пуста — сгенерируйте первый пароль</p>
        <?php endif; ?>
    </section>

</div>

<div id="toast" class="toast"></div>

<script src="js/script.js"></script>
</body>
</html>