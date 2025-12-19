<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->city . ' - ' . $model->area;
$this->params['breadcrumbs'][] = ['label' => 'Locations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="location-view">
    <h1><i class="bi bi-geo-alt me-2"></i><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a('<i class="bi bi-pencil"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('<i class="bi bi-trash"></i> Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'city',
            'area',
            'latitude',
            'longitude',
        ],
    ]) ?>
</div> 