<?php 
$pageTitle = "Frequently Asked Questions";
$pageDesc = "Find answers to common questions about PowerEarn investments, withdrawals, and platform security.";
require_once 'includes/header.php'; 
?>

<main class="page-main" style="padding: 80px 0; background: var(--very-light-blue);">
    <div class="container">
        <div style="text-align: center; max-width: 700px; margin: 0 auto 60px;">
            <h1 style="color: var(--primary-navy); margin-bottom: 24px; font-size: 40px;">Frequently Asked Questions</h1>
            <p style="color: var(--text-secondary); font-size: 18px; line-height: 1.6;">Find answers to common questions about our platform, investments, and earning potential.</p>
        </div>

        <div style="max-width: 800px; margin: 0 auto;" class="faq-accordion">
            
            <?php
            $faqs = [
                "What is PowerEarn?" => "PowerEarn is a platform that allows you to invest in power bank rental stations. We deploy these stations in high-traffic areas, and you earn a share of the daily rental income passively.",
                "How do I start earning?" => "Simply create an account, recharge your wallet, and purchase one of our investment plans. Once purchased, your station goes active and daily profit is automatically credited to your account.",
                "How are earnings calculated?" => "Earnings are calculated based on the specific plan you purchase. Each plan has a fixed daily profit rate and a specific validity period (e.g., 30 days).",
                "When can I withdraw?" => "You can request a withdrawal at any time once your wallet balance reaches the minimum withdrawal threshold. Withdrawals are processed according to our platform rules.",
                "Can I upgrade my plan?" => "You cannot 'upgrade' an existing plan directly, but you can purchase multiple different plans simultaneously to increase your total daily earnings.",
                "How does the referral system work?" => "We offer a 3-level referral program. You earn a percentage (e.g., 10% for Level 1, 3% for Level 2, 1% for Level 3) of the investments made by users who sign up using your invite link.",
                "Is verification required?" => "Basic account verification may be required before your first withdrawal to ensure security and compliance with financial regulations.",
                "What payment methods are supported?" => "We support multiple local payment methods including eSewa, Khalti, Bank Transfers, and standard Cards.",
                "How can I contact support?" => "You can reach out to our support team 24/7 via the Contact Us page, our official Telegram channel, or by emailing support@powerearn.com."
            ];

            foreach ($faqs as $question => $answer):
            ?>
            <div class="faq-item" style="background: var(--white); border-radius: var(--radius-md); margin-bottom: 16px; box-shadow: var(--shadow-sm); overflow: hidden;">
                <button class="faq-question" style="width: 100%; text-align: left; padding: 24px; background: none; border: none; display: flex; justify-content: space-between; align-items: center; font-size: 18px; font-weight: 600; color: var(--primary-navy); cursor: pointer; transition: background 0.3s;">
                    <?= $question ?>
                    <svg class="faq-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="transition: transform 0.3s;"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out; background: var(--white);">
                    <div style="padding: 0 24px 24px 24px; color: var(--text-secondary); font-size: 16px; line-height: 1.6;">
                        <?= $answer ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
        
        <div style="text-align: center; margin-top: 60px;">
            <p style="color: var(--text-secondary); margin-bottom: 20px;">Still have questions?</p>
            <a href="contact.php" class="btn btn-primary">Contact Support</a>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const questions = document.querySelectorAll('.faq-question');
    
    questions.forEach(question => {
        question.addEventListener('click', function() {
            const answer = this.nextElementSibling;
            const icon = this.querySelector('.faq-icon');
            
            // Close all other open answers
            questions.forEach(q => {
                if (q !== this) {
                    q.nextElementSibling.style.maxHeight = null;
                    q.querySelector('.faq-icon').style.transform = 'rotate(0deg)';
                }
            });
            
            // Toggle current answer
            if (answer.style.maxHeight) {
                answer.style.maxHeight = null;
                icon.style.transform = 'rotate(0deg)';
            } else {
                answer.style.maxHeight = answer.scrollHeight + "px";
                icon.style.transform = 'rotate(180deg)';
            }
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
