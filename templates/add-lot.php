<?php
/** @var array $categories */
/** @var array $lot */
?>

<form class="form container form--add-lot <?= isset($formHasErrors) && $formHasErrors ? 'form--invalid' : '' ?>"
      action="add.php" method="post" enctype="multipart/form-data">
  <h2>Добавление лота</h2>
  <div class="form__container-two">
    <div class="form__item <?= isset($errors['lot-name']) ? 'form__item--invalid' : '' ?>">
      <label for="lot-name">Наименование <sup>*</sup></label>
      <input id="lot-name" type="text" name="lot-name" placeholder="Введите наименование лота"
             value="<?= htmlspecialchars($lot['title']) ?>">
        <?php if (isset($errors['lot-name'])): ?>
          <span class="form__error"><?= htmlspecialchars($errors['lot-name']) ?></span>
        <?php endif; ?>
    </div>
    <div class="form__item <?= isset($errors['category']) ? 'form__item--invalid' : '' ?>">
      <label for="category">Категория <sup>*</sup></label>
      <select id="category" name="category">
        <option value="0">Выберите категорию</option>
          <?php foreach ($categories as $category): ?>
            <option
              value="<?= $category['id'] ?>" <?= $category['id'] == $lot['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($category['title']) ?></option>
          <?php endforeach; ?>
      </select>
        <?php if (isset($errors['category'])): ?>
          <span class="form__error"><?= htmlspecialchars($errors['category']) ?></span>
        <?php endif; ?>
    </div>
  </div>
  <div class="form__item form__item--wide <?= isset($errors['message']) ? 'form__item--invalid' : '' ?>">
    <label for="message">Описание <sup>*</sup></label>
    <textarea id="message" name="message"
              placeholder="Напишите описание лота"><?= htmlspecialchars($lot['description']) ?></textarea>
      <?php if (isset($errors['message'])): ?>
        <span class="form__error"><?= htmlspecialchars($errors['message']) ?></span>
      <?php endif; ?>
  </div>
  <div class="form__item form__item--file <?= isset($errors['lot-img']) ? 'form__item--invalid' : '' ?>">
    <label>Изображение <sup>*</sup></label>
    <div class="form__input-file">
      <input class="visually-hidden" type="file" id="lot-img" name="lot-img" value="">
      <label for="lot-img">
        Добавить
      </label>
    </div>
      <?php if (isset($errors['lot-img'])): ?>
        <span class="form__error"><?= htmlspecialchars($errors['lot-img']) ?></span>
      <?php endif; ?>
  </div>
  <div class="form__container-three">
    <div class="form__item form__item--small <?= isset($errors['lot-rate']) ? 'form__item--invalid' : '' ?>">
      <label for="lot-rate">Начальная цена <sup>*</sup></label>
      <input id="lot-rate" type="text" name="lot-rate" placeholder="0"
             value="<?= htmlspecialchars($lot['start_price']) ?>">
        <?php if (isset($errors['lot-rate'])): ?>
          <span class="form__error"><?= htmlspecialchars($errors['lot-rate']) ?></span>
        <?php endif; ?>
    </div>
    <div class="form__item form__item--small <?= isset($errors['lot-step']) ? 'form__item--invalid' : '' ?>">
      <label for="lot-step">Шаг ставки <sup>*</sup></label>
      <input id="lot-step" type="text" name="lot-step" placeholder="0"
             value="<?= htmlspecialchars($lot['bid_step']) ?>">
        <?php if (isset($errors['lot-step'])): ?>
          <span class="form__error"><?= htmlspecialchars($errors['lot-step']) ?></span>
        <?php endif; ?>
    </div>
    <div class="form__item <?= isset($errors['lot-date']) ? 'form__item--invalid' : '' ?>">
      <label for="lot-date">Дата окончания торгов <sup>*</sup></label>
      <input class="form__input-date" id="lot-date" type="text" name="lot-date"
             placeholder="Введите дату в формате ГГГГ-ММ-ДД" value="<?= htmlspecialchars($lot['end_date']) ?>">
        <?php if (isset($errors['lot-date'])): ?>
          <span class="form__error"><?= htmlspecialchars($errors['lot-date']) ?></span>
        <?php endif; ?>
    </div>
  </div>
    <?php if (isset($errors['form'])): ?>
      <span class="form__error form__error--bottom"><?= htmlspecialchars($errors['form']) ?></span>
    <?php endif; ?>
  <button type="submit" class="button">Добавить лот</button>
</form>