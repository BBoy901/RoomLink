<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Rooms', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show mt-4 container" role="alert">
        <?= Yii::$app->session->getFlash('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<div class="room-view container py-4">
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h1 class="fw-bold mb-3 d-flex align-items-center">
                        <?= Html::encode($this->title) ?>
                        <?php if (!empty($model->type)): ?>
                            <span class="badge bg-info ms-3 fs-6"> <?= Html::encode($model->type) ?> </span>
                        <?php endif; ?>
                    </h1>
                    
                    <!-- Bootstrap 5 Carousel for Room Images -->
                    <?php if (!empty($model->roomImages)): ?>
                        <div id="roomImageCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
                            <!-- Carousel Indicators -->
                            <div class="carousel-indicators">
                                <?php foreach ($model->roomImages as $index => $image): ?>
                                    <button type="button" 
                                            data-bs-target="#roomImageCarousel" 
                                            data-bs-slide-to="<?= $index ?>" 
                                            class="<?= $index === 0 ? 'active' : '' ?>"
                                            aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                                            aria-label="Slide <?= $index + 1 ?>">
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            
                            <!-- Carousel Items -->
                            <div class="carousel-inner rounded">
                                <?php foreach ($model->roomImages as $index => $image): ?>
                                    <?php
                                    $imgPath = $image->file_path;
                                    if (strpos($imgPath, 'http') !== 0 && strpos($imgPath, '/uploads/') === 0) {
                                        $imgPath = \Yii::getAlias('@web') . $imgPath;
                                    }
                                    ?>
                                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                        <img src="<?= Html::encode($imgPath) ?>" 
                                             class="d-block w-100" 
                                             alt="Room image <?= $index + 1 ?>"
                                             style="height: 400px; object-fit: cover;">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <!-- Carousel Controls -->
                            <?php if (count($model->roomImages) > 1): ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#roomImageCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#roomImageCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Image Counter -->
                        <div class="text-center mb-3">
                            <small class="text-muted">
                                <i class="fas fa-images me-1"></i>
                                <?= count($model->roomImages) ?> image<?= count($model->roomImages) !== 1 ? 's' : '' ?>
                            </small>
                        </div>
                    <?php else: ?>
                        <!-- No Images Placeholder -->
                        <div class="text-center mb-3">
                            <div class="bg-light rounded" style="height: 400px; display: flex; align-items: center; justify-content: center;">
                                <div>
                                    <i class="fas fa-image fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No images available</p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <p class="text-muted small mb-0">Listed by: <span class="fw-semibold"> <?= Html::encode($model->agent ? $model->agent->username : $model->agent_id) ?> </span></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="mb-3 d-flex flex-wrap gap-2">
                        <?php if (!Yii::$app->user->isGuest): ?>
                            <?php if (Yii::$app->user->identity->role === 'admin' || (Yii::$app->user->identity->role === 'agent' && Yii::$app->user->id == $model->agent_id)): ?>
                                <?= Html::a('<i class="bi bi-pencil"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
                                <?= Html::a('<i class="bi bi-trash"></i> Delete', ['delete', 'id' => $model->id], [
                                    'class' => 'btn btn-danger',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this item?',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                            <?php endif; ?>
                            <?php if (Yii::$app->user->identity->role === 'student' && Yii::$app->user->id != $model->agent_id): ?>
                                <?= Html::a('<i class="bi bi-cart-plus"></i> Order this Room', ['order/order', 'roomId' => $model->id], [
                                    'class' => 'btn btn-primary',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to order this room?',
                                    ],
                                ]) ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <table class="table table-bordered table-striped table-hover align-middle mt-3">
                        <tr><th><i class="bi bi-hash"></i> ID</th><td><?= $model->id ?></td></tr>
                        <tr><th><i class="bi bi-type"></i> Title</th><td><?= Html::encode($model->title) ?></td></tr>
                        <tr><th><i class="bi bi-card-text"></i> Description</th><td><?= nl2br(Html::encode($model->description)) ?></td></tr>
                        <tr><th><i class="bi bi-cash-coin"></i> Rent</th><td><span class="fw-semibold text-success"><?= number_format($model->rent) ?> TZS</span></td></tr>
                        <tr><th><i class="bi bi-geo-alt"></i> Location</th><td>
                            <?= Html::encode($model->getLocationDisplay()) ?>
                        </td></tr>
                        <tr><th><i class="bi bi-person-badge"></i> Agent</th><td><?= Html::encode($model->agent ? $model->agent->username : $model->agent_id) ?></td></tr>
                        <tr><th><i class="bi bi-stars"></i> Amenities</th><td>
                            <?php
                            if (!empty($model->amenities)) {
                                $amenities = array_map('trim', explode(',', $model->amenities));
                                echo '<ul class="mb-0 ps-3">';
                                foreach ($amenities as $amenity) {
                                    if ($amenity !== '') {
                                        echo '<li><i class="bi bi-check-circle text-success me-1"></i>' . Html::encode($amenity) . '</li>';
                                    }
                                }
                                echo '</ul>';
                            } else {
                                echo '-';
                            }
                            ?>
                        </td></tr>
                        <tr><th><i class="bi bi-info-circle"></i> Status</th><td>
                            <?php $status = ucfirst($model->status); ?>
                            <span class="badge <?= $model->status === 'active' ? 'bg-success' : 'bg-secondary' ?>"> <?= Html::encode($status) ?> </span>
                        </td></tr>
                        <tr><th><i class="bi bi-calendar-plus"></i> Created At</th><td><?= $model->created_at ? date('Y-m-d H:i', $model->created_at) : '-' ?></td></tr>
                        <tr><th><i class="bi bi-calendar-check"></i> Updated At</th><td><?= $model->updated_at ? date('Y-m-d H:i', $model->updated_at) : '-' ?></td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div> 