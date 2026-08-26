<?php 
$pageTitle = "Affiliate Program";
$pageDesc = "Join our affiliate program and earn generous commissions by inviting your network to join PowerEarn.";
require_once 'includes/header.php'; 
// These would normally come from a settings table in DB
$level1_percent = 10;
$level2_percent = 3;
$level3_percent = 1;
?>

<main class="page-main" style="padding: 80px 0; background: var(--very-light-blue);">
    <div class="container">
        <div style="text-align: center; max-width: 700px; margin: 0 auto 60px;">
            <div style="display: inline-block; background: rgba(18, 87, 214, 0.1); color: var(--primary-blue); padding: 6px 16px; border-radius: 20px; font-weight: 600; font-size: 14px; margin-bottom: 16px;">AFFILIATE PROGRAM</div>
            <h1 style="color: var(--primary-navy); margin-bottom: 24px; font-size: 40px;">Invite Friends, Earn Referral Rewards</h1>
            <p style="color: var(--text-secondary); font-size: 18px; line-height: 1.6;">Grow your team and earn a percentage of your friends' investments. The more you invite, the more you earn.</p>
        </div>

        <!-- Commission Levels -->
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-bottom: 80px;">
            <div style="background: var(--white); border-radius: var(--radius-lg); padding: 40px; text-align: center; box-shadow: var(--shadow-sm); border-top: 4px solid var(--primary-blue);">
                <h3 style="color: var(--text-secondary); font-size: 18px; margin-bottom: 16px;">Level 1</h3>
                <div style="font-size: 48px; font-weight: 700; color: var(--primary-navy); margin-bottom: 16px;"><?= $level1_percent ?>%</div>
                <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.5;">Earn from direct referrals who join using your link.</p>
            </div>
            
            <div style="background: var(--white); border-radius: var(--radius-lg); padding: 40px; text-align: center; box-shadow: var(--shadow-sm); border-top: 4px solid var(--success-green);">
                <h3 style="color: var(--text-secondary); font-size: 18px; margin-bottom: 16px;">Level 2</h3>
                <div style="font-size: 48px; font-weight: 700; color: var(--primary-navy); margin-bottom: 16px;"><?= $level2_percent ?>%</div>
                <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.5;">Earn when your Level 1 referrals invite others.</p>
            </div>

            <div style="background: var(--white); border-radius: var(--radius-lg); padding: 40px; text-align: center; box-shadow: var(--shadow-sm); border-top: 4px solid var(--yellow-accent);">
                <h3 style="color: var(--text-secondary); font-size: 18px; margin-bottom: 16px;">Level 3</h3>
                <div style="font-size: 48px; font-weight: 700; color: var(--primary-navy); margin-bottom: 16px;"><?= $level3_percent ?>%</div>
                <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.5;">Earn when your Level 2 referrals invite others.</p>
            </div>
        </div>

        <!-- Referral Link Mockup -->
        <div style="background: var(--primary-navy); border-radius: var(--radius-lg); padding: 50px; text-align: center; color: var(--white); margin-bottom: 80px;">
            <h2 style="margin-bottom: 24px; font-size: 28px;">Your Referral Link</h2>
            <div style="display: flex; max-width: 600px; margin: 0 auto; background: rgba(255,255,255,0.1); border-radius: var(--radius-md); padding: 8px; align-items: center;">
                <div style="flex: 1; padding: 12px 16px; font-family: monospace; font-size: 16px; color: var(--white); text-align: left; overflow: hidden; text-overflow: ellipsis;">powerearn.com/r/XXXXXX</div>
                <div style="display: flex; gap: 8px;">
                    <button class="btn" style="background: var(--white); color: var(--primary-navy);" onclick="alert('Login required to copy actual link.')">Copy Link</button>
                    <button class="btn btn-primary" onclick="alert('Login required to share.')">Share</button>
                </div>
            </div>
            <p style="margin-top: 20px; color: #A0B2D9; font-size: 14px;">Sign in to get your actual referral link.</p>
        </div>

        <!-- Steps -->
        <div style="text-align: center; margin-bottom: 40px;">
            <h2 style="color: var(--primary-navy); font-size: 32px;">How to start earning</h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; position: relative;">
            <div style="text-align: center;">
                <div style="width: 50px; height: 50px; background: var(--primary-blue); color: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; margin: 0 auto 20px;">1</div>
                <h3 style="color: var(--primary-navy); font-size: 18px; margin-bottom: 12px;">Share your link</h3>
                <p style="color: var(--text-secondary); font-size: 14px;">Share your referral link on social media or directly with friends.</p>
            </div>
            <div style="text-align: center;">
                <div style="width: 50px; height: 50px; background: var(--primary-blue); color: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; margin: 0 auto 20px;">2</div>
                <h3 style="color: var(--primary-navy); font-size: 18px; margin-bottom: 12px;">Friend joins</h3>
                <p style="color: var(--text-secondary); font-size: 14px;">They create an account using your specific tracking link.</p>
            </div>
            <div style="text-align: center;">
                <div style="width: 50px; height: 50px; background: var(--primary-blue); color: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; margin: 0 auto 20px;">3</div>
                <h3 style="color: var(--primary-navy); font-size: 18px; margin-bottom: 12px;">Eligible action</h3>
                <p style="color: var(--text-secondary); font-size: 14px;">Your friend purchases any power bank investment plan.</p>
            </div>
            <div style="text-align: center;">
                <div style="width: 50px; height: 50px; background: var(--primary-blue); color: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; margin: 0 auto 20px;">4</div>
                <h3 style="color: var(--primary-navy); font-size: 18px; margin-bottom: 12px;">Reward recorded</h3>
                <p style="color: var(--text-secondary); font-size: 14px;">Your commission is instantly credited to your wallet balance.</p>
            </div>
        </div>
    </div>
</main>

<style>
@media (max-width: 768px) {
    main.page-main > .container > div:nth-child(2) {
        grid-template-columns: 1fr !important;
    }
    main.page-main > .container > div:nth-child(5) {
        grid-template-columns: 1fr !important;
    }
    main.page-main > .container > div:nth-child(3) > div {
        flex-direction: column;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
