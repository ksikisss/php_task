<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

    <h2>Форма: Метод GET</h2>
    <form method="GET" action="">
        <input type="text" name="get_field" placeholder="GET дані (URL)" required>
        <button type="submit">Надіслати GET</button>
    </form>

    <hr>

    <?php
        $get_data = '';
        if (isset($_GET['get_field'])) {
            $get_data = htmlspecialchars($_GET['get_field']);
        }
    ?>

    <h3>Результат GET-запиту</h3>
    <?php if ($get_data): ?>
        <p>Отримані дані з GET: <?php echo $get_data; ?></p>
        <p class="note">Ці дані були видимі в адресному рядку браузера.</p>
    <?php else: ?>
        <p>Дані GET ще не надіслані.</p>
    <?php endif; ?>

    <hr>

    <h2>Форма: Метод POST</h2>
    <form method="POST" action="">
        <input type="text" name="post_field" placeholder="POST дані (Тіло запиту)" required
            value="<?php
                echo htmlspecialchars($_POST['post_field'] ?? '', ENT_QUOTES);
            ?>">
        <button type="submit">Надіслати POST</button>
    </form>

    <?php
        $post_data = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_field'])) {
            $post_data = htmlspecialchars($_POST['post_field']);
        }
    ?>

    <h3>Результат POST-запиту</h3>
    <?php if ($post_data): ?>
        <p>Отримані дані з POST: <?php echo $post_data; ?></p>
        <p class="note">Ці дані були приховані у тілі запиту.</p>
    <?php else: ?>
        <p>Дані POST ще не надіслані.</p>
    <?php endif; ?>

</body>
</html>