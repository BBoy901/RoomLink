<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'My Orders';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container-fluid py-4">
  <h2 class="fw-bold mb-4">My Orders</h2>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>Room</th>
          <th>Agent</th>
          <th>Status</th>
          <th>Requested At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($dataProvider->getModels() as $order): ?>
          <tr>
            <td><?= Html::encode($order->room ? $order->room->title : 'Unknown') ?></td>
            <td><?= Html::encode($order->agent ? $order->agent->email : 'Unknown') ?></td>
            <td>
              <?php if ($order->status === 'pending'): ?>
                <span class="badge bg-warning text-dark">Pending</span>
              <?php elseif ($order->status === 'approved'): ?>
                <span class="badge bg-success">Approved</span>
              <?php elseif ($order->status === 'rejected'): ?>
                <span class="badge bg-danger">Rejected</span>
              <?php else: ?>
                <span class="badge bg-secondary"><?= Html::encode(ucfirst($order->status)) ?></span>
              <?php endif; ?>
            </td>
            <td><?= Yii::$app->formatter->asDatetime($order->created_at) ?></td>
            <td>
              <?= Html::a('<i class="bi bi-eye"></i> View', ['view', 'id' => $order->id], ['class' => 'btn btn-outline-primary btn-sm']) ?>
              <?php if ($order->agent): ?>
                <a href="mailto:<?= Html::encode($order->agent->email) ?>" class="btn btn-outline-success btn-sm"><i class="bi bi-envelope"></i> Email Agent</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div> 