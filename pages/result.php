<?php
// Получаем заголовки HTTP запроса
$headers = get_headers('https://httpbin.org/get', 1); // пример получения заголовков с httpbin.org
// Если нужно получить заголовки текущего запроса, можно использовать apache_request_headers() или getallheaders()
// Но в задании сказано вывести результат get_headers, поэтому возьмем пример с httpbin.org


$output = print_r($headers, true);

?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <title>Результат get_headers</title>
    <link rel="stylesheet" href="/style.css">

</head>

<body>

    <header>
        <img src="https://e.mospolytech.ru/assets/logo-4d9aa449.png" alt="Логотип МосПолитеха" />
        <h1>Работа: Форма обратной связи и вывод заголовков</h1>
    </header>

    <main>
        <label for="headersOutput"><strong>Результат работы функции get_headers:</strong></label>
        <textarea id="headersOutput" readonly><?php echo htmlspecialchars($output); ?>
        <?php echo htmlspecialchars(implode(',', $_POST)); ?>
    </textarea>

        <br />
        <a href="/index.php" class="button-link">Вернуться на 1 страницу</a>
    </main>

    <footer>
        Задание для самостоятельной работы
    </footer>

</body>

</html>