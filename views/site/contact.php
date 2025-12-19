<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;

$this->title = 'Contact Us - RoomLink';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold text-primary mb-4">
                <i class="bi bi-chat-dots me-3"></i>Contact Us
            </h1>
            <p class="lead text-muted">We're here to help! Get in touch with our team</p>
        </div>
    </div>

    <div class="row">
        <!-- Contact Form -->
        <div class="col-12 col-lg-8 mb-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-envelope me-2"></i>Send us a Message
                    </h3>
                </div>
                <div class="card-body p-5">
                    <?php if (Yii::$app->session->hasFlash('contactFormSubmitted')): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            Thank you for contacting us. We will respond to you as soon as possible.
                        </div>
                    <?php else: ?>
                        <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>
                        
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <?= $form->field($model, 'name')->textInput([
                                    'class' => 'form-control',
                                    'placeholder' => 'Your full name'
                                ]) ?>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <?= $form->field($model, 'email')->textInput([
                                    'class' => 'form-control',
                                    'placeholder' => 'your.email@example.com'
                                ]) ?>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <?= $form->field($model, 'subject')->textInput([
                                'class' => 'form-control',
                                'placeholder' => 'What is this about?'
                            ]) ?>
                        </div>
                        
                        <div class="mb-4">
                            <?= $form->field($model, 'body')->textarea([
                                'rows' => 6,
                                'class' => 'form-control',
                                'placeholder' => 'Tell us more about your inquiry...'
                            ]) ?>
                        </div>
                        
                        <div class="d-grid">
                            <?= Html::submitButton('<i class="bi bi-send me-2"></i>Send Message', [
                                'class' => 'btn btn-primary btn-lg'
                            ]) ?>
                        </div>
                        
                        <?php ActiveForm::end(); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>Contact Information
                    </h4>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <i class="bi bi-geo-alt text-primary fs-4"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="fw-bold mb-1">Address</h6>
                            <p class="text-muted mb-0">Dar es Salaam, Tanzania</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <i class="bi bi-envelope text-primary fs-4"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="fw-bold mb-1">Email</h6>
                            <p class="text-muted mb-0">info@roomlink.co.tz</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <i class="bi bi-telephone text-primary fs-4"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="fw-bold mb-1">Phone</h6>
                            <p class="text-muted mb-0">+255 123 456 789</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-clock text-primary fs-4"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="fw-bold mb-1">Business Hours</h6>
                            <p class="text-muted mb-0">Mon - Fri: 8:00 AM - 6:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-lightning me-2"></i>Quick Links
                    </h4>
                </div>
                <div class="card-body p-4">
                    <div class="list-group list-group-flush">
                        <a href="<?= \yii\helpers\Url::to(['/site/register-student']) ?>" class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="bi bi-person-plus text-primary me-2"></i>
                            Register as Student
                        </a>
                        <a href="<?= \yii\helpers\Url::to(['/site/register-agent']) ?>" class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="bi bi-house-add text-primary me-2"></i>
                            List Your Room
                        </a>
                        <a href="<?= \yii\helpers\Url::to(['/room/index']) ?>" class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="bi bi-search text-primary me-2"></i>
                            Browse Rooms
                        </a>
                        <a href="<?= \yii\helpers\Url::to(['/site/about']) ?>" class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            About RoomLink
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h2 class="text-center fw-bold mb-5">
                <i class="bi bi-question-circle me-2 text-primary"></i>Frequently Asked Questions
            </h2>
        </div>
        <div class="col-12 col-lg-8 mx-auto">
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header" id="faq1">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                            How do I register as a student?
                        </button>
                    </h2>
                    <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Simply click on "Register" in the top navigation and select "Register as Student". Fill in your details and you'll be able to browse and book rooms immediately.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header" id="faq2">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                            How can I list my room as a property owner?
                        </button>
                    </h2>
                    <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Register as an agent/property owner, verify your account, and then you can start listing your available rooms with photos and detailed descriptions.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header" id="faq3">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                            Is it safe to book rooms through RoomLink?
                        </button>
                    </h2>
                    <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes! We verify all property owners and agents. All listings are reviewed for quality and safety. We also provide secure messaging between students and property owners.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header" id="faq4">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                            What if I have issues with my booking?
                        </button>
                    </h2>
                    <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Contact us immediately through this contact form or email us at support@roomlink.co.tz. We're here to help resolve any issues you may encounter.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
}

.list-group-item {
    transition: all 0.3s ease;
}

.list-group-item:hover {
    background-color: #f8f9fa;
    transform: translateX(5px);
}

.accordion-button:not(.collapsed) {
    background-color: #e7f3ff;
    color: #0d6efd;
}
</style>
