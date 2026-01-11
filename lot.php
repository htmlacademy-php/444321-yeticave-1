<?php
/** @var string $userName */
/** @var bool $isAuth */

require_once __DIR__ . '/init.php';

/** @var mysqli $dbConnection */
if ($dbConnection == false) {
    exit('Не удалось подключиться к базе данных');
}

$lotId = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

if (!$lotId) {
    http_response_code(404);
    exit('ID не найден');
}

$lot = getLotById($dbConnection, $lotId);

if (!$lot) {
    http_response_code(404);
    exit('Лот не найден');
}

$categories = getCategories($dbConnection);

if (!$categories) {
    exit('Не удалось получить категории лотов');
}

$content = includeTemplate('lot.php',
    [
        'lot' => $lot,
    ]
);

$layout = includeTemplate('layout.php',
    [
        'title' => $lot['title'],
        'userName' => $userName,
        'isAuth' => $isAuth,
        'content' => $content,
        'categories' => $categories,
    ]
);

print($layout);