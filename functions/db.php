<?php
/**
 * Создает подготовленное выражение на основе готового SQL запроса и переданных данных
 *
 * @param $link mysqli Ресурс соединения
 * @param $sql string SQL запрос с плейсхолдерами вместо значений
 * @param array $data Данные для вставки на место плейсхолдеров
 *
 * @return mysqli_stmt Подготовленное выражение
 */
function dbGetPrepareStmt(mysqli $link, string $sql, array $data = []): mysqli_stmt
{
    $stmt = mysqli_prepare($link, $sql);

    if ($stmt === false) {
        $errorMsg = 'Не удалось инициализировать подготовленное выражение: ' . mysqli_error($link);
        die($errorMsg);
    }

    if ($data) {
        $types = '';
        $stmt_data = [];

        foreach ($data as $value) {
            $type = 's';

            if (is_int($value)) {
                $type = 'i';
            }
            else if (is_string($value)) {
                $type = 's';
            }
            else if (is_double($value)) {
                $type = 'd';
            }

            if ($type) {
                $types .= $type;
                $stmt_data[] = $value;
            }
        }

        $values = array_merge([$stmt, $types], $stmt_data);

        $func = 'mysqli_stmt_bind_param';
        $func(...$values);

        if (mysqli_errno($link) > 0) {
            $errorMsg = 'Не удалось связать подготовленное выражение с параметрами: ' . mysqli_error($link);
            die($errorMsg);
        }
    }

    return $stmt;
}

/**
 * Возвращает ресурс соединения с бд или false
 * @param array $config
 * @return mysqli|false
 */
function dbConnect(array $config): mysqli|false
{
    $link = mysqli_connect($config['hostname'], $config['user'], $config['password'], $config['database']);

    if (!$link) {
        return false;
    }

    mysqli_set_charset($link, "utf8mb4");

    return $link;
}

/**
 * Получает список всех категорий лотов
 * @param mysqli $connect
 * @return array|false
 */
function getCategories(mysqli $connect): array|false
{
    $sql = 'SELECT * FROM categories';
    $query = mysqli_query($connect, $sql);

    if (!$query) {
        return false;
    }

    return mysqli_fetch_all($query, MYSQLI_ASSOC);
}

/**
 * Получает самые новые, открытые лоты
 * @param mysqli $connect
 * @return array|false
 */
function getLots(mysqli $connect): array|false
{
    $sql = 'SELECT l.id, l.title, l.start_price, l.img_url, l.created_at, l.end_date, c.title as category FROM lots l LEFT JOIN categories c ON l.category_id = c.id WHERE l.end_date > NOW() AND l.winner_id IS NULL ORDER BY l.created_at DESC';
    $query = mysqli_query($connect, $sql);

    if (!$query) {
        return false;
    }

    return mysqli_fetch_all($query, MYSQLI_ASSOC);
}

/**
 * Получает информацию о конкретном лоте по его ID
 * @param mysqli $connect
 * @param int $lotId
 * @return array|false|null
 */
function getLotById(mysqli $connect, int $lotId): array|false|null
{
    $sql = 'SELECT l.*, c.title as category FROM lots l LEFT JOIN categories c ON l.category_id = c.id WHERE l.id = ?';
    $stmt = dbGetPrepareStmt($connect, $sql, [$lotId]);
    $result = mysqli_stmt_execute($stmt);

    if (!$result) {
        return false;
    }

    $res = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($res);
}

/**
 * Добавляет новый лот в базу данных
 * @param mysqli $connect
 * @param array $lotData
 * @return int|false ID созданного лота или false в случае ошибки
 */
function addLot(mysqli $connect, array $lotData): int|false
{
    $sql = 'INSERT INTO lots (title, description, img_url, start_price, end_date, bid_step, category_id, author_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
    $stmt = dbGetPrepareStmt($connect, $sql, [
        $lotData['title'],
        $lotData['description'],
        $lotData['img_url'],
        $lotData['start_price'],
        $lotData['end_date'],
        $lotData['bid_step'],
        $lotData['category_id'],
        $lotData['author_id']
    ]);

    $result = mysqli_stmt_execute($stmt);

    if (!$result) {
        return false;
    }

    return mysqli_insert_id($connect);
}