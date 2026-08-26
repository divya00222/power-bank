<?php
require_once 'config/config.php';
require_once 'config/database.php';

$pageTitle = "Investment Plans";
$pageDesc = "Browse our high-yield power bank investment plans. Start earning daily passive income with investments starting as low as ₹10.";
$pageKeywords = "investment plans, passive income, daily profit, power bank investment, earning platform";

require_once 'includes/header.php';

// Fetch active plans from the database
try {
    $stmt = $pdo->query("SELECT * FROM plans WHERE is_active = 1 ORDER BY price ASC");
    $plans = $stmt->fetchAll();
} catch (PDOException $e) {
    $plans = [];
    $error = "Failed to load plans: " . $e->getMessage();
}
?>

<main class="page-main" style="padding: 60px 0; background: var(--very-light-blue);">
    <div class="container text-center reveal slide-up active">
        <h1 style="color: var(--primary-navy); margin-bottom: 20px; font-size: 36px;">Our Investment Plans</h1>
        <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto 60px; font-size: 18px;">Choose a plan that matches your budget and earning goals.</p>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="plans-grid">
            <?php foreach ($plans as $plan): ?>
                <div class="plan-card reveal slide-up">
                    <div class="plan-badge">Hot</div>
                    <div class="plan-image img-hover-zoom" style="height: 180px; background: var(--light-blue); border-radius: var(--radius-md); margin-bottom: 24px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                        <?php if (!empty($plan['image'])): ?>
                            <img src="<?= APP_URL ?>/uploads/<?= htmlspecialchars($plan['image']) ?>" alt="<?= htmlspecialchars($plan['name']) ?>" class="img-optimized" style="max-height: 140px; border-radius: var(--radius-sm);" loading="lazy">
                        <?php else: ?>
                            <?php
                                // Default styling based on plan name for demo purposes
                                $defaultImage = 'assets/images/powerbanks/power-bank-pro.webp';
                                if (stripos($plan['name'], 'Pro') !== false) {
                                    $defaultImage = 'assets/images/powerbanks/power-station-max.webp';
                                }
                            ?>
                            <img src="<?= $defaultImage ?>" alt="<?= htmlspecialchars($plan['name']) ?>" class="img-optimized" style="max-height: 140px;" loading="lazy">
                        <?php endif; ?>
                    </div>
                    <h3 style="font-size: 20px; color: var(--primary-navy); margin-bottom: 20px; text-align: center;"><?= htmlspecialchars($plan['name']) ?></h3>
                    <div class="plan-details" style="margin-bottom: 24px; text-align: left;">
                        <div class="detail-row" style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color); font-size: 15px;">
                            <span style="color: var(--text-secondary);">Price</span>
                            <strong style="color: var(--text-dark);"><?= CURRENCY ?><?= number_format($plan['price'], 2) ?></strong>
                        </div>
                        <div class="detail-row" style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color); font-size: 15px;">
                            <span style="color: var(--text-secondary);">Daily Profit</span>
                            <strong style="color: var(--text-dark);"><?= CURRENCY ?><?= number_format($plan['daily_profit'], 2) ?></strong>
                        </div>
                        <div class="detail-row" style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color); font-size: 15px;">
                            <span style="color: var(--text-secondary);">Validity</span>
                            <strong style="color: var(--text-dark);"><?= htmlspecialchars($plan['validity_days']) ?> Days</strong>
                        </div>
                        <div class="detail-row total-income" style="display: flex; justify-content: space-between; background: var(--light-blue); padding: 12px 16px; border-radius: var(--radius-sm); margin-top: 8px;">
                            <span style="color: var(--text-secondary);">Total Income</span>
                            <strong style="color: var(--primary-blue);"><?= CURRENCY ?><?= number_format($plan['total_return'], 2) ?></strong>
                        </div>
                    </div>
                    <a href="register.php?plan_id=<?= $plan['id'] ?>" class="btn btn-primary btn-block">Invest Now</a>
                </div>
            <?php endforeach; ?>

            <?php if (empty($plans) && empty($error)): ?>
                <div style="grid-column: 1 / -1; padding: 40px; color: var(--text-secondary);">
                    No investment plans available at the moment.
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
