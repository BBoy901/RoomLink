<?php
use yii\helpers\Html;

$isFromCurrentUser = $message->isFromCurrentUser();
$messageClass = $isFromCurrentUser ? 'sent' : 'received';
$senderName = $message->sender ? $message->sender->username : 'Unknown';
?>

<div class="d-flex mb-3 <?= $isFromCurrentUser ? 'justify-content-end' : 'justify-content-start' ?>">
    <div class="message-bubble <?= $messageClass ?> p-3">
        <?php if (!$isFromCurrentUser): ?>
            <div class="message-sender mb-1">
                <small class="fw-semibold"><?= Html::encode($senderName) ?></small>
            </div>
        <?php endif; ?>
        
        <div class="message-content mb-2">
            <?= nl2br(Html::encode($message->message)) ?>
        </div>
        
        <div class="message-time">
            <i class="bi bi-clock me-1"></i>
            <?= $message->getFormattedTime() ?>
        </div>
    </div>
</div> 