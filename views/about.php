<?php
/*
 * AI Contribution: 10%
 * Independent Contribution: 90%
 *
 * AI-assisted section: Reviewing the informational page structure and content presentation.
 */
require_once __DIR__ . '/../core/core.php';

$pageTitle = 'About Us';
require ROOT_PATH . 'views/layout/header.php';
?>
        <section class="about-hero">
            <h1>About Ezekiel Poultry</h1>
            <p>A family-run farm in Dodowa, Ghana, owned by Mr Ezekiel Dickson, raising healthy chickens, guinea fowls, rabbits and fresh eggs for homes, restaurants and events.</p>
        </section>

        <div class="about-grid">
            <article class="about-card">
                <h3>Our story</h3>
                <p>Ezekiel Poultry began as a small flock in Dodowa and grew into a farm that families and caterers across Ghana trust for fresh, honestly raised produce. Every bird, rabbit and tray of eggs is looked after by the farm team from start to finish.</p>
            </article>
            <article class="about-card">
                <h3>What we sell</h3>
                <ul>
                    <li>Chickens, live and dressed</li>
                    <li>Guinea fowls</li>
                    <li>Rabbits</li>
                    <li>Fresh eggs by the tray</li>
                </ul>
            </article>
            <article class="about-card">
                <h3>How we care for our animals</h3>
                <p>We keep daily health records, vaccinate on schedule, treat sick animals quickly and keep them apart from the healthy stock. Healthy animals mean better food on your table.</p>
            </article>
            <article class="about-card">
                <h3>Ordering with us</h3>
                <p>Browse the shop, add what you need to your cart and pay online or on delivery. You can follow your orders from your account at any time.</p>
            </article>
        </div>

        <section class="contact-box">
            <div>
                <h2>Talk to us</h2>
                <p>Ezekiel Poultry, Dodowa, Ghana</p>
            </div>
            <a class="contact-phone" href="tel:0549504944">0549504944</a>
        </section>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
