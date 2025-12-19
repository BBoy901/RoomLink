<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>
<div class="order-form">
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'student_id')->textInput() ?>
    <?= $form->field($model, 'room_id')->textInput() ?>
    <?= $form->field($model, 'agent_id')->textInput() ?>
    <?= $form->field($model, 'status')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'created_at')->textInput() ?>
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?> 