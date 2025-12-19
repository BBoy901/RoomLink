<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\ActiveForm;
use app\models\Room;
use app\models\Location;

$this->title = 'Browse Rooms';
$this->params['breadcrumbs'][] = $this->title;

// Fetch locations for filter dropdown
$locations = Location::find()->select(['city', 'id'])->indexBy('id')->column();

// Get unique room types for filter - commented out until type column is added
// $roomTypes = \app\models\Room::find()->select('type')->distinct()->where(['not', ['type' => null]])->andWhere(['!=', 'type', ''])->column();

// Common room types for filter (temporary until type column is added)
$roomTypes = ['Single Room', 'Double Room', 'Studio', 'Apartment', 'Shared Room', 'Bachelor Pad'];

// Common amenities for filter
$commonAmenities = ['WiFi', 'AC', 'Kitchen', 'Bathroom', 'Parking', 'Security', 'Water', 'Electricity'];
?>
<div class="container-fluid">
  <div class="row g-4">
    <!-- Enhanced Filter Sidebar -->
    <div class="col-12 col-md-3">
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <h5 class="card-title mb-3"><i class="bi bi-funnel"></i> Search & Filter</h5>
          <?php echo Html::beginForm(['room/index'], 'get', ['class' => 'search-form']); ?>
            <!-- Keyword Search -->
            <div class="mb-3">
              <label class="form-label">Search</label>
              <?= Html::input('text', 'RoomSearch[keyword]', $searchModel->keyword, ['class' => 'form-control', 'placeholder' => 'Search by title, description, location...']) ?>
            </div>
            
            <!-- Location Filter -->
            <div class="mb-3">
              <label class="form-label">Location</label>
              <?= Html::dropDownList('RoomSearch[location_id]', $searchModel->location_id, $locations, ['class' => 'form-select', 'prompt' => 'Any location']) ?>
            </div>
            
            <!-- Room Type Filter -->
            <div class="mb-3">
              <label class="form-label">Room Type</label>
              <?= Html::dropDownList('RoomSearch[type]', $searchModel->type, array_combine($roomTypes, $roomTypes), ['class' => 'form-select', 'prompt' => 'Any type']) ?>
            </div>
            
            <!-- Price Range -->
            <div class="mb-3">
              <label class="form-label">Price Range (TZS)</label>
              <div class="row">
                <div class="col-6">
                  <?= Html::input('number', 'RoomSearch[min_price]', $searchModel->min_price, ['class' => 'form-control', 'placeholder' => 'Min']) ?>
                </div>
                <div class="col-6">
                  <?= Html::input('number', 'RoomSearch[max_price]', $searchModel->max_price, ['class' => 'form-control', 'placeholder' => 'Max']) ?>
                </div>
              </div>
            </div>
            
            <!-- Amenities Filter -->
            <div class="mb-3">
              <label class="form-label">Amenities</label>
              <div class="amenities-checkboxes">
                <?php foreach ($commonAmenities as $amenity): ?>
                  <div class="form-check">
                    <?= Html::checkbox('RoomSearch[amenities_filter][]', in_array($amenity, (array)$searchModel->amenities_filter), [
                      'value' => $amenity,
                      'class' => 'form-check-input',
                      'id' => 'amenity_' . $amenity
                    ]) ?>
                    <label class="form-check-label small" for="amenity_<?= $amenity ?>">
                      <?= Html::encode($amenity) ?>
                    </label>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="d-grid gap-2">
              <?= Html::submitButton('<i class="bi bi-search"></i> Search', ['class' => 'btn btn-primary']) ?>
              <a href="<?= Url::to(['room/index']) ?>" class="btn btn-outline-secondary btn-sm">Clear Filters</a>
            </div>
          <?php echo Html::endForm(); ?>
        </div>
      </div>
    </div>
    <!-- Room Cards Grid -->
    <div class="col-12 col-md-9">
      <?php if ($dataProvider->getCount() > 0): ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
          <?php foreach ($dataProvider->getModels() as $room): ?>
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
                  <h5 class="card-title mb-1"><?= Html::encode($room->title) ?></h5>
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
                    <?php if (!empty($room->type)): ?>
                      <span class="badge bg-info mb-1"><?= Html::encode($room->type) ?></span>
                    <?php endif; ?>
                  </div>
                  <p class="card-text small text-muted flex-grow-1"><?= Html::encode(mb_strimwidth($room->description, 0, 80, '...')) ?></p>
                  <a href="<?= Url::to(['room/view', 'id' => $room->id]) ?>" class="btn btn-outline-primary mt-auto">View More</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <!-- Pagination -->
        <div class="mt-4">
          <?= \yii\widgets\LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
        </div>
      <?php else: ?>
        <div class="text-center py-5">
          <i class="bi bi-house-x display-1 text-muted"></i>
          <h3 class="mt-3 text-muted">No rooms found</h3>
          <p class="text-muted">Try adjusting your search filters or check back later for new listings.</p>
          <a href="<?= Url::to(['room/index']) ?>" class="btn btn-primary">Clear All Filters</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div> 