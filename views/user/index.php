<?php
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">
    <h1><i class="bi bi-people me-2"></i><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a('<i class="bi bi-plus-circle"></i> Create User', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            'username',
            'email',
            'role',
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div> 