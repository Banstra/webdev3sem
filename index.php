<html>

<head>
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
    <title>

        Тестируем PHP

    </title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="https://e.mospolytech.ru/assets/logo-4d9aa449.png" type="image/x-icon">
</head>

<body>
    <header>
        <img class="compact-logo" src="https://e.mospolytech.ru/assets/logo-4d9aa449.png" alt="В начало">
        <h1>Task 1?</h1>
    </header>
    <main><?php echo 'current date:',  date("Y-m-d H:i:s"); ?>
        <form action="/pages/result.php" method="post" target="_blank">
            <h1>Test Form </h1>
            <label for="name">Имя пользователя</label>
            <input type="text" id="username" name="name" required />

            <label for="email">E-mail пользователя</label>
            <input type="email" id="email" name="email" required />

            <label for="type">Тип обращения</label>
            <select id="type" name="type" required>
                <option value="жалоба">Жалоба</option>
                <option value="предложение">Предложение</option>
                <option value="благодарность">Благодарность</option>
            </select>

            <label for="message">Текст обращения</label>
            <textarea id="message" name="message" required></textarea>
            <fieldset class="checkbox-group">
                <legend>Вариант ответа</legend>
                <label><input type="checkbox" name="response[]" value="sms" /> SMS</label>
                <label><input type="checkbox" name="response[]" value="email" /> E-mail</label>
            </fieldset>
            <input type="submit" name="submit">
        </form>
        <a href="./pages/result.php" class="button-link">Перейти на 2 страницу</a>
    </main>

    <footer>
        <model-viewer id="skinModel" src="untitled.glb" ar ar-modes="webxr scene-viewer quick-look" camera-controls
            tone-mapping="neutral" poster="poster.webp" shadow-intensity="1"> </model-viewer>
        <div class="upload-container">

            <input type="file" id="textureInput" accept="image/*">
        </div>

    </footer>

    <script src="./js/skinPicker.js"></script>
</body>

</html>