<?php 
$pageTitle = "About Us";
$pageDesc = "Learn more about PowerEarn, our mission to democratize clean energy infrastructure and provide sustainable income opportunities.";
require_once 'includes/header.php'; 
?>

<main class="page-main" style="padding: 80px 0; background: var(--white);">
    <div class="container">
        <div style="text-align: center; max-width: 800px; margin: 0 auto 60px;">
            <h1 style="color: var(--primary-navy); margin-bottom: 24px; font-size: 40px;">About PowerEarn</h1>
            <p style="color: var(--text-secondary); font-size: 18px; line-height: 1.6;">Our mission is to revolutionize passive income by empowering individuals to earn from the growing demand for portable charging solutions.</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; margin-bottom: 80px; align-items: center;">
            <div>
                <h2 style="color: var(--primary-navy); margin-bottom: 20px; font-size: 32px;">How the Platform Works</h2>
                <p style="color: var(--text-secondary); font-size: 16px; margin-bottom: 16px; line-height: 1.6;">PowerEarn connects investors with high-traffic locations needing power bank rental stations. When you invest in a plan, we deploy a station on your behalf in malls, airports, and busy streets.</p>
                <p style="color: var(--text-secondary); font-size: 16px; line-height: 1.6;">Every time a customer rents a power bank from your station, you earn a profit. It's a fully automated, hands-off business model.</p>
            </div>
            <div style="background: var(--very-light-blue); border-radius: var(--radius-lg); padding: 40px; display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <div style="text-align: center;">
                    <div style="font-size: 36px; font-weight: 700; color: var(--primary-blue); margin-bottom: 8px;">15,000+</div>
                    <div style="color: var(--text-secondary); font-size: 14px;">Active Members</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 36px; font-weight: 700; color: var(--primary-blue); margin-bottom: 8px;">25,000+</div>
                    <div style="color: var(--text-secondary); font-size: 14px;">Power Stations</div>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-bottom: 40px;">
            <h2 style="color: var(--primary-navy); font-size: 32px;">Our Values</h2>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; margin-bottom: 80px;">
            <div style="text-align: center; padding: 30px; background: var(--very-light-blue); border-radius: var(--radius-md);">
                <div style="width: 60px; height: 60px; background: var(--light-blue); color: var(--primary-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                </div>
                <h3 style="color: var(--primary-navy); margin-bottom: 12px;">Secure</h3>
                <p style="color: var(--text-secondary); font-size: 14px;">Enterprise-grade security for your data and funds.</p>
            </div>
            
            <div style="text-align: center; padding: 30px; background: var(--very-light-blue); border-radius: var(--radius-md);">
                <div style="width: 60px; height: 60px; background: var(--light-blue); color: var(--primary-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                </div>
                <h3 style="color: var(--primary-navy); margin-bottom: 12px;">Transparent</h3>
                <p style="color: var(--text-secondary); font-size: 14px;">Clear tracking of earnings with no hidden fees.</p>
            </div>

            <div style="text-align: center; padding: 30px; background: var(--very-light-blue); border-radius: var(--radius-md);">
                <div style="width: 60px; height: 60px; background: var(--light-blue); color: var(--primary-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </div>
                <h3 style="color: var(--primary-navy); margin-bottom: 12px;">Partner First</h3>
                <p style="color: var(--text-secondary); font-size: 14px;">We only succeed when our partners succeed.</p>
            </div>

            <div style="text-align: center; padding: 30px; background: var(--very-light-blue); border-radius: var(--radius-md);">
                <div style="width: 60px; height: 60px; background: var(--light-blue); color: var(--primary-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                </div>
                <h3 style="color: var(--primary-navy); margin-bottom: 12px;">Reliable</h3>
                <p style="color: var(--text-secondary); font-size: 14px;">Daily payouts and 24/7 dedicated support.</p>
            </div>
        </div>
        
        <!-- CTA Section -->
        <div style="background: var(--primary-navy); border-radius: var(--radius-lg); padding: 60px; text-align: center; color: var(--white);">
            <h2 style="margin-bottom: 16px; font-size: 32px;">Partner with us today</h2>
            <p style="color: #A0B2D9; margin-bottom: 32px; font-size: 18px; max-width: 600px; margin-left: auto; margin-right: auto;">Start generating passive income from the rapidly expanding power bank rental market.</p>
            <a href="register.php" class="btn btn-primary btn-large">Create Free Account</a>
        </div>
    </div>
</main>

<style>
@media (max-width: 768px) {
    main.page-main > .container > div:nth-child(2) {
        grid-template-columns: 1fr !important;
    }
    main.page-main > .container > div:nth-child(4) {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
