<?php
/** @var string $userName */
/** @var bool $isAuth */

require_once __DIR__ . '/init.php';

/** @var mysqli $dbConnection */
if (!$dbConnection) {
    exit('Не удалось подключиться к базе данных');
}

$categories = getCategories($dbConnection);

if ($categories === false) {
    exit('Не удалось получить категории лотов');
}

$lots = getLots($dbConnection);

if ($lots === false) {
    exit('Не удалось получить лоты');
}

$content = includeTemplate('main.php',
    [
        'categories' => $categories,
        'lots' => $lots,
    ]
);

$layout = includeTemplate('layout.php',
    [
        'title' => 'Главная',
        'userName' => $userName,
        'isAuth' => $isAuth,
        'content' => $content,
        'categories' => $categories,
        'cssClass' => 'container',
    ]
);

print($layout);
