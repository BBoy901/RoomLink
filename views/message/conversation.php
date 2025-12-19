<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Conversation - ' . ($order->room ? $order->room->title : 'Room #' . $order->room_id);
$this->params['breadcrumbs'][] = ['label' => 'Messages', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Conversation';

$user = Yii::$app->user->identity;
$otherUser = $user->role === 'student' ? $order->agent : $order->student;
?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <a href="<?= Url::to(['index']) ?>" class="btn btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-1">
                    <i class="bi bi-house-door text-primary me-2"></i>
                    <?= Html::encode($order->room ? $order->room->title : 'Room #' . $order->room_id) ?>
                </h2>
                <p class="text-muted mb-0">
                    Order #<?= $order->id ?> • 
                    <?php if ($user->role === 'student'): ?>
                        Agent: <?= Html::encode($otherUser ? $otherUser->username : 'Unknown') ?>
                    <?php else: ?>
                        Student: <?= Html::encode($otherUser ? $otherUser->username : 'Unknown') ?>
                    <?php endif; ?>
                </p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= Url::to(['/order/view', 'id' => $order->id]) ?>" class="btn btn-outline-primary">
                <i class="bi bi-eye me-1"></i>View Order
            </a>
            <a href="<?= Url::to(['/room/view', 'id' => $order->room_id]) ?>" class="btn btn-outline-info">
                <i class="bi bi-house me-1"></i>View Room
            </a>
        </div>
    </div>

    <!-- Chat Container -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-chat-dots me-2"></i>
                            Chat about Order #<?= $order->id ?>
                        </h5>
                        <span class="badge bg-light text-primary">
                            <?= count($messages) ?> messages
                        </span>
                    </div>
                </div>
                
                <!-- Messages Area -->
                <div class="card-body p-0" style="height: 500px; overflow-y: auto;" id="messagesContainer">
                    <?php if (empty($messages)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-chat-dots display-4 text-muted"></i>
                            <h5 class="text-muted mt-3">No messages yet</h5>
                            <p class="text-muted">Start the conversation by sending a message below.</p>
                        </div>
                    <?php else: ?>
                        <div class="p-4">
                            <?php foreach ($messages as $message): ?>
                                <?= $this->render('_message', ['message' => $message]) ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Message Input -->
                <div class="card-footer bg-light">
                    <?php $form = ActiveForm::begin([
                        'id' => 'messageForm',
                        'options' => ['class' => 'd-flex gap-2']
                    ]); ?>
                    
                    <?= Html::hiddenInput('Message[order_id]', $order->id) ?>
                    
                    <div class="flex-grow-1">
                        <?= Html::textarea('Message[message]', '', [
                            'class' => 'form-control',
                            'placeholder' => 'Type your message here...',
                            'rows' => 2,
                            'id' => 'messageInput',
                            'maxlength' => 1000
                        ]) ?>
                    </div>
                    
                    <div class="d-flex flex-column gap-1">
                        <button type="submit" class="btn btn-primary" id="sendButton">
                            <i class="bi bi-send"></i>
                        </button>
                        <small class="text-muted text-center" id="charCount">0/1000</small>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                    
                    <!-- Fallback form for debugging -->
                    <form id="fallbackForm" method="post" action="<?= Url::to(['send']) ?>" style="display: none;">
                        <input type="hidden" name="Message[order_id]" value="<?= $order->id ?>">
                        <input type="hidden" name="Message[message]" id="fallbackMessage">
                        <input type="hidden" name="_csrf" value="<?= Yii::$app->request->csrfToken ?>">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messagesContainer = document.getElementById('messagesContainer');
    const messageForm = document.getElementById('messageForm');
    const messageInput = document.getElementById('messageInput');
    const sendButton = document.getElementById('sendButton');
    const charCount = document.getElementById('charCount');
    
    // Auto-scroll to bottom
    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    // Character count
    messageInput.addEventListener('input', function() {
        const count = this.value.length;
        charCount.textContent = count + '/1000';
        
        if (count > 900) {
            charCount.classList.add('text-danger');
        } else {
            charCount.classList.remove('text-danger');
        }
    });
    
    // Send message via AJAX
    messageForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        if (!message) return;
        
        console.log('Sending message:', message);
        
        // Disable form
        sendButton.disabled = true;
        sendButton.innerHTML = '<i class="bi bi-hourglass-split"></i>';
        
        // Create form data
        const formData = new FormData();
        formData.append('Message[order_id]', '<?= $order->id ?>');
        formData.append('Message[message]', message);
        formData.append('_csrf', '<?= Yii::$app->request->csrfToken ?>');
        
        console.log('Form data:', {
            order_id: '<?= $order->id ?>',
            message: message,
            csrf: '<?= Yii::$app->request->csrfToken ?>'
        });
        
        // Send AJAX request
        fetch('<?= Url::to(['send']) ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                // Add new message to chat
                if (data.messageHtml) {
                    const messagesDiv = messagesContainer.querySelector('.p-4');
                    if (!messagesDiv) {
                        // Create messages div if it doesn't exist
                        const newMessagesDiv = document.createElement('div');
                        newMessagesDiv.className = 'p-4';
                        messagesContainer.appendChild(newMessagesDiv);
                        newMessagesDiv.insertAdjacentHTML('beforeend', data.messageHtml);
                    } else {
                        messagesDiv.insertAdjacentHTML('beforeend', data.messageHtml);
                    }
                }
                
                // Clear input
                messageInput.value = '';
                charCount.textContent = '0/1000';
                charCount.classList.remove('text-danger');
                
                // Scroll to bottom
                scrollToBottom();
                
                // Show success message
                showAlert('Message sent successfully!', 'success');
                
                // Update message count
                const messageCountBadge = document.querySelector('.badge');
                if (messageCountBadge) {
                    const currentCount = parseInt(messageCountBadge.textContent) || 0;
                    messageCountBadge.textContent = (currentCount + 1) + ' messages';
                }
            } else {
                showAlert(data.message || 'Failed to send message.', 'danger');
                console.error('Send failed:', data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred while sending the message. Trying fallback method...', 'warning');
            
            // Try fallback method
            setTimeout(() => {
                const fallbackForm = document.getElementById('fallbackForm');
                const fallbackMessage = document.getElementById('fallbackMessage');
                fallbackMessage.value = message;
                fallbackForm.submit();
            }, 1000);
        })
        .finally(() => {
            // Re-enable form
            sendButton.disabled = false;
            sendButton.innerHTML = '<i class="bi bi-send"></i>';
        });
    });
    
    // Show alert
    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alertDiv);
        
        // Auto-remove after 3 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 3000);
    }
    
    // Initial scroll to bottom
    scrollToBottom();
    
    // Auto-refresh every 30 seconds
    setInterval(() => {
        // You can implement auto-refresh here if needed
    }, 30000);
});
</script>

<style>
.message-bubble {
    max-width: 70%;
    word-wrap: break-word;
}

.message-bubble.sent {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    border-radius: 18px 18px 4px 18px;
    margin-left: auto;
}

.message-bubble.received {
    background: #f8f9fa;
    color: #212529;
    border-radius: 18px 18px 18px 4px;
    border: 1px solid #e9ecef;
}

.message-time {
    font-size: 0.75rem;
    opacity: 0.7;
}

#messagesContainer::-webkit-scrollbar {
    width: 6px;
}

#messagesContainer::-webkit-scrollbar-track {
    background: #f1f1f1;
}

#messagesContainer::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

#messagesContainer::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style> 