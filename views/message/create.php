<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Create Message';
$this->params['breadcrumbs'][] = ['label' => 'Messages', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-chat-dots me-2"></i>Create New Message
                    </h4>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>
                    
                    <?php if ($model->order_id): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            This message will be sent for Order #<?= $model->order_id ?>
                        </div>
                    <?php else: ?>
                        <div class="mb-3">
                            <?= $form->field($model, 'order_id')->dropDownList(
                                \yii\helpers\ArrayHelper::map(
                                    \app\models\Order::find()->with(['room'])->where(['student_id' => Yii::$app->user->id])->all(),
                                    'id',
                                    function($order) {
                                        return 'Order #' . $order->id . ' - ' . ($order->room ? $order->room->title : 'Room #' . $order->room_id);
                                    }
                                ),
                                ['prompt' => 'Select an order', 'class' => 'form-select']
                            ) ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <?= $form->field($model, 'message')->textarea([
                            'rows' => 4,
                            'class' => 'form-control',
                            'placeholder' => 'Type your message here...',
                            'maxlength' => 1000
                        ]) ?>
                        <small class="text-muted">Maximum 1000 characters</small>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <?= Html::submitButton('<i class="bi bi-send me-1"></i>Send Message', [
                            'class' => 'btn btn-primary'
                        ]) ?>
                        <?= Html::a('<i class="bi bi-arrow-left me-1"></i>Back', ['index'], [
                            'class' => 'btn btn-outline-secondary'
                        ]) ?>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div> 