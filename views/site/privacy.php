<?php
use yii\helpers\Html;

$this->title = 'Privacy Policy - RoomLink';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold text-primary mb-4">
                <i class="bi bi-shield-lock me-3"></i>Privacy Policy
            </h1>
            <p class="lead text-muted">How we protect and handle your personal information</p>
            <p class="text-muted">Last updated: <?= date('F j, Y') ?></p>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-10 mx-auto">
            <!-- Introduction -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-5">
                    <h2 class="fw-bold text-primary mb-4">
                        <i class="bi bi-info-circle me-2"></i>Introduction
                    </h2>
                    <p class="lead mb-3">
                        At RoomLink, we are committed to protecting your privacy and ensuring the security of your personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our platform.
                    </p>
                    <p class="mb-0">
                        By using RoomLink, you agree to the collection and use of information in accordance with this policy. We will not use or share your information with anyone except as described in this Privacy Policy.
                    </p>
                </div>
            </div>

            <!-- Information We Collect -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-database me-2"></i>Information We Collect
                    </h3>
                </div>
                <div class="card-body p-5">
                    <h4 class="fw-bold mb-3">Personal Information</h4>
                    <p class="mb-3">When you register and use our platform, we may collect:</p>
                    <ul class="mb-4">
                        <li><strong>Account Information:</strong> Name, email address, phone number, and password</li>
                        <li><strong>Profile Information:</strong> Profile pictures, preferences, and communication preferences</li>
                        <li><strong>Property Information:</strong> Room details, photos, and property descriptions (for agents)</li>
                        <li><strong>Booking Information:</strong> Order history, preferences, and communication records</li>
                        <li><strong>Payment Information:</strong> Payment method details (processed securely through third-party providers)</li>
                    </ul>

                    <h4 class="fw-bold mb-3">Automatically Collected Information</h4>
                    <p class="mb-3">We automatically collect certain information when you use our platform:</p>
                    <ul class="mb-0">
                        <li><strong>Device Information:</strong> IP address, browser type, operating system, and device identifiers</li>
                        <li><strong>Usage Information:</strong> Pages visited, time spent on pages, and interaction with features</li>
                        <li><strong>Location Information:</strong> General location data (with your consent) to show relevant properties</li>
                        <li><strong>Cookies and Similar Technologies:</strong> To enhance your experience and provide personalized content</li>
                    </ul>
                </div>
            </div>

            <!-- How We Use Your Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-gear me-2"></i>How We Use Your Information
                    </h3>
                </div>
                <div class="card-body p-5">
                    <p class="mb-3">We use the collected information for the following purposes:</p>
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <ul class="mb-0">
                                <li>Provide and maintain our platform services</li>
                                <li>Process and manage room bookings</li>
                                <li>Facilitate communication between students and agents</li>
                                <li>Send important updates and notifications</li>
                                <li>Improve our platform and user experience</li>
                            </ul>
                        </div>
                        <div class="col-12 col-md-6">
                            <ul class="mb-0">
                                <li>Provide customer support and assistance</li>
                                <li>Ensure platform security and prevent fraud</li>
                                <li>Comply with legal obligations</li>
                                <li>Send marketing communications (with your consent)</li>
                                <li>Analyze usage patterns and trends</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Information Sharing -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-warning text-dark">
                    <h3 class="mb-0">
                        <i class="bi bi-share me-2"></i>Information Sharing and Disclosure
                    </h3>
                </div>
                <div class="card-body p-5">
                    <p class="mb-3">We do not sell, trade, or rent your personal information to third parties. We may share your information in the following circumstances:</p>
                    
                    <h4 class="fw-bold mb-3">With Your Consent</h4>
                    <p class="mb-3">We may share your information when you explicitly consent to such sharing.</p>

                    <h4 class="fw-bold mb-3">Service Providers</h4>
                    <p class="mb-3">We may share information with trusted third-party service providers who assist us in operating our platform, such as:</p>
                    <ul class="mb-3">
                        <li>Payment processors for secure transactions</li>
                        <li>Email service providers for communications</li>
                        <li>Cloud storage providers for data hosting</li>
                        <li>Analytics providers for platform improvement</li>
                    </ul>

                    <h4 class="fw-bold mb-3">Legal Requirements</h4>
                    <p class="mb-3">We may disclose your information if required by law or in response to valid legal requests.</p>

                    <h4 class="fw-bold mb-3">Platform Functionality</h4>
                    <p class="mb-0">We may share limited information between students and agents to facilitate bookings and communications.</p>
                </div>
            </div>

            <!-- Data Security -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-shield-check me-2"></i>Data Security
                    </h3>
                </div>
                <div class="card-body p-5">
                    <p class="mb-3">We implement appropriate security measures to protect your personal information:</p>
                    <ul class="mb-0">
                        <li><strong>Encryption:</strong> All data is encrypted in transit and at rest</li>
                        <li><strong>Access Controls:</strong> Strict access controls limit who can access your information</li>
                        <li><strong>Regular Security Audits:</strong> We conduct regular security assessments</li>
                        <li><strong>Secure Infrastructure:</strong> Our platform runs on secure, monitored servers</li>
                        <li><strong>Employee Training:</strong> Our team is trained on data protection best practices</li>
                    </ul>
                </div>
            </div>

            <!-- Your Rights -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-person-check me-2"></i>Your Rights and Choices
                    </h3>
                </div>
                <div class="card-body p-5">
                    <p class="mb-3">You have the following rights regarding your personal information:</p>
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <ul class="mb-0">
                                <li><strong>Access:</strong> Request access to your personal information</li>
                                <li><strong>Correction:</strong> Request correction of inaccurate information</li>
                                <li><strong>Deletion:</strong> Request deletion of your personal information</li>
                                <li><strong>Portability:</strong> Request a copy of your data in a portable format</li>
                            </ul>
                        </div>
                        <div class="col-12 col-md-6">
                            <ul class="mb-0">
                                <li><strong>Opt-out:</strong> Opt out of marketing communications</li>
                                <li><strong>Cookies:</strong> Manage cookie preferences</li>
                                <li><strong>Account:</strong> Update or delete your account</li>
                                <li><strong>Contact:</strong> Contact us with privacy concerns</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-envelope me-2"></i>Contact Us
                    </h3>
                </div>
                <div class="card-body p-5">
                    <p class="mb-3">If you have any questions about this Privacy Policy or our data practices, please contact us:</p>
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <h5 class="fw-bold mb-2">Email</h5>
                            <p class="text-muted mb-3">privacy@roomlink.co.tz</p>
                            
                            <h5 class="fw-bold mb-2">Address</h5>
                            <p class="text-muted mb-0">Dar es Salaam, Tanzania</p>
                        </div>
                        <div class="col-12 col-md-6">
                            <h5 class="fw-bold mb-2">Phone</h5>
                            <p class="text-muted mb-3">+255 123 456 789</p>
                            
                            <h5 class="fw-bold mb-2">Response Time</h5>
                            <p class="text-muted mb-0">We aim to respond to privacy inquiries within 48 hours</p>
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