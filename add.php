<?php
/** @var string $userName */
/** @var bool $isAuth */

require_once __DIR__ . '/init.php';

/** @var mysqli $dbConnection */
if ($dbConnection == false) {
    exit('Не удалось подключиться к базе данных');
}

$errors = [];
$lot = [
    'title' => '',
    'category_id' => '',
    'description' => '',
    'start_price' => '',
    'bid_step' => '',
    'end_date' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lot['title'] = trim($_POST['lot-name'] ?? '');
    $lot['category_id'] = $_POST['category'] ?? '';
    $lot['description'] = trim($_POST['message'] ?? '');
    $lot['start_price'] = trim($_POST['lot-rate'] ?? '');
    $lot['bid_step'] = trim($_POST['lot-step'] ?? '');
    $lot['end_date'] = trim($_POST['lot-date'] ?? '');

    if (empty($lot['title'])) {
        $errors['lot-name'] = 'Введите наименование лота';
    }

    if (empty($lot['category_id']) || $lot['category_id'] === '0') {
        $errors['category'] = 'Выберите категорию';
    }

    if (empty($lot['description'])) {
        $errors['message'] = 'Напишите описание лота';
    }

    if (isset($_FILES['lot-img']) && $_FILES['lot-img']['error'] === UPLOAD_ERR_OK) {
        $fileTmpName = $_FILES['lot-img']['tmp_name'];
        $fileType = mime_content_type($fileTmpName);

        if (!in_array($fileType, ['image/png', 'image/jpeg', 'image/jpg'])) {
            $errors['lot-img'] = 'Загрузите изображение в формате JPG, JPEG или PNG';
        }
    } else {
        $errors['lot-img'] = 'Загрузите изображение';
    }

    if (empty($lot['start_price'])) {
        $errors['lot-rate'] = 'Введите начальную цену';
    } elseif (!is_numeric($lot['start_price']) || $lot['start_price'] <= 0) {
        $errors['lot-rate'] = 'Начальная цена должна быть числом больше нуля';
    } else {
        $lot['start_price'] = (int)$lot['start_price'];
    }

    if (empty($lot['bid_step'])) {
        $errors['lot-step'] = 'Введите шаг ставки';
    } elseif (!is_numeric($lot['bid_step']) || $lot['bid_step'] <= 0) {
        $errors['lot-step'] = 'Шаг ставки должен быть целым числом больше нуля';
    } else {
        $lot['bid_step'] = (int)$lot['bid_step'];
    }

    if (empty($lot['end_date'])) {
        $errors['lot-date'] = 'Введите дату завершения торгов';
    } elseif (!isDateValid($lot['end_date'])) {
        $errors['lot-date'] = 'Дата должна быть в формате ГГГГ-ММ-ДД';
    } else {
        $currentDate = new DateTime();
        $endDate = new DateTime($lot['end_date']);
        $interval = $currentDate->diff($endDate);

        if ($interval->days === 0 && $interval->invert === 0) {
            $errors['lot-date'] = 'Дата окончания должна быть хотя бы на один день позже текущей даты';
        } elseif ($interval->invert === 1) {
            $errors['lot-date'] = 'Дата окончания должна быть в будущем';
        }
    }

    if (empty($errors)) {
        $fileTmpName = $_FILES['lot-img']['tmp_name'];
        $fileExtension = strtolower(pathinfo($_FILES['lot-img']['name'], PATHINFO_EXTENSION));
        $fileName = uniqid() . '.' . $fileExtension;
        $uploadDir = __DIR__ . '/uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $destination = $uploadDir . $fileName;

        if (move_uploaded_file($fileTmpName, $destination)) {
            $imgUrl = '/uploads/' . $fileName;

            //TODO: потом заменить на юзера
            $userId = 1;

            $lotData = [
                'title' => $lot['title'],
                'description' => $lot['description'],
                'img_url' => $imgUrl,
                'start_price' => $lot['start_price'],
                'end_date' => $lot['end_date'],
                'bid_step' => $lot['bid_step'],
                'category_id' => $lot['category_id'],
                'author_id' => $userId
            ];

            $newLotId = addLot($dbConnection, $lotData);

            if ($newLotId) {
                header('Location: lot.php?id=' . $newLotId);
                exit();
            } else {
                $errors['form'] = 'Ошибка при сохранении лота в базу данных';
            }
        } else {
            $errors['lot-img'] = 'Ошибка при загрузке файла';
        }
    }
}

$categories = getCategories($dbConnection);

if (!$categories) {
    exit('Не удалось получить категории лотов');
}

$formHasErrors = !empty($errors);

$content = includeTemplate('add-lot.php',
    [
        'lot' => $lot,
        'categories' => $categories,
        'errors' => $errors,
        'formHasErrors' => $formHasErrors
    ]
);

$layout = includeTemplate('layout.php',
    [
        'title' => 'Добавление лота',
        'userName' => $userName,
        'isAuth' => $isAuth,
        'content' => $content,
        'categories' => $categories,
    ]
);

print($layout);