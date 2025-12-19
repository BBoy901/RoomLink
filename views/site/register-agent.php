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
  <div class="register-card shadow-lg p-4 p-md-5 w-100" style="max-width:540px;">
    <div class="mb-4 text-center">
      <span class="fs-2 fw-bold register-title">RoomLink</span>
      <div class="text-muted small">Agent Room Listing & Management</div>
    </div>
    <div class="mb-4 text-center">
      <h2 class="mb-2 register-title"><i class="bi bi-person-badge me-2"></i>Register as an Agent</h2>
      <p class="mb-4 text-muted">List your properties and connect with students.</p>
    </div>
    <?php $form = ActiveForm::begin(['id' => 'agent-register-form']); ?>
    <div class="mb-3">
      <label class="form-label">Email Address</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <?= $form->field($model, 'email', ['template' => "{input}\n{error}"])->input('email', ['class' => 'form-control', 'placeholder' => 'agent.email@example.com']) ?>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <?= $form->field($model, 'password', ['template' => "{input}\n{error}"])->passwordInput(['class' => 'form-control', 'placeholder' => 'Create a strong password']) ?>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Confirm Password</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <?= $form->field($model, 'confirm_password', ['template' => "{input}\n{error}"])->passwordInput(['class' => 'form-control', 'placeholder' => 'Re-enter your password']) ?>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
        <?= $form->field($model, 'full_name', ['template' => "{input}\n{error}"])->textInput(['class' => 'form-control', 'placeholder' => 'Jane Smith']) ?>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Phone Number</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
        <?= $form->field($model, 'phone', ['template' => "{input}\n{error}"])->textInput(['class' => 'form-control', 'placeholder' => '+255 7XX XXX XXX']) ?>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Agency Name (Optional)</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-building"></i></span>
        <?= $form->field($model, 'agency_name', ['template' => "{input}\n{error}"])->textInput(['class' => 'form-control', 'placeholder' => 'XYZ Properties']) ?>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">City</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
        <?= $form->field($model, 'city', ['template' => "{input}\n{error}"])->textInput(['class' => 'form-control', 'placeholder' => 'Dar es Salaam']) ?>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Area/Neighborhood</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-map"></i></span>
        <?= $form->field($model, 'area', ['template' => "{input}\n{error}"])->textInput(['class' => 'form-control', 'placeholder' => 'Kijitonyama']) ?>
      </div>
    </div>
    <div class="alert alert-info mb-3">
      <i class="bi bi-shield-check"></i> To activate listings, you'll need to verify your account. (This can be done after registration.)
    </div>
    <div class="form-check mb-3">
      <?= $form->field($model, 'terms', ['template' => "<div class='form-check-input-wrapper'>{input}</div> <label class='form-check-label' for='agentregisterform-terms'>I agree to the <a href='#' target='_blank'>Terms of Service</a> and <a href='#' target='_blank'>Privacy Policy</a></label>\n{error}"])->checkbox(['class' => 'form-check-input', 'id' => 'agentregisterform-terms'], false) ?>
    </div>
    <div class="mb-3">
      <?= Html::submitButton('Register as Agent <i class="bi bi-stars"></i>', ['class' => 'btn btn-register btn-lg w-100 shadow-sm', 'encode' => false]) ?>
    </div>
    <div class="text-center">
      Already have an account? <a href="<?= \yii\helpers\Url::to(['site/login']) ?>">Login here</a>
    </div>
    <?php ActiveForm::end(); ?>
  </div>
</div> 