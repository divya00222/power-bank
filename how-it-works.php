<?php require_once 'includes/header.php'; ?>

<main class="page-main" style="padding: 80px 0; background: var(--very-light-blue);">
    <div class="container text-center">
        <h1 style="color: var(--primary-navy); margin-bottom: 24px; font-size: 40px;">How It Works</h1>
        <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto 60px; font-size: 18px;">Follow our simple four-step process to start earning daily passive income with power banks.</p>
        
        <div class="process-wrapper">
            <div class="process-steps">
                <!-- Step 1 -->
                <div class="process-step">
                    <div class="step-number">01</div>
                    <div class="step-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></div>
                    <h3>Create Account</h3>
                    <p>Sign up in just a few seconds.</p>
                </div>
                
                <!-- Step 2 -->
                <div class="process-step">
                    <div class="step-number">02</div>
                    <div class="step-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg></div>
                    <h3>Choose a Plan</h3>
                    <p>Select a power bank plan.</p>
                </div>
                
                <!-- Step 3 -->
                <div class="process-step">
                    <div class="step-number">03</div>
                    <div class="step-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg></div>
                    <h3>We Deploy</h3>
                    <p>Power banks are deployed at suitable locations.</p>
                </div>
                
                <!-- Step 4 -->
                <div class="process-step">
                    <div class="step-number">04</div>
                    <div class="step-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg></div>
                    <h3>Start Earning</h3>
                    <p>Track earnings and withdraw according to platform rules.</p>
                </div>
            </div>

            <!-- Illustration Area -->
            <div class="process-visual-area">
                <div class="process-station-mockup">
                    <div class="station-header">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--yellow-accent)" stroke-width="2.5"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                        POWER BANK
                    </div>
                    <div class="station-screen">
                        <div class="qr-code"></div>
                        <span>Scan to Rent</span>
                    </div>
                    <div class="station-slots">
                        <div class="slot filled"><div class="pb-indicator"></div></div>
                        <div class="slot filled"><div class="pb-indicator"></div></div>
                        <div class="slot"></div>
                        <div class="slot filled"><div class="pb-indicator"></div></div>
                        <div class="slot filled"><div class="pb-indicator"></div></div>
                        <div class="slot"></div>
                    </div>
                    <div class="station-base">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- CTA Section -->
        <div class="cta-section" style="margin-top: 80px; background: var(--white); padding: 60px; border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
            <h2 style="color: var(--primary-navy); margin-bottom: 16px; font-size: 32px;">Ready to start earning?</h2>
            <p style="color: var(--text-secondary); margin-bottom: 32px; font-size: 18px;">Join thousands of partners already earning daily income with our platform.</p>
            <a href="register.php" class="btn btn-primary btn-large">Create Account Now</a>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>

