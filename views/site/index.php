<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Room;
use app\models\Location;
use yii\widgets\ListView;
use yii\data\ActiveDataProvider;

/** @var yii\web\View $this */
/** @var app\models\RoomSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'RoomLink | Find Your Perfect Student Room';
$isSearch = !empty(Yii::$app->request->queryParams);

// Example featured rooms (replace with real query in production)
$featuredRooms = Room::find()->with(['location', 'roomImages'])->limit(4)->all();
$allRooms = Room::find()->with(['location', 'roomImages'])->limit(12)->all();
$locations = Location::find()->select(['city', 'id'])->indexBy('id')->column();
?>

<!-- Hero Section -->
<section class="position-relative hero-warm-bg text-dark py-5 mb-5" style="min-height: 420px;">
  <style>
    .hero-warm-bg {
      background: url('<?= Yii::getAlias('@web/images/hero-bg.jpeg') ?>');
      background-size: cover;
      background-position: center;
      color: #6b4c1b;
    }
    .hero-warm-bg::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0,0,0,0.3); /* Dark overlay for text readability */
      z-index: 1;
    }
    .hero-warm-bg .container {
      position: relative;
      z-index: 2;
    }
    .hero-warm-bg .form-control, .hero-warm-bg .form-select {
        border: 1px solid rgba(166, 124, 82, 0.2);
    }
    .hero-warm-bg .form-control:focus, .hero-warm-bg .form-select:focus {
        border-color: #a67c52;
        box-shadow: 0 0 0 0.25rem rgba(166, 124, 82, 0.2);
    }
    .search-panel {
      background: rgba(255, 255, 255, 0.85);
      padding: 2rem;
      border-radius: 0.75rem;
      backdrop-filter: blur(8px);
      box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.1);
    }
    .btn-search-main {
      background: #a67c52;
      color: #fff !important;
      border: none;
      font-weight: 600;
      transition: background 0.2s, box-shadow 0.2s;
    }
    .btn-search-main:hover, .btn-search-main:focus {
      background: #8d653b;
      box-shadow: 0 4px 16px 0 rgba(166, 124, 82, 0.18);
    }
  </style>
  <div class="container position-relative z-2 text-center">
    <h1 class="display-4 fw-bold mb-3 text-white">Unlock Student Living with RoomLink</h1>
    <p class="lead mb-4 text-white">Browse secure, affordable rooms near your university — anytime, anywhere.</p>

    <div class="search-panel mx-auto" style="max-width: 800px;">
        <?php $form = \yii\widgets\ActiveForm::begin([
            'action' => ['site/index'],
            'method' => 'get',
            'fieldConfig' => ['template' => "{input}\n{hint}\n{error}", 'options' => ['class' => '']],
        ]); ?>
        <div class="row g-3 align-items-center">
            <div class="col-md">
                <?= $form->field($searchModel, 'search_location')->textInput(['placeholder' => 'Location or Area']) ?>
            </div>
            <div class="col-md">
                <?= $form->field($searchModel, 'type')->dropDownList([
                    'Bedsitter' => 'Bedsitter', 'Studio' => 'Studio', '1-Bedroom' => '1-Bedroom', 
                    '2-Bedroom' => '2-Bedroom', 'Shared Room' => 'Shared Room', 'Single Room' => 'Single Room',
                    'Apartment' => 'Apartment', 'Hostel' => 'Hostel', 'Dormitory' => 'Dormitory'
                ], ['prompt' => 'All Room Types']) ?>
            </div>
            <div class="col-md">
                <?= $form->field($searchModel, 'min_price')->textInput(['type' => 'number', 'placeholder' => 'Min Price']) ?>
            </div>
            <div class="col-md">
                <?= $form->field($searchModel, 'max_price')->textInput(['type' => 'number', 'placeholder' => 'Max Price']) ?>
            </div>
            <div class="col-md-auto">
                <button class="btn btn-search-main w-100" type="submit"><i class="fas fa-filter me-1"></i>Filter</button>
            </div>
        </div>
        <?php \yii\widgets\ActiveForm::end(); ?>
    </div>
  </div>
</section>

<?php if (!$isSearch): ?>
<!-- Featured Rooms -->
<section class="container mb-5">
  <h2 class="text-center mb-4">Featured Rooms For You</h2>
  <div class="row g-4 justify-content-center">
    <?php foreach ($featuredRooms as $room): ?>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm room-card">
          <?php if (!empty($room->roomImages)): ?>
            <?php
            $imgPath = $room->roomImages[0]->file_path;
            if (strpos($imgPath, 'http') !== 0 && strpos($imgPath, '/uploads/') === 0) {
                $imgPath = \Yii::getAlias('@web') . $imgPath;
            }
            ?>
            <img src="<?= Html::encode($imgPath) ?>" class="card-img-top img-fluid" style="aspect-ratio:3/2;object-fit:cover;" alt="Room image">
          <?php else: ?>
            <img src="<?= \Yii::getAlias('@web') ?>/assets/no-image.png" class="card-img-top img-fluid" style="aspect-ratio:3/2;object-fit:cover;" alt="No image">
          <?php endif; ?>
          <div class="card-body">
            <div class="fw-bold text-primary mb-1">TSH <?= number_format($room->rent) ?>/month</div>
            <h5 class="card-title mb-1">
              <?= Html::encode($room->title) ?>
              <?php if (!empty($room->type)): ?>
                <span class="badge bg-info ms-2"> <?= Html::encode($room->type) ?> </span>
              <?php endif; ?>
            </h5>
            <div class="mb-2 small text-muted">
              <i class="bi bi-geo-alt me-1"></i>
              <?php 
              if ($room->location && ($room->location->city || $room->location->area)) {
                  $city = $room->location->city ?? '';
                  $area = $room->location->area ?? '';
                  $locationParts = array_filter([$city, $area]);
                  echo Html::encode(implode(', ', $locationParts));
              } elseif ($room->location_id) {
                  // Try to get location info if relationship failed
                  $location = Location::findOne($room->location_id);
                  if ($location) {
                      $city = $location->city ?? '';
                      $area = $location->area ?? '';
                      $locationParts = array_filter([$city, $area]);
                      echo Html::encode(implode(', ', $locationParts));
                  } else {
                      echo 'Location not found';
                  }
              } else {
                  echo 'Location not set';
              }
              ?>
            </div>
            <div class="mb-2">
              <?php if ($room->amenities): foreach (explode(',', $room->amenities) as $amenity): ?>
                <span class="badge bg-light text-dark me-1 mb-1"><i class="bi bi-check-circle me-1"></i><?= Html::encode(trim($amenity)) ?></span>
              <?php endforeach; endif; ?>
            </div>
            <a href="<?= Url::to(['room/view', 'id' => $room->id]) ?>" class="btn btn-outline-primary btn-sm w-100 mt-2">View More</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- Main Room Listing Grid -->
<section class="container mb-5">
  <?php if ($isSearch): ?>
    <h2 class="text-center mb-4">Featured Rooms Near You</h2>
  <?php else: ?>
    <h2 class="text-center mb-4">Available Rooms for You</h2>
  <?php endif; ?>

  <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => function ($model, $key, $index, $widget) {
            return $this->render('/room/_room_item', ['model' => $model]);
        },
        'summary' => '<div class="text-center text-muted mb-3">Showing {begin}-{end} of {totalCount} rooms.</div>',
        'itemOptions' => [
            'tag' => 'div',
            'class' => 'col-12 col-md-6 col-lg-4 d-flex align-items-stretch'
        ],
        'pager' => [
            'options' => ['class' => 'pagination justify-content-center'],
            'linkContainerOptions' => ['class' => 'page-item'],
            'linkOptions' => ['class' => 'page-link'],
            'disabledPageCssClass' => 'page-item disabled',
        ],
        'layout' => "<div class='row g-4 justify-content-center'>{items}</div><div class='mt-4'>{pager}</div>",
        'emptyText' => '<div class="text-center py-5"><i class="fas fa-search-minus fa-3x text-muted mb-3"></i><h4 class="text-muted">No rooms found matching your criteria.</h4><p>Try adjusting your filters for more results.</p></div>',
    ]); ?>
</section>

<!-- Agent CTA -->
<section class="py-5 bg-light text-center">
  <div class="container">
    <h3 class="fw-bold mb-2">Are You an Agent or Property Owner?</h3>
    <p class="lead mb-4">List your available rooms on RoomLink and connect with thousands of students!</p>
    <a href="<?= Url::to(['/site/register-agent']) ?>" class="btn btn-primary btn-lg fw-bold"><i class="bi bi-house-add me-1"></i>List Your Room Today</a>
    <div class="mt-3 small">Already <span class="fw-bold">100+</span> rooms listed!</div>
  </div>
</section>

<!-- Footer -->
<footer class="footer mt-auto py-4 bg-dark text-white">
  <div class="container">
    <div class="row">
      <div class="col-12 text-center">
        <p class="mb-2">© 2024 RoomLink. All rights reserved.</p>
        <div class="d-flex justify-content-center gap-3">
          <a href="<?= \yii\helpers\Url::to(['/site/about']) ?>" class="text-white text-decoration-none">About Us</a>
          <a href="<?= \yii\helpers\Url::to(['/site/contact']) ?>" class="text-white text-decoration-none">Contact</a>
          <a href="<?= \yii\helpers\Url::to(['/site/privacy']) ?>" class="text-white text-decoration-none">Privacy Policy</a>
          <a href="<?= \yii\helpers\Url::to(['/site/terms']) ?>" class="text-white text-decoration-none">Terms of Service</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<style>
.room-card:hover { box-shadow: 0 0.5rem 1.5rem rgba(13,110,253,0.12)!important; transform: translateY(-2px) scale(1.01); transition: box-shadow 0.2s, transform 0.2s; }
</style>
