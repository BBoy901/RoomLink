<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'My Rooms';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container-fluid py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">My Rooms</h2>
    <?= Html::a('<i class="bi bi-plus-circle"></i> Add Room', ['create'], ['class' => 'btn btn-success']) ?>
  </div>
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php foreach ($rooms as $room): ?>
      <div class="col">
        <div class="card h-100 shadow-sm">
          <?php if (!empty($room->roomImages)): ?>
            <?php
            $imgPath = $room->roomImages[0]->file_path;
            if (strpos($imgPath, 'http') !== 0 && strpos($imgPath, '/uploads/') === 0) {
                $imgPath = \Yii::getAlias('@web') . $imgPath;
            }
            ?>
            <img src="<?= Html::encode($imgPath) ?>" class="card-img-top" alt="Room image">
          <?php else: ?>
            <img src="<?= \Yii::getAlias('@web') ?>/assets/no-image.png" class="card-img-top" alt="No image">
          <?php endif; ?>
          <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-1">
              <?= Html::encode($room->title) ?>
              <?php if (!empty($room->type)): ?>
                <span class="badge bg-info ms-2"> <?= Html::encode($room->type) ?> </span>
              <?php endif; ?>
            </h5>
            <div class="mb-2">
              <span class="badge bg-success"><i class="bi bi-cash-coin"></i> <?= number_format($room->rent) ?> TZS</span>
              <span class="badge bg-secondary"><i class="bi bi-geo-alt"></i> 
                <?= Html::encode($room->getLocationDisplay()) ?>
              </span>
              <?php if ($room->status === 'active'): ?>
                <span class="badge bg-primary">Active</span>
              <?php else: ?>
                <span class="badge bg-danger"><?= Html::encode(ucfirst($room->status)) ?></span>
              <?php endif; ?>
            </div>
            <div class="mb-2 small text-muted">
              <i class="bi bi-calendar-plus"></i> Created: <?= $room->created_at ? date('Y-m-d', $room->created_at) : '-' ?><br>
              <i class="bi bi-calendar-check"></i> Updated: <?= $room->updated_at ? date('Y-m-d', $room->updated_at) : '-' ?>
            </div>
            <p class="card-text small text-muted flex-grow-1"><?= Html::encode(mb_strimwidth($room->description, 0, 80, '...')) ?></p>
            <div class="d-flex gap-2 mt-auto">
              <?= Html::a('<i class="bi bi-eye"></i> View', ['view', 'id' => $room->id], ['class' => 'btn btn-outline-primary btn-sm']) ?>
              <?= Html::a('<i class="bi bi-pencil"></i> Edit', ['update', 'id' => $room->id], ['class' => 'btn btn-outline-success btn-sm']) ?>
              <?= Html::a('<i class="bi bi-trash"></i> Delete', ['delete', 'id' => $room->id], [
                'class' => 'btn btn-outline-danger btn-sm',
                'data' => [
                  'confirm' => 'Are you sure you want to delete this room?',
                  'method' => 'post',
                ],
              ]) ?>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div> 