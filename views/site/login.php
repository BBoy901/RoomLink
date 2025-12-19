<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Html as HelperHtml;
use yii\widgets\ActiveForm as WidgetActiveForm;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>
<style>
  .login-bg {
    min-height: 100vh;
    background: linear-gradient(120deg, #f8e7d3 0%, #f3f1ec 100%);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .login-card {
    background: #fffaf6;
    border-radius: 1.2rem;
    box-shadow: 0 6px 32px 0 rgba(80, 60, 20, 0.10), 0 1.5px 4px 0 rgba(80, 60, 20, 0.08);
    transition: box-shadow 0.2s, transform 0.2s;
    border: none;
  }
  .login-card:hover {
    box-shadow: 0 12px 48px 0 rgba(80, 60, 20, 0.18), 0 2px 8px 0 rgba(80, 60, 20, 0.10);
    transform: translateY(-2px) scale(1.01);
  }
  .login-header {
    background: #a67c52;
    color: #fff;
    border-radius: 1.2rem 1.2rem 0 0;
    padding: 1.2rem 0 1rem 0;
    margin-bottom: 1.5rem;
    font-weight: 700;
    letter-spacing: 1px;
    font-size: 1.2rem;
  }
  .login-icon {
    color: #a67c52;
    font-size: 2.5rem;
  }
  .btn-login {
    background: #a67c52;
    color: #fff !important;
    border: none;
    font-weight: 600;
    transition: background 0.2s, box-shadow 0.2s;
    box-shadow: 0 2px 8px 0 rgba(166, 124, 82, 0.10);
  }
  .btn-login:hover, .btn-login:focus {
    background: #8d653b;
    color: #fff !important;
    box-shadow: 0 4px 16px 0 rgba(166, 124, 82, 0.18);
  }
</style>
<div class="login-bg">
  <div class="login-card shadow-lg p-4 p-md-5" style="max-width: 400px; width: 100%;">
    <div class="login-header text-center">
      USER LOGIN
    </div>
    <div class="d-flex justify-content-center mb-3">
      <div class="bg-white rounded-circle shadow d-flex align-items-center justify-content-center" style="width: 64px; height: 64px; margin-top: -48px;">
        <i class="bi bi-person-circle login-icon"></i>
      </div>
    </div>
    <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
      <div class="mb-3 position-relative">
        <?= $form->field($model, 'username', [
          'template' => "{input}<span class='position-absolute top-50 end-0 translate-middle-y pe-3'><i class='bi bi-person'></i></span>\n{error}",
        ])->textInput(['class' => 'form-control rounded-pill ps-3 pe-5', 'placeholder' => 'Username', 'autofocus' => true]) ?>
      </div>
      <div class="mb-3 position-relative">
        <?= $form->field($model, 'password', [
          'template' => "{input}<span class='position-absolute top-50 end-0 translate-middle-y pe-3'><i class='bi bi-lock'></i></span>\n{error}",
        ])->passwordInput(['class' => 'form-control rounded-pill ps-3 pe-5', 'placeholder' => 'Password']) ?>
      </div>
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check mb-0">
          <?= $form->field($model, 'rememberMe', ['template' => "{input} {label}"])->checkbox(['class' => 'form-check-input', 'id' => 'rememberMe'], false) ?>
        </div>
        <a href="#" class="text-decoration-none small text-muted">Forgot Password?</a>
      </div>
      <div class="d-grid mb-2">
        <?= Html::submitButton('LOG IN', ['class' => 'btn btn-login btn-lg rounded-pill fw-bold text-uppercase']) ?>
      </div>
    <?php ActiveForm::end(); ?>
  </div>
</div>
