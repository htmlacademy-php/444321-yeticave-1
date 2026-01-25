<?php
/** @var array $lot */
/** @var int $currentPrice */

$hours = getDateRange($lot['end_date'])[0];
$minutes = getDateRange($lot['end_date'])[1];
$isFinishing = $hours < 1;
$currentPrice = $lot['start_price'];
?>

<section class="lot-item container">
  <h2><?= htmlspecialchars($lot['title']) ?></h2>
  <div class="lot-item__content">
    <div class="lot-item__left">
      <div class="lot-item__image">
        <img src="<?= $lot['img_url'] ?>" width="730" height="548" alt="<?= htmlspecialchars($lot['title']) ?>">
      </div>
      <p class="lot-item__category">Категория: <span><?= htmlspecialchars($lot['category']) ?></span></p>
      <p class="lot-item__description"><?= htmlspecialchars($lot['description']) ?></p>
    </div>
    <div class="lot-item__right">
      <div class="lot-item__state">
        <div class="lot-item__timer timer <?= $isFinishing ? 'timer--finishing' : '' ?>">
          <?= $hours . ':' . $minutes ?>
        </div>
        <div class="lot-item__cost-state">
          <div class="lot-item__rate">
            <span class="lot-item__amount">Текущая цена</span>
            <span class="lot-item__cost"><?= getFormatPrice($currentPrice) ?></span>
          </div>
          <div class="lot-item__min-cost">
            Мин. ставка <span><?= getFormatPrice($currentPrice + $lot['bid_step']) ?> р</span>
          </div>
        </div>
        <form class="lot-item__form" action="https://echo.htmlacademy.ru" method="post" autocomplete="off">
          <p class="lot-item__form-item form__item">
            <label for="cost">Ваша ставка</label>
            <input id="cost" type="text" name="cost" placeholder="<?= $currentPrice + $lot['bid_step'] ?>">
          </p>
          <button type="submit" class="button">Сделать ставку</button>
        </form>
      </div>
    </div>
  </div>
</section>