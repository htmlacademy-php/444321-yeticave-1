<?php
/**
 * Проверяет переданную дату на соответствие формату 'ГГГГ-ММ-ДД'
 *
 * Примеры использования:
 * is_date_valid('2019-01-01'); // true
 * is_date_valid('2016-02-29'); // true
 * is_date_valid('2019-04-31'); // false
 * is_date_valid('10.10.2010'); // false
 * is_date_valid('10/10/2010'); // false
 *
 * @param string $date Дата в виде строки
 *
 * @return bool true при совпадении с форматом 'ГГГГ-ММ-ДД', иначе false
 */
function isDateValid(string $date) : bool {
    $format_to_check = 'Y-m-d';
    $dateTimeObj = date_create_from_format($format_to_check, $date);

    return $dateTimeObj !== false && array_sum(date_get_last_errors()) === 0;
}

/**
 * Возвращает корректную форму множественного числа
 * Ограничения: только для целых чисел
 *
 * Пример использования:
 * $remaining_minutes = 5;
 * echo "Я поставил таймер на {$remaining_minutes} " .
 *     get_noun_plural_form(
 *         $remaining_minutes,
 *         'минута',
 *         'минуты',
 *         'минут'
 *     );
 * Результат: "Я поставил таймер на 5 минут"
 *
 * @param int $number Число, по которому вычисляем форму множественного числа
 * @param string $one Форма единственного числа: яблоко, час, минута
 * @param string $two Форма множественного числа для 2, 3, 4: яблока, часа, минуты
 * @param string $many Форма множественного числа для остальных чисел
 *
 * @return string Рассчитанная форма множественнго числа
 */
function getNounPluralForm (int $number, string $one, string $two, string $many): string
{
    $number = (int) $number;
    $mod10 = $number % 10;
    $mod100 = $number % 100;

    switch (true) {
        case ($mod100 >= 11 && $mod100 <= 20):
            return $many;

        case ($mod10 > 5):
            return $many;

        case ($mod10 === 1):
            return $one;

        case ($mod10 >= 2 && $mod10 <= 4):
            return $two;

        default:
            return $many;
    }
}

/**
 * Подключает шаблон, передает туда данные и возвращает итоговый HTML контент
 * @param string $name Путь к файлу шаблона относительно папки templates
 * @param array $data Ассоциативный массив с данными для шаблона
 * @return string Итоговый HTML
 */
function includeTemplate(string $name, array $data = []): string
{
    $name = 'templates/' . $name;
    $result = 'Ошибка загрузки шаблона';

    if (!is_readable($name)) {
        return $result;
    }

    ob_start();
    extract($data);
    require $name;

    $result = ob_get_clean();

    return $result;
}

/**
 * Получает форматированную цену: добавляет разделитель тысяч и "₽" в конце строки
 * @param int $price
 * @return string
 */
function getFormatPrice(int $price): string {
    if ($price >= 1000) {
        $price = number_format($price, 0, '.', ' ');
    }

    return $price . '<b class="rub">р</b>';
}

/**
 *
 * на вход функция принимает дату в формате ГГГГ-ММ-ДД
 * функция возвращает массив, где первый элемент — целое количество часов до даты, а второй — остаток в минутах
 *
 * Пример:
 * Дано: текущая дата/время: 2019-10-10 14:31; дата истечения лота: 2019-10-11.
 * Результат: get_dt_range("2019-10-11"); // [09, 29]
 * @param string $fromDate
 * @param string $toDate
 * @return array
 */
function getDateRange(string $toDate, string $fromDate = 'now'): array
{
    $startDate = strtotime($fromDate);
    $finishDate = strtotime($toDate);
    $diff = $finishDate - $startDate;

    $secondsInMinute = 60;
    $minutesInHour = $secondsInMinute * 60;

    $result = ['00', '00'];

    if ($diff <= 0) {
        return $result;
    } else {
        $hours = floor($diff / $minutesInHour);

        if ($hours < 1) {
            $hours = 0;
            $minutes = floor($diff / $secondsInMinute);
        } else {
            $minutes = floor($diff % $minutesInHour / $secondsInMinute);
        }

        // Форматирование времени
        $hours = str_pad($hours, 2, "0", STR_PAD_LEFT);
        $minutes = str_pad($minutes, 2, "0", STR_PAD_LEFT);

        return [$hours, $minutes];
    }
}

/**
 * @param array $data
 * @param array $file
 * @return bool|array
 */
function validateFormAddLot(array $data, array $file): bool|array
{
    $errors = [];
    $required = [
        'lot-name',
        'category',
        'message',
        'lot-rate',
        'lot-step',
        'lot-date',
    ];

    $lotImg = $file['lot-img'] ?? '';
    $lotRate = $data['lot-rate'] ? trim($data['lot-rate']) : '';
    $lotStep = $data['lot-step'] ? trim($data['lot-step']) : '';
    $lotDate = $data['lot-date'] ? trim($data['lot-date']) : '';

    // Проверка на заполнение полей
    foreach ($required as $item) {
        $trimValue = trim($data[$item]);

        if (empty($trimValue)) {
            $errors[$item] = 'Поле лобязательно для заполнения';
        }
    }

    // Проверка файла
    if (!empty($lotImg)) {
        if ($lotImg['type'] !== 'image/png' && $lotImg['type'] !== 'image/jpeg') {
            $errors['lot-img'] = 'Допустимые форматы файлов: jpg, jpeg, png';
        } else if ($lotImg['size'] > 2 * 1024 * 1024) {
            $errors['lot-img'] = 'Допустимый размер файла 2Мб.';
        }
    } else {
        $errors['lot-img'] = 'Загрузите файл';
    }

    if (!is_numeric($lotRate) || $lotRate < 0 || !ctype_digit($lotRate)) {
        $errors['lot-rate'] = 'Начальная цена должна быть целым числом больше 0';
    }

    if (!is_numeric($lotStep) || $lotStep < 0 || !ctype_digit($lotStep)) {
        $errors['lot-step'] = 'Шаг ставки должен быть целым числом больше 0';
    }

    if (!isDateValid($lotDate)) {
        $errors['lot-date'] = 'Дата завершения должна быть датой в формате «ГГГГ-ММ-ДД»';
    } else {
        $dtRange = getDateRange($lotDate . '23:59:59');

        if ($dtRange[0] < 24) {
            $errors['lot-date'] = 'Дата завершения должна больше текущей даты';
        }
    }

    return $errors;
}

/**
 * @param array $file
 * @return bool|string
 */
function uploadFile(array $file): bool|string
{
    $current_path = $file['tmp_name'];
    $filename = $file['name'];
    $new_path = __DIR__ . '/../uploads/' . $filename;

    if (move_uploaded_file($current_path, $new_path)) {
        return '/uploads/' . $filename;
    } else {
        return false;
    }
}
