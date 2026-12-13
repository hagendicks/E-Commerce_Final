<?php
/*
 * AI Contribution: 20%
 * Independent Contribution: 80%
 *
 * AI-assisted section: Reviewing homepage composition and dynamic product presentation.
 */
require_once __DIR__ . '/../core/core.php';
require_once __DIR__ . '/../controllers/ProductController.php';

$controller = new ProductController();
$heading = 'Featured Products';
$gridClass = '';
if (isset($_GET['cat']) && is_positive_int($_GET['cat'])) {
    $products = $controller->getProductsByCategory((int) $_GET['cat']);
    $selected = $controller->getCategoryById((int) $_GET['cat']);
    $heading = $selected ? $selected['cat_name'] : 'Products';
} elseif (isset($_GET['brand']) && is_positive_int($_GET['brand'])) {
    $products = $controller->getProductsByBrand((int) $_GET['brand']);
    $selected = $controller->getBrandById((int) $_GET['brand']);
    $heading = $selected ? $selected['brand_name'] : 'Products';
} else {
    $products = $controller->getFeaturedProducts(6);
    $gridClass = 'featured-grid';
    $isLanding = true;
    $categories = $controller->getAllCategories();
}
$isLanding = $isLanding ?? false;
$categoryNotes = [
    'chickens' => ['Broilers for the table and layers for steady egg production, raised on the farm and sold live.', 'Broiler, Layer, Local breed'],
    'eggs' => ['Fresh eggs gathered from our layers, sold in crates so you can stock up for your home, shop or restaurant.', 'Crates of 30'],
    'guinea fowls' => ['Hardy guinea fowls with a rich, lean taste, loved for special meals and festive occasions.', 'Sold live'],
    'rabbits' => ['Healthy New Zealand White rabbits for meat or for starting your own rabbit farm.', 'New Zealand White'],
];

$pageTitle = 'Home';
require ROOT_PATH . 'views/layout/header.php';
?>
<?php if ($isLanding): ?>
        <div class="hero">
            <div class="hero-text">
                <span class="hero-tag">Farm fresh, delivered</span>
                <h2>Healthy poultry, rabbits and fresh eggs from Dodowa, Ghana.</h2>
                <p>Ezekiel Poultry is a farm owned by Mr Ezekiel Dickson. Order online and we bring the farm to your door.</p>
                <div class="hero-buttons">
                    <a class="button" href="<?= BASE_URL ?>views/all_products.php">Shop now</a>
                    <a class="button ghost" href="<?= BASE_URL ?>#about">Our story</a>
                </div>
            </div>
            <ul class="hero-points">
                <li>Healthy, well-fed birds</li>
                <li>Farm-fresh eggs</li>
                <li>Simple online ordering</li>
            </ul>
        </div>

        <section class="land-section" id="what-we-sell">
            <div class="land-head">
                <span class="eyebrow">What we sell</span>
                <h2>From our farm to your table</h2>
                <p>Everything on offer is raised and looked after on our farm in Dodowa. Here is what you can order today.</p>
            </div>
            <div class="sell-grid">
                <?php foreach ($categories as $category): ?>
                    <?php $key = strtolower($category['cat_name']); $note = $categoryNotes[$key] ?? ['Quality stock from our farm.', '']; ?>
                    <a class="sell-card" href="<?= BASE_URL ?>index.php?cat=<?= (int) $category['cat_id'] ?>">
                        <span class="sell-initial"><?= e(mb_substr($category['cat_name'], 0, 1)) ?></span>
                        <h3><?= e($category['cat_name']) ?></h3>
                        <p><?= e($note[0]) ?></p>
                        <?php if ($note[1]): ?><small><?= e($note[1]) ?></small><?php endif; ?>
                        <span class="sell-more">Browse &rarr;</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
<?php else: ?>
        <div class="hero">
            <div class="hero-text">
                <span class="hero-tag">Farm fresh, delivered</span>
                <h2>Quality livestock and fresh eggs, straight from our farm.</h2>
                <p>Order chickens, guinea fowls, rabbits and eggs online and we bring them to your door.</p>
                <div class="hero-buttons">
                    <a class="button" href="<?= BASE_URL ?>views/all_products.php">Shop now</a>
                    <a class="button ghost" href="<?= BASE_URL ?>index.php?cat=4">Fresh eggs</a>
                </div>
            </div>
            <ul class="hero-points">
                <li>Healthy, well-fed birds</li>
                <li>Farm-fresh eggs</li>
                <li>Simple online ordering</li>
            </ul>
        </div>
<?php endif; ?>
        <h1 class="featured-title"><?= e($heading) ?></h1>
        <?php require ROOT_PATH . 'views/layout/product_grid.php'; ?>
<?php if ($isLanding): ?>
        <p class="see-all"><a class="button" href="<?= BASE_URL ?>views/all_products.php">See all products</a></p>
        <section class="land-section about" id="about">
            <div class="about-text">
                <span class="eyebrow">About us</span>
                <h2>A farm built on care and good husbandry</h2>
                <p>Ezekiel Poultry is owned and run by Mr Ezekiel Dickson in Dodowa, in the Greater Accra Region of Ghana. We raise chickens, guinea fowls and rabbits and gather fresh eggs, and we look after every animal's feeding, housing, vaccinations and health so that what reaches you is healthy.</p>
                <p>Whether you are buying for your family, a restaurant, an event or to start your own farm, you can place your order online and we will get it to you.</p>
                <div class="owner-card">
                    <span class="owner-avatar">E</span>
                    <div>
                        <strong>Mr Ezekiel Dickson</strong>
                        <small>Owner, Ezekiel Poultry</small>
                    </div>
                </div>
            </div>
            <div class="about-side">
                <div class="fact"><strong>Dodowa</strong><span>Where our farm is, Ghana</span></div>
                <div class="fact"><strong><?= count($categories) ?> categories</strong><span>Live birds, rabbits, eggs and more from our farm</span></div>
                <div class="fact"><strong>Online</strong><span>Order from home, pay by Paystack or on delivery</span></div>
            </div>
        </section>
        <section class="land-section" id="how">
            <div class="land-head">
                <span class="eyebrow">How it works</span>
                <h2>Ordering takes three steps</h2>
            </div>
            <ol class="steps">
                <li><span>1</span><h3>Choose</h3><p>Browse the animals and eggs we have in stock and add what you want to your cart.</p></li>
                <li><span>2</span><h3>Check out</h3><p>Create an account, enter your delivery address and pay online or on delivery.</p></li>
                <li><span>3</span><h3>Receive</h3><p>We prepare your order on the farm and bring it to you.</p></li>
            </ol>
        </section>
        <section class="land-section visit">
            <div>
                <span class="eyebrow">Find us</span>
                <h2>Visit the farm in Dodowa</h2>
                <p>Ezekiel Poultry, Dodowa, Ghana. Call us on <a href="tel:0549504944">0549504944</a>.</p>
            </div>
            <a class="button" href="<?= BASE_URL ?>views/all_products.php">Start shopping</a>
        </section>
<?php endif; ?>
<?php require ROOT_PATH . 'views/layout/footer.php'; ?>
