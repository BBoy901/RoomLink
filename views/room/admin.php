<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Manage Rooms';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container-fluid py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Manage Rooms</h2>
    <div class="d-flex gap-2">
      <?= Html::a('<i class="bi bi-plus-circle"></i> Add Room', ['create'], ['class' => 'btn btn-success']) ?>
      <?= Html::a('<i class="bi bi-bug"></i> Debug', ['debug'], ['class' => 'btn btn-warning btn-sm']) ?>
      <?= Html::a('<i class="bi bi-geo-alt"></i> Debug Location', ['debug-location'], ['class' => 'btn btn-info btn-sm']) ?>
      <?= Html::a('<i class="bi bi-wrench"></i> Fix Locations', ['fix-location-display'], ['class' => 'btn btn-secondary btn-sm']) ?>
    </div>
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
                <span class="badge bg-primary">Available</span>
              <?php else: ?>
                <span class="badge bg-danger"><?= Html::encode(ucfirst($room->status)) ?></span>
              <?php endif; ?>
            </div>
            <div class="mb-2">
              <form method="post" action="<?= Url::to(['room/update-status', 'id' => $room->id]) ?>" class="d-inline">
                <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
                <select name="status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                  <option value="active" <?= $room->status === 'active' ? 'selected' : '' ?>>Active</option>
                  <option value="inactive" <?= $room->status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
              </form>
              <span class="badge bg-info text-dark"><i class="bi bi-person-badge"></i> <?= Html::encode($room->agent ? $room->agent->username : 'N/A') ?></span>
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