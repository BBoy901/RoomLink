<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Room $model */

$this->title = 'Create Room';
$this->params['breadcrumbs'][] = ['label' => 'Rooms', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="room-create">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <!-- Debug Information -->
    <div class="alert alert-info">
        <h6>Debug Information:</h6>
        <ul>
            <li><strong>User Role:</strong> <?= Yii::$app->user->identity->role ?? 'Guest' ?></li>
            <li><strong>User ID:</strong> <?= Yii::$app->user->id ?? 'Not logged in' ?></li>
            <li><strong>Model isNewRecord:</strong> <?= $model->isNewRecord ? 'Yes' : 'No' ?></li>
            <li><strong>Model ID:</strong> <?= $model->id ?? 'Not set' ?></li>
        </ul>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div> 