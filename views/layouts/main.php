<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;
AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= Yii::getAlias('@web') ?>/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= Yii::getAlias('@web') ?>/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= Yii::getAlias('@web') ?>/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= Yii::getAlias('@web') ?>/apple-touch-icon.png">
    <link rel="manifest" href="<?= Yii::getAlias('@web') ?>/site.webmanifest">
    <meta name="theme-color" content="#0d6efd">
    
    <!-- Font Awesome CDN -->
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column vh-100 bg-light">
<?php $this->beginBody() ?>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm flex-shrink-0 fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="<?= Url::to(['/site/index']) ?>">
      <i class="fas fa-house-chimney-heart me-2"></i> RoomLink
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <!-- Public Navigation -->
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/site/index']) ?>">
            <i class="fas fa-home me-1"></i> Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/room/index']) ?>">
            <i class="fas fa-building me-1"></i> Browse Rooms
          </a>
        </li>
        
        <!-- Role-based Navigation -->
        <?php if (!Yii::$app->user->isGuest): ?>
          <?php if (Yii::$app->user->identity->role === 'admin'): ?>
            <!-- Admin Navigation -->
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/dashboard/index']) ?>">
                <i class="fas fa-chart-line me-1"></i> Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/user/index']) ?>">
                <i class="fas fa-users me-1"></i> Manage Users
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/room/admin']) ?>">
                <i class="fas fa-building me-1"></i> Manage Rooms
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/order/index']) ?>">
                <i class="fas fa-shopping-cart me-1"></i> Manage Orders
              </a>
            </li>
          <?php elseif (Yii::$app->user->identity->role === 'agent'): ?>
            <!-- Agent Navigation -->
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/dashboard/index']) ?>">
                <i class="fas fa-chart-line me-1"></i> Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/room/agent']) ?>">
                <i class="fas fa-house-user me-1"></i> My Rooms
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/order/agent']) ?>">
                <i class="fas fa-shopping-cart me-1"></i> My Orders
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/message/index']) ?>">
                <i class="fas fa-comments me-1"></i> Messages
              </a>
            </li>
          <?php elseif (Yii::$app->user->identity->role === 'student'): ?>
            <!-- Student Navigation -->
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/dashboard/index']) ?>">
                <i class="fas fa-chart-line me-1"></i> Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/order/index']) ?>">
                <i class="fas fa-history me-1"></i> Order History
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/message/index']) ?>">
                <i class="fas fa-comments me-1"></i> Messages
              </a>
            </li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      
      <!-- User Menu -->
      <ul class="navbar-nav mb-2 mb-lg-0">
        <?php if (Yii::$app->user->isGuest): ?>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/site/register']) ?>">
              <i class="fas fa-user-plus me-1"></i> Register
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="<?= Url::to(['/site/login']) ?>">
              <i class="fas fa-sign-in-alt me-1"></i> Login
            </a>
          </li>
        <?php else: ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-user-circle me-1"></i> 
              <?= Html::encode(Yii::$app->user->identity->email ?? Yii::$app->user->identity->username) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow rounded-3" aria-labelledby="userDropdown">
              <li>
                <span class="dropdown-item-text text-muted small">
                  <i class="fas fa-user-tag me-2"></i>
                  <?= ucfirst(Yii::$app->user->identity->role) ?>
                </span>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <?= Html::a('<i class="fas fa-user me-2"></i>Profile', ['/user/view', 'id' => Yii::$app->user->id], [
                  'class' => 'dropdown-item d-flex align-items-center'
                ]) ?>
              </li>
              <li>
                <?= Html::a('<i class="fas fa-sign-out-alt me-2"></i>Logout', ['/site/logout'], [
                  'data-method' => 'post',
                  'class' => 'dropdown-item d-flex align-items-center'
                ]) ?>
              </li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="flex-grow-1">
    <div class="container py-4">
        <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
        <?= $content ?>
    </div>
</main>
<footer class="footer mt-auto py-4 bg-dark text-white-50 small">
    <div class="container d-sm-flex justify-content-between align-items-center text-center">
        <span>&copy; RoomLink <?= date('Y') ?>. All rights reserved.</span>
        <ul class="list-inline mb-0 mt-2 mt-sm-0">
            <li class="list-inline-item"><a href="<?= Url::to(['/site/about']) ?>" class="link-light">About</a></li>
            <li class="list-inline-item"><a href="<?= Url::to(['/site/contact']) ?>" class="link-light">Contact</a></li>
            <li class="list-inline-item"><a href="<?= Url::to(['/site/terms']) ?>" class="link-light">Terms</a></li>
            <li class="list-inline-item"><a href="<?= Url::to(['/site/privacy']) ?>" class="link-light">Privacy</a></li>
        </ul>
    </div>
</footer>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
