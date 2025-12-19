<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>
<style>
.register-bg {
  min-height: 100vh;
  background: linear-gradient(120deg, #f8e7d3 0%, #f3f1ec 100%); /* warm beige gradient */
  background-size: cover;
  background-position: center;
  display: flex;
  align-items: center;
  justify-content: center;
}
.register-card {
  background: #fffaf6;
  border-radius: 1.2rem;
  box-shadow: 0 6px 32px 0 rgba(80, 60, 20, 0.10), 0 1.5px 4px 0 rgba(80, 60, 20, 0.08);
  transition: box-shadow 0.2s, transform 0.2s;
}
.register-card:hover {
  box-shadow: 0 12px 48px 0 rgba(80, 60, 20, 0.18), 0 2px 8px 0 rgba(80, 60, 20, 0.10);
  transform: translateY(-2px) scale(1.01);
}
.register-title {
  color: #a67c52;
  font-weight: 700;
  letter-spacing: 0.5px;
}
.form-label {
  color: #7a5c2e;
  font-weight: 500;
}
.input-group-text {
  background: #f8e7d3;
  color: #a67c52;
  border: none;
}
.form-control:focus {
  border-color: #a67c52;
  box-shadow: 0 0 0 0.15rem #f8e7d3;
}
.btn-register {
  background: #a67c52;
  color: #fff;
  border: none;
  font-weight: 600;
  transition: background 0.2s, box-shadow 0.2s;
  box-shadow: 0 2px 8px 0 rgba(166, 124, 82, 0.10);
}
.btn-register:hover, .btn-register:focus {
  background: #8d653b;
  color: #fff;
  box-shadow: 0 4px 16px 0 rgba(166, 124, 82, 0.18);
}
a {
  color: #a67c52;
}
a:hover {
  color: #8d653b;
  text-decoration: underline;
}
</style>
<div class="register-bg">
  <div class="register-card shadow-lg p-4 p-md-5 w-100" style="max-width:500px;">
    <div class="mb-4 text-center">
      <span class="fs-2 fw-bold register-title">RoomLink</span>
      <div class="text-muted small">Student Room Rental & Booking</div>
    </div>
    <div class="mb-4 text-center">
      <h3 class="mb-1 register-title">Register as a Student</h3>
      <p class="text-muted mb-0">Find your perfect room with ease.</p>
    </div>
    <?php if (Yii::$app->session->hasFlash('success')): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= Yii::$app->session->getFlash('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
    <?php if ($model->hasErrors()): ?>
      <div class="alert alert-danger">
        <?= Html::errorSummary($model) ?>
      </div>
    <?php endif; ?>
    <?php $form = ActiveForm::begin(['id' => 'student-register-form']); ?>
      <div class="mb-3">
        <label class="form-label" for="student-email">Email Address</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <?= $form->field($model, 'email', ['template' => "{input}\n{error}"])->input('email', ['class' => 'form-control', 'placeholder' => 'your.email@example.com', 'required' => true, 'id' => 'student-email']) ?>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="student-password">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <?= $form->field($model, 'password', ['template' => "{input}\n{error}"])->passwordInput(['class' => 'form-control', 'placeholder' => 'Enter your password', 'required' => true, 'id' => 'student-password']) ?>
          <button class="btn btn-outline-secondary" type="button" id="togglePassword" tabindex="-1"><i class="bi bi-eye"></i></button>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="student-confirm-password">Confirm Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <?= $form->field($model, 'confirm_password', ['template' => "{input}\n{error}"])->passwordInput(['class' => 'form-control', 'placeholder' => 'Re-enter your password', 'required' => true, 'id' => 'student-confirm-password']) ?>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="student-full-name">Full Name</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <?= $form->field($model, 'full_name', ['template' => "{input}\n{error}"])->textInput(['class' => 'form-control', 'placeholder' => 'John Doe', 'required' => true, 'id' => 'student-full-name']) ?>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="student-phone">Phone Number</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-telephone"></i></span>
          <?= $form->field($model, 'phone', ['template' => "{input}\n{error}"])->textInput(['class' => 'form-control', 'placeholder' => '+255 7XX XXX XXX', 'required' => true, 'id' => 'student-phone']) ?>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="student-university">University/College (Optional)</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-mortarboard"></i></span>
          <?= $form->field($model, 'university', ['template' => "{input}\n{error}"])->textInput(['class' => 'form-control', 'placeholder' => 'University of Dar es Salaam', 'id' => 'student-university']) ?>
        </div>
      </div>
      <div class="form-check mb-4">
        <?= $form->field($model, 'terms', ['template' => "<div class='form-check-input-wrapper'>{input}</div> <label class='form-check-label' for='studentregisterform-terms'>I agree to the <a href='#' class='text-decoration-none'>Terms of Service</a> and <a href='#' class='text-decoration-none'>Privacy Policy</a></label>\n{error}"])->checkbox(['class' => 'form-check-input', 'id' => 'studentregisterform-terms', 'required' => true], false) ?>
      </div>
      <div class="d-grid gap-2 mb-3">
        <?= Html::submitButton('Register <i class="bi bi-arrow-right"></i>', ['class' => 'btn btn-register btn-lg', 'encode' => false]) ?>
      </div>
      <div class="text-center text-muted small">
        Already have an account? <a href="<?= \yii\helpers\Url::to(['site/login']) ?>" class="text-decoration-none">Login here</a>
      </div>
    <?php ActiveForm::end(); ?>
  </div>
</div>
<script>
// Password toggle
const toggle = document.getElementById('togglePassword');
const pwd = document.getElementById('student-password');
toggle.addEventListener('click', function() {
  if (pwd.type === 'password') {
    pwd.type = 'text';
    this.innerHTML = '<i class="bi bi-eye-slash"></i>';
  } else {
    pwd.type = 'password';
    this.innerHTML = '<i class="bi bi-eye"></i>';
  }
});
</script> 