<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var $this yii\web\View */
/** @var $model app\models\Order */

$this->title = "Order #{$model->id} Summary";
$this->params['breadcrumbs'][] = ['label' => 'Orders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Get related models
$student = $model->student;
$agent = $model->agent;
$room = $model->room;

// Status badge color
$statusColors = [
    'pending' => 'warning text-dark',
    'approved' => 'success',
    'rejected' => 'danger',
    'completed' => 'primary',
    'cancelled' => 'secondary',
];
$statusClass = $statusColors[$model->status] ?? 'secondary';

// Status message for customer
$statusMessages = [
    'pending' => '',
    'approved' => 'Your order has been approved! Please contact the agent to proceed.',
    'rejected' => 'Your order was rejected. Please contact support for more info.',
    'completed' => 'Your order is completed. Thank you for using RoomLink!',
    'cancelled' => 'Your order has been cancelled.',
];
$statusMessage = $statusMessages[$model->status] ?? '';
?>

<div class="container my-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-1 text-primary">
                        <i class="fas fa-receipt me-2"></i><?= Html::encode($this->title) ?>
                    </h1>
                    <p class="text-muted mb-0">Order Details & Management</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= Url::to(['/room/view', 'id' => $model->room_id]) ?>" class="btn btn-outline-primary">
                        <i class="fas fa-building me-1"></i>View Room
                    </a>
                    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'agent' && $model->agent_id === Yii::$app->user->id && $student && $student->email): ?>
                        <a href="mailto:<?= Html::encode($student->email) ?>?subject=RoomLink Order #<?= $model->id ?> - <?= Html::encode($room ? $room->title : 'Room Response') ?>" class="btn btn-success">
                            <i class="fas fa-envelope me-1"></i>Email Student
                        </a>
                    <?php elseif ($agent && $agent->email): ?>
                        <a href="mailto:<?= Html::encode($agent->email) ?>" class="btn btn-success">
                            <i class="fas fa-envelope me-1"></i>Email Agent
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Summary Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Order Summary
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="fw-bold text-muted small">Order ID</label>
                                <div class="h5 text-primary">#<?= Html::encode($model->id) ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold text-muted small">Status</label>
                                <div>
                                    <span class="badge bg-<?= $statusClass ?> fs-6 px-3 py-2">
                                        <i class="fas fa-circle me-1"></i><?= Html::encode(ucfirst($model->status)) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold text-muted small">Requested On</label>
                                <div class="text-dark"><?= Yii::$app->formatter->asDatetime($model->created_at) ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="fw-bold text-muted small">Room</label>
                                <div class="text-dark">
                                    <?= Html::a(Html::encode($room ? $room->title : 'Room #' . $model->room_id), ['/room/view', 'id' => $model->room_id], ['class' => 'text-decoration-none']) ?>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold text-muted small">Student</label>
                                <div class="text-dark"><?= Html::encode($student ? $student->email : 'N/A') ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold text-muted small">Agent</label>
                                <div class="text-dark"><?= Html::encode($agent ? $agent->email : 'N/A') ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($statusMessage): ?>
                        <div class="alert alert-info mt-3 border-0">
                            <i class="fas fa-info-circle me-2"></i><?= Html::encode($statusMessage) ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($model->status === 'pending' && !Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'agent' && $model->agent_id === Yii::$app->user->id): ?>
                        <div class="alert alert-warning mt-3 border-0">
                            <h6 class="alert-heading mb-2">
                                <i class="fas fa-clock me-2"></i>📝 Order Pending Approval
                            </h6>
                            <p class="mb-2">This order is currently awaiting your action.</p>
                            <p class="mb-2">Please review the request details carefully, then choose to either approve or reject the booking.</p>
                            <p class="mb-0"><strong>Once you take action, the student will be notified automatically.</strong></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Actions Section -->
    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'student' && $model->student_id === Yii::$app->user->id): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-graduate me-2"></i>Student Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-comments me-2"></i>Contact Agent
                            </h6>
                            <?php if ($agent && $agent->email): ?>
                                <div class="d-grid gap-2">
                                    <a href="mailto:<?= Html::encode($agent->email) ?>?subject=RoomLink Order #<?= $model->id ?> - <?= Html::encode($room ? $room->title : 'Room Inquiry') ?>" class="btn btn-success">
                                        <i class="fas fa-envelope me-2"></i>Email Agent
                                    </a>
                                    <?php if (isset($agent->phone) && $agent->phone): ?>
                                        <a href="tel:<?= Html::encode($agent->phone) ?>" class="btn btn-info">
                                            <i class="fas fa-phone me-2"></i>Call Agent
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Agent contact information not available.
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-edit me-2"></i>Order Management
                            </h6>
                            <?php if ($model->status === 'pending'): ?>
                                <div class="d-grid gap-2">
                                    <?= Html::a('<i class="fas fa-times-circle me-2"></i>Cancel Order', ['cancel', 'id' => $model->id], [
                                        'class' => 'btn btn-danger',
                                        'data' => [
                                            'confirm' => 'Are you sure you want to cancel this order? This action cannot be undone.',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
                                    <div class="alert alert-info small">
                                        <i class="fas fa-info-circle me-1"></i>You can cancel this order while it's still pending.
                                    </div>
                                </div>
                            <?php elseif ($model->status === 'approved'): ?>
                                <div class="d-grid gap-2">
                                    <?= Html::a('<i class="fas fa-check-circle me-2"></i>Mark as Completed', ['complete', 'id' => $model->id], [
                                        'class' => 'btn btn-success',
                                        'data' => [
                                            'confirm' => 'Mark this order as completed?',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
                                    <div class="alert alert-success small">
                                        <i class="fas fa-check-circle me-1"></i>Your order has been approved! Contact the agent to proceed.
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-secondary">
                                    <i class="fas fa-info-circle me-2"></i>No actions available for this order status.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Agent Actions Section -->
    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'agent' && $model->agent_id === Yii::$app->user->id): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-tie me-2"></i>Agent Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-comments me-2"></i>Contact Student
                            </h6>
                            <?php if ($student && $student->email): ?>
                                <div class="d-grid gap-2">
                                    <a href="mailto:<?= Html::encode($student->email) ?>?subject=RoomLink Order #<?= $model->id ?> - <?= Html::encode($room ? $room->title : 'Room Response') ?>&body=Dear <?= Html::encode($student->username) ?>,

Thank you for your interest in our room.

Order Details:
- Order ID: #<?= $model->id ?>
- Room: <?= Html::encode($room ? $room->title : 'N/A') ?>
- Requested On: <?= Yii::$app->formatter->asDatetime($model->created_at) ?>

Please let me know if you have any questions or need additional information.

Best regards,
<?= Html::encode($agent->username) ?>" class="btn btn-success btn-lg">
                                        <i class="fas fa-envelope me-2"></i>Email Student
                                    </a>
                                    <?php if (isset($student->phone) && $student->phone): ?>
                                        <a href="tel:<?= Html::encode($student->phone) ?>" class="btn btn-info">
                                            <i class="fas fa-phone me-2"></i>Call Student
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle me-2"></i>Click "Email Student" to send a pre-filled email with order details.
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Student contact information not available.
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-edit me-2"></i>Order Management
                            </h6>
                            <?php if ($model->status === 'pending'): ?>
                                <div class="d-grid gap-2">
                                    <?= Html::a('<i class="fas fa-check me-2"></i>Approve Order', ['approve', 'id' => $model->id], [
                                        'class' => 'btn btn-success btn-lg',
                                        'data' => [
                                            'confirm' => 'Approve this order? This will notify the student.',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
                                    <?= Html::a('<i class="fas fa-times me-2"></i>Reject Order', ['reject', 'id' => $model->id], [
                                        'class' => 'btn btn-danger',
                                        'data' => [
                                            'confirm' => 'Reject this order? This will notify the student.',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
                                </div>
                            <?php elseif ($model->status === 'approved'): ?>
                                <div class="d-grid gap-2">
                                    <?= Html::a('<i class="fas fa-check-double me-2"></i>Mark as Completed', ['complete', 'id' => $model->id], [
                                        'class' => 'btn btn-success',
                                        'data' => [
                                            'confirm' => 'Mark this order as completed?',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
                                </div>
                                <div class="alert alert-success mt-3">
                                    <i class="fas fa-check-circle me-2"></i>Order approved! Student has been notified.
                                </div>
                            <?php else: ?>
                                <div class="alert alert-secondary">
                                    <i class="fas fa-info-circle me-2"></i>No actions available for this order status.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Admin Update Section -->
    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'admin'): ?>
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0 text-dark">
                        <i class="fas fa-edit me-2"></i>Update Order Information (Admin Only)
                    </h5>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'options' => ['class' => 'needs-validation'],
                        'fieldConfig' => [
                            'options' => ['class' => 'mb-3'],
                            'template' => "{label}\n{input}\n{error}",
                            'labelOptions' => ['class' => 'form-label fw-bold'],
                            'inputOptions' => ['class' => 'form-control'],
                            'errorOptions' => ['class' => 'invalid-feedback']
                        ]
                    ]); ?>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'status')->dropDownList([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                                'completed' => 'Completed'
                            ], [
                                'class' => 'form-select',
                                'prompt' => 'Select status...'
                            ]) ?>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Order ID (Read-only)</label>
                                <input type="text" class="form-control" value="<?= Html::encode($model->id) ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Student ID (Read-only)</label>
                                <input type="text" class="form-control" value="<?= Html::encode($model->student_id) ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Room ID (Read-only)</label>
                                <input type="text" class="form-control" value="<?= Html::encode($model->room_id) ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Agent ID (Read-only)</label>
                                <input type="text" class="form-control" value="<?= Html::encode($model->agent_id) ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Created At (Read-only)</label>
                                <input type="text" class="form-control" value="<?= Yii::$app->formatter->asDatetime($model->created_at) ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Order Status</label>
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle me-2"></i>Only the status can be updated. Other fields are read-only for data integrity.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <?= Html::submitButton('<i class="fas fa-save me-1"></i>Update Order', ['class' => 'btn btn-primary']) ?>
                        <?= Html::a('<i class="fas fa-arrow-left me-1"></i>Back to Orders', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div> 