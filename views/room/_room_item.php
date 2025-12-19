<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Location;

/** @var yii\web\View $this */
/** @var app\models\Room $model */
?>
<div class="card h-100 shadow-sm room-card">
  <?php if (!empty($model->roomImages)): ?>
    <img src="<?= Html::encode($model->roomImages[0]->getImageUrl()) ?>" class="card-img-top img-fluid" style="aspect-ratio:3/2;object-fit:cover;" alt="Room image">
  <?php else: ?>
    <img src="<?= Yii::getAlias('@web/assets/no-image.png') ?>" class="card-img-top img-fluid" style="aspect-ratio:3/2;object-fit:cover;" alt="No image">
  <?php endif; ?>
  <div class="card-body">
    <div class="fw-bold text-primary mb-1">TSH <?= number_format($model->rent) ?>/month</div>
    <h5 class="card-title mb-1">
      <?= Html::encode($model->title) ?>
      <?php if (!empty($model->type)): ?>
        <span class="badge bg-info ms-2"> <?= Html::encode($model->type) ?> </span>
      <?php endif; ?>
    </h5>
    <div class="mb-2 small text-muted">
      <i class="fas fa-map-marker-alt me-1"></i>
      <?= Html::encode($model->getLocationDisplay()) ?>
    </div>
    <div class="mb-2">
      <?php if ($model->amenities): foreach (explode(',', $model->amenities) as $amenity): ?>
        <span class="badge bg-light text-dark me-1 mb-1"><i class="fas fa-check-circle me-1"></i><?= Html::encode(trim($amenity)) ?></span>
      <?php endforeach; endif; ?>
    </div>
    <a href="<?= Url::to(['room/view', 'id' => $model->id]) ?>" class="btn btn-outline-primary btn-sm w-100 mt-2">View More</a>
  </div>
</div> 