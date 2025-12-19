<?php
use yii\helpers\Html;

$this->title = 'Terms of Service - RoomLink';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold text-primary mb-4">
                <i class="bi bi-file-text me-3"></i>Terms of Service
            </h1>
            <p class="lead text-muted">Please read these terms carefully before using RoomLink</p>
            <p class="text-muted">Last updated: <?= date('F j, Y') ?></p>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-10 mx-auto">
            <!-- Introduction -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-5">
                    <h2 class="fw-bold text-primary mb-4">
                        <i class="bi bi-info-circle me-2"></i>Agreement to Terms
                    </h2>
                    <p class="lead mb-3">
                        By accessing and using RoomLink ("the Platform"), you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by the above, please do not use this service.
                    </p>
                    <p class="mb-0">
                        These Terms of Service ("Terms") govern your use of RoomLink's website and services. By using our platform, you agree to these terms and our Privacy Policy.
                    </p>
                </div>
            </div>

            <!-- Definitions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-book me-2"></i>Definitions
                    </h3>
                </div>
                <div class="card-body p-5">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <h4 class="fw-bold mb-3">Platform Terms</h4>
                            <ul class="mb-0">
                                <li><strong>"RoomLink," "we," "us," "our":</strong> Refers to RoomLink platform and its operators</li>
                                <li><strong>"User," "you," "your":</strong> Refers to any individual using our platform</li>
                                <li><strong>"Student":</strong> Users seeking accommodation</li>
                                <li><strong>"Agent":</strong> Property owners or managers listing rooms</li>
                            </ul>
                        </div>
                        <div class="col-12 col-md-6">
                            <h4 class="fw-bold mb-3">Service Terms</h4>
                            <ul class="mb-0">
                                <li><strong>"Platform":</strong> RoomLink website and mobile applications</li>
                                <li><strong>"Services":</strong> All features and functionality provided by RoomLink</li>
                                <li><strong>"Content":</strong> Any information, text, images, or data on the platform</li>
                                <li><strong>"Booking":</strong> Reservation of accommodation through our platform</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Accounts -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-person-circle me-2"></i>User Accounts and Registration
                    </h3>
                </div>
                <div class="card-body p-5">
                    <h4 class="fw-bold mb-3">Account Creation</h4>
                    <p class="mb-3">To use certain features of RoomLink, you must create an account. You agree to:</p>
                    <ul class="mb-4">
                        <li>Provide accurate, current, and complete information</li>
                        <li>Maintain and update your account information</li>
                        <li>Keep your password secure and confidential</li>
                        <li>Accept responsibility for all activities under your account</li>
                        <li>Notify us immediately of any unauthorized use</li>
                    </ul>

                    <h4 class="fw-bold mb-3">Account Types</h4>
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <h5 class="fw-bold mb-2">Student Accounts</h5>
                            <ul class="mb-0">
                                <li>Must be at least 18 years old</li>
                                <li>Can browse and book rooms</li>
                                <li>Can communicate with agents</li>
                                <li>Must provide valid identification</li>
                            </ul>
                        </div>
                        <div class="col-12 col-md-6">
                            <h5 class="fw-bold mb-2">Agent Accounts</h5>
                            <ul class="mb-0">
                                <li>Must be verified property owners or managers</li>
                                <li>Can list and manage properties</li>
                                <li>Must provide business documentation</li>
                                <li>Are responsible for property accuracy</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Platform Usage -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-warning text-dark">
                    <h3 class="mb-0">
                        <i class="bi bi-gear me-2"></i>Platform Usage and Conduct
                    </h3>
                </div>
                <div class="card-body p-5">
                    <h4 class="fw-bold mb-3">Acceptable Use</h4>
                    <p class="mb-3">You agree to use RoomLink only for lawful purposes and in accordance with these Terms. You agree not to:</p>
                    <ul class="mb-4">
                        <li>Use the platform for any illegal or unauthorized purpose</li>
                        <li>Violate any applicable laws or regulations</li>
                        <li>Infringe on the rights of others</li>
                        <li>Upload false, misleading, or fraudulent information</li>
                        <li>Attempt to gain unauthorized access to our systems</li>
                        <li>Interfere with or disrupt the platform's operation</li>
                        <li>Use automated systems to access the platform</li>
                        <li>Harass, abuse, or harm other users</li>
                    </ul>

                    <h4 class="fw-bold mb-3">Content Standards</h4>
                    <p class="mb-3">All content you submit must:</p>
                    <ul class="mb-0">
                        <li>Be accurate and truthful</li>
                        <li>Not violate any third-party rights</li>
                        <li>Not contain offensive, discriminatory, or inappropriate material</li>
                        <li>Comply with all applicable laws and regulations</li>
                    </ul>
                </div>
            </div>

            <!-- Booking and Payments -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-credit-card me-2"></i>Booking and Payment Terms
                    </h3>
                </div>
                <div class="card-body p-5">
                    <h4 class="fw-bold mb-3">Booking Process</h4>
                    <p class="mb-3">When booking accommodation through RoomLink:</p>
                    <ul class="mb-4">
                        <li>All bookings are subject to availability</li>
                        <li>Agents may require additional verification</li>
                        <li>Booking confirmations are sent via email</li>
                        <li>Cancellation policies vary by property</li>
                        <li>RoomLink acts as an intermediary platform</li>
                    </ul>

                    <h4 class="fw-bold mb-3">Payment Terms</h4>
                    <ul class="mb-0">
                        <li>Payment processing is handled by secure third-party providers</li>
                        <li>All prices are listed in Tanzanian Shillings (TZS)</li>
                        <li>Additional fees may apply (service charges, taxes)</li>
                        <li>Refunds are processed according to cancellation policies</li>
                        <li>Payment disputes should be resolved with the agent directly</li>
                    </ul>
                </div>
            </div>

            <!-- Intellectual Property -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-copyright me-2"></i>Intellectual Property Rights
                    </h3>
                </div>
                <div class="card-body p-5">
                    <h4 class="fw-bold mb-3">Platform Ownership</h4>
                    <p class="mb-3">RoomLink and its original content, features, and functionality are owned by RoomLink and are protected by international copyright, trademark, patent, trade secret, and other intellectual property laws.</p>

                    <h4 class="fw-bold mb-3">User Content</h4>
                    <p class="mb-3">By submitting content to RoomLink, you:</p>
                    <ul class="mb-0">
                        <li>Grant us a non-exclusive, worldwide, royalty-free license to use your content</li>
                        <li>Represent that you have the right to grant this license</li>
                        <li>Retain ownership of your content</li>
                        <li>Can remove your content at any time</li>
                    </ul>
                </div>
            </div>

            <!-- Disclaimers and Limitations -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-danger text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>Disclaimers and Limitations
                    </h3>
                </div>
                <div class="card-body p-5">
                    <h4 class="fw-bold mb-3">Service Availability</h4>
                    <p class="mb-3">RoomLink provides its services "as is" and "as available." We do not guarantee:</p>
                    <ul class="mb-4">
                        <li>Uninterrupted or error-free service</li>
                        <li>Accuracy of all information on the platform</li>
                        <li>Compatibility with all devices or browsers</li>
                        <li>Security of data transmission</li>
                    </ul>

                    <h4 class="fw-bold mb-3">Limitation of Liability</h4>
                    <p class="mb-3">To the maximum extent permitted by law, RoomLink shall not be liable for:</p>
                    <ul class="mb-0">
                        <li>Indirect, incidental, or consequential damages</li>
                        <li>Loss of profits, data, or business opportunities</li>
                        <li>Disputes between users and agents</li>
                        <li>Property condition or accommodation quality</li>
                    </ul>
                </div>
            </div>

            <!-- Termination -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-x-circle me-2"></i>Termination
                    </h3>
                </div>
                <div class="card-body p-5">
                    <h4 class="fw-bold mb-3">Account Termination</h4>
                    <p class="mb-3">We may terminate or suspend your account immediately, without prior notice, for conduct that we believe violates these Terms or is harmful to other users, us, or third parties.</p>

                    <h4 class="fw-bold mb-3">Effect of Termination</h4>
                    <p class="mb-0">Upon termination, your right to use the platform will cease immediately. We may delete your account and any associated data, though some information may be retained for legal purposes.</p>
                </div>
            </div>

            <!-- Changes to Terms -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-arrow-clockwise me-2"></i>Changes to Terms
                    </h3>
                </div>
                <div class="card-body p-5">
                    <p class="mb-3">We reserve the right to modify these Terms at any time. We will notify users of any material changes by:</p>
                    <ul class="mb-3">
                        <li>Posting the new Terms on the platform</li>
                        <li>Sending email notifications to registered users</li>
                        <li>Updating the "Last updated" date</li>
                    </ul>
                    <p class="mb-0">Your continued use of RoomLink after changes become effective constitutes acceptance of the new Terms.</p>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-envelope me-2"></i>Contact Information
                    </h3>
                </div>
                <div class="card-body p-5">
                    <p class="mb-3">If you have any questions about these Terms of Service, please contact us:</p>
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <h5 class="fw-bold mb-2">Email</h5>
                            <p class="text-muted mb-3">legal@roomlink.co.tz</p>
                            
                            <h5 class="fw-bold mb-2">Address</h5>
                            <p class="text-muted mb-0">Dar es Salaam, Tanzania</p>
                        </div>
                        <div class="col-12 col-md-6">
                            <h5 class="fw-bold mb-2">Phone</h5>
                            <p class="text-muted mb-3">+255 123 456 789</p>
                            
                            <h5 class="fw-bold mb-2">Response Time</h5>
                            <p class="text-muted mb-0">We aim to respond to legal inquiries within 72 hours</p>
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
</style> 