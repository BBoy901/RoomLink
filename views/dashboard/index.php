<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="container py-4">
  <!-- Header Section -->
  <div class="mb-4 text-center">
    <h2 class="fw-bold d-flex align-items-center justify-content-center">
      <i class="fas fa-chart-line me-2 text-primary"></i>
      RoomLink Dashboard
    </h2>
    <p class="text-muted mb-0">
      Welcome back, <?= Html::encode(Yii::$app->user->identity->username) ?>! 
      Here's your <?= ucfirst($role) ?> overview.
    </p>
  </div>

  <!-- Summary Cards Section -->
  <div class="row g-4 mb-5">
    <?php if ($role === 'admin'): ?>
      <!-- Admin Summary Cards -->
      <div class="col-6 col-md-4 col-lg-2">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-users fs-2 text-primary mb-2"></i>
            <div class="fw-bold fs-4"><?= $totalUsers ?></div>
            <div class="text-muted small">Total Users</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-building fs-2 text-success mb-2"></i>
            <div class="fw-bold fs-4"><?= $totalRooms ?></div>
            <div class="text-muted small">Total Rooms</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-shopping-cart fs-2 text-info mb-2"></i>
            <div class="fw-bold fs-4"><?= $totalOrders ?></div>
            <div class="text-muted small">Total Orders</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-user-tie fs-2 text-warning mb-2"></i>
            <div class="fw-bold fs-4"><?= $totalAgents ?></div>
            <div class="text-muted small">Agents</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-graduation-cap fs-2 text-secondary mb-2"></i>
            <div class="fw-bold fs-4"><?= $totalStudents ?></div>
            <div class="text-muted small">Students</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-clock fs-2 text-danger mb-2"></i>
            <div class="fw-bold fs-4"><?= $pendingOrders ?></div>
            <div class="text-muted small">Pending</div>
          </div>
        </div>
      </div>

    <?php elseif ($role === 'agent'): ?>
      <!-- Agent Summary Cards -->
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-house-user fs-2 text-success mb-2"></i>
            <div class="fw-bold fs-4"><?= $totalRooms ?></div>
            <div class="text-muted small">My Rooms</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-shopping-cart fs-2 text-info mb-2"></i>
            <div class="fw-bold fs-4"><?= $totalOrders ?></div>
            <div class="text-muted small">Total Orders</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-clock fs-2 text-warning mb-2"></i>
            <div class="fw-bold fs-4"><?= $pendingOrders ?></div>
            <div class="text-muted small">Pending</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-comments fs-2 text-primary mb-2"></i>
            <div class="fw-bold fs-4"><?= $myMessages ?></div>
            <div class="text-muted small">Messages</div>
          </div>
        </div>
      </div>

    <?php elseif ($role === 'student'): ?>
      <!-- Student Summary Cards -->
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-shopping-cart fs-2 text-info mb-2"></i>
            <div class="fw-bold fs-4"><?= $totalOrders ?></div>
            <div class="text-muted small">My Orders</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-clock fs-2 text-warning mb-2"></i>
            <div class="fw-bold fs-4"><?= $pendingOrders ?></div>
            <div class="text-muted small">Pending</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-check-circle fs-2 text-success mb-2"></i>
            <div class="fw-bold fs-4"><?= $completedOrders ?></div>
            <div class="text-muted small">Completed</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card shadow-sm text-center h-100">
          <div class="card-body">
            <i class="fas fa-comments fs-2 text-primary mb-2"></i>
            <div class="fw-bold fs-4"><?= $myMessages ?></div>
            <div class="text-muted small">Messages</div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Action Blocks Section -->
  <div class="row g-4">
    <?php if ($role === 'admin'): ?>
      <!-- Admin Action Blocks -->
      <div class="col-12 col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-4">
            <i class="fas fa-users fs-1 text-primary mb-3"></i>
            <h5 class="card-title fw-bold">Manage Users</h5>
            <p class="card-text text-muted mb-4">View, add, or edit users (students & agents).</p>
            <?= Html::a('<i class="fas fa-users me-2"></i>Go to Users', ['/user/index'], [
              'class' => 'btn btn-primary w-100 d-flex align-items-center justify-content-center'
            ]) ?>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-4">
            <i class="fas fa-building fs-1 text-success mb-3"></i>
            <h5 class="card-title fw-bold">Manage Rooms</h5>
            <p class="card-text text-muted mb-4">View, add, or edit room listings.</p>
            <?= Html::a('<i class="fas fa-building me-2"></i>Go to Rooms', ['/room/admin'], [
              'class' => 'btn btn-success w-100 d-flex align-items-center justify-content-center'
            ]) ?>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-4">
            <i class="fas fa-shopping-cart fs-1 text-info mb-3"></i>
            <h5 class="card-title fw-bold">Manage Orders</h5>
            <p class="card-text text-muted mb-4">Track and manage room booking requests.</p>
            <?= Html::a('<i class="fas fa-shopping-cart me-2"></i>Go to Orders', ['/order/index'], [
              'class' => 'btn btn-info w-100 d-flex align-items-center justify-content-center'
            ]) ?>
          </div>
        </div>
      </div>

    <?php elseif ($role === 'agent'): ?>
      <!-- Agent Action Blocks -->
      <div class="col-12 col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-4">
            <i class="fas fa-house-user fs-1 text-success mb-3"></i>
            <h5 class="card-title fw-bold">My Rooms</h5>
            <p class="card-text text-muted mb-4">View, add, or edit your room listings.</p>
            <?= Html::a('<i class="fas fa-house-user me-2"></i>Manage Rooms', ['/room/agent'], [
              'class' => 'btn btn-success w-100 d-flex align-items-center justify-content-center'
            ]) ?>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-4">
            <i class="fas fa-shopping-cart fs-1 text-info mb-3"></i>
            <h5 class="card-title fw-bold">My Orders</h5>
            <p class="card-text text-muted mb-4">View and respond to booking requests for your rooms.</p>
            <?= Html::a('<i class="fas fa-shopping-cart me-2"></i>View Orders', ['/order/agent'], [
              'class' => 'btn btn-info w-100 d-flex align-items-center justify-content-center'
            ]) ?>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-4">
            <i class="fas fa-comments fs-1 text-primary mb-3"></i>
            <h5 class="card-title fw-bold">Messages</h5>
            <p class="card-text text-muted mb-4">Chat with students about bookings.</p>
            <?= Html::a('<i class="fas fa-comments me-2"></i>Go to Messages', ['/message/index'], [
              'class' => 'btn btn-primary w-100 d-flex align-items-center justify-content-center'
            ]) ?>
          </div>
        </div>
      </div>

    <?php elseif ($role === 'student'): ?>
      <!-- Student Action Blocks -->
      <div class="col-12 col-md-6">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-4">
            <i class="fas fa-history fs-1 text-info mb-3"></i>
            <h5 class="card-title fw-bold">Order History</h5>
            <p class="card-text text-muted mb-4">Track and manage your room booking requests.</p>
            <?= Html::a('<i class="fas fa-history me-2"></i>View Orders', ['/order/index'], [
              'class' => 'btn btn-info w-100 d-flex align-items-center justify-content-center'
            ]) ?>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-4">
            <i class="fas fa-comments fs-1 text-primary mb-3"></i>
            <h5 class="card-title fw-bold">Messages</h5>
            <p class="card-text text-muted mb-4">Chat with agents about your bookings.</p>
            <?= Html::a('<i class="fas fa-comments me-2"></i>Go to Messages', ['/message/index'], [
              'class' => 'btn btn-primary w-100 d-flex align-items-center justify-content-center'
            ]) ?>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Quick Stats Section -->
  <?php if ($role === 'admin'): ?>
    <div class="row mt-5">
      <div class="col-12">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-light">
            <h6 class="mb-0 fw-bold"><i class="fas fa-chart-bar me-2"></i>Quick Statistics</h6>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-3">
                <div class="d-flex align-items-center">
                  <div class="bg-primary bg-opacity-10 rounded p-2 me-3">
                    <i class="fas fa-clock text-primary"></i>
                  </div>
                  <div>
                    <div class="fw-bold"><?= $pendingOrders ?></div>
                    <div class="text-muted small">Pending Orders</div>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="d-flex align-items-center">
                  <div class="bg-success bg-opacity-10 rounded p-2 me-3">
                    <i class="fas fa-check-circle text-success"></i>
                  </div>
                  <div>
                    <div class="fw-bold"><?= $completedOrders ?></div>
                    <div class="text-muted small">Completed Orders</div>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="d-flex align-items-center">
                  <div class="bg-warning bg-opacity-10 rounded p-2 me-3">
                    <i class="fas fa-user-tie text-warning"></i>
                  </div>
                  <div>
                    <div class="fw-bold"><?= $totalAgents ?></div>
                    <div class="text-muted small">Active Agents</div>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="d-flex align-items-center">
                  <div class="bg-info bg-opacity-10 rounded p-2 me-3">
                    <i class="fas fa-graduation-cap text-info"></i>
                  </div>
                  <div>
                    <div class="fw-bold"><?= $totalStudents ?></div>
                    <div class="text-muted small">Registered Students</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div> 