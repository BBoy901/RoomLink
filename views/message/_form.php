<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>
<div class="message-form">
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'order_id')->textInput() ?>
    <?= $form->field($model, 'sender_id')->textInput() ?>
    <?= $form->field($model, 'message')->textarea(['rows' => 4]) ?>
    <?= $form->field($model, 'created_at')->textInput() ?>
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?> 