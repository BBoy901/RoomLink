<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;

$this->title = 'Messages';
$this->params['breadcrumbs'][] = $this->title;

$user = Yii::$app->user->identity;
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-chat-dots me-2 text-primary"></i><?= Html::encode($this->title) ?>
        </h2>
        <?php if (!empty($orders)): ?>
            <div class="dropdown">
                <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-plus-circle me-1"></i>New Message
                </button>
                <ul class="dropdown-menu">
                    <?php foreach ($orders as $order): ?>
                        <li>
                            <a class="dropdown-item" href="<?= Url::to(['conversation', 'order_id' => $order->id]) ?>">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="bi bi-house-door text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-2">
                                        <div class="fw-semibold"><?= Html::encode($order->room ? $order->room->title : 'Room #' . $order->room_id) ?></div>
                                        <small class="text-muted">
                                            <?php if ($user->role === 'student'): ?>
                                                Agent: <?= Html::encode($order->agent ? $order->agent->username : 'Unknown') ?>
                                            <?php else: ?>
                                                Student: <?= Html::encode($order->student ? $order->student->username : 'Unknown') ?>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($dataProvider->getCount() > 0): ?>
        <!-- Conversation Cards -->
        <div class="row g-4">
            <?php 
            $conversations = [];
            foreach ($dataProvider->getModels() as $message) {
                $orderId = $message->order_id;
                if (!isset($conversations[$orderId])) {
                    $conversations[$orderId] = [
                        'order' => $message->order,
                        'lastMessage' => $message,
                        'messageCount' => 0,
                        'unreadCount' => 0
                    ];
                }
                $conversations[$orderId]['messageCount']++;
            }
            ?>
            
            <?php foreach ($conversations as $orderId => $conversation): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 hover-shadow">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="flex-grow-1">
                                    <h6 class="card-title mb-1 fw-bold">
                                        <i class="bi bi-house-door text-primary me-1"></i>
                                        <?= Html::encode($conversation['order']->room ? $conversation['order']->room->title : 'Room #' . $conversation['order']->room_id) ?>
                                    </h6>
                                    <p class="text-muted small mb-0">
                                        Order #<?= $conversation['order']->id ?> • 
                                        <?php if ($user->role === 'student'): ?>
                                            Agent: <?= Html::encode($conversation['order']->agent ? $conversation['order']->agent->username : 'Unknown') ?>
                                        <?php else: ?>
                                            Student: <?= Html::encode($conversation['order']->student ? $conversation['order']->student->username : 'Unknown') ?>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <span class="badge bg-primary rounded-pill"><?= $conversation['messageCount'] ?></span>
                            </div>
                            
                            <div class="mb-3">
                                <p class="card-text small text-muted mb-1">
                                    <i class="bi bi-chat-text me-1"></i>
                                    Last message:
                                </p>
                                <p class="card-text small">
                                    <?= Html::encode(mb_strimwidth($conversation['lastMessage']->message, 0, 80, '...')) ?>
                                </p>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    <?= $conversation['lastMessage']->getFormattedTime() ?>
                                </small>
                                <div class="btn-group">
                                    <a href="<?= Url::to(['conversation', 'order_id' => $orderId]) ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-chat-dots me-1"></i>View Chat
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            <?= \yii\widgets\LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
        </div>
    <?php else: ?>
        <!-- Empty State -->
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="bi bi-chat-dots display-1 text-muted"></i>
            </div>
            <h3 class="text-muted mb-3">No messages yet</h3>
            <p class="text-muted mb-4">
                <?php if ($user->role === 'student'): ?>
                    Start a conversation with agents about your room orders.
                <?php else: ?>
                    Students will message you about their room orders.
                <?php endif; ?>
            </p>
            <?php if (!empty($orders)): ?>
                <div class="d-flex justify-content-center gap-2">
                    <a href="<?= Url::to(['conversation', 'order_id' => $orders[0]->id]) ?>" class="btn btn-primary">
                        <i class="bi bi-chat-dots me-1"></i>Start First Conversation
                    </a>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <?php if ($user->role === 'student'): ?>
                        You need to place an order for a room first before you can send messages.
                        <a href="<?= Url::to(['/room/index']) ?>" class="alert-link">Browse rooms</a>
                    <?php else: ?>
                        No orders have been placed for your rooms yet.
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.hover-shadow:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    transition: all 0.3s ease;
}

.card {
    transition: all 0.3s ease;
}
</style> 