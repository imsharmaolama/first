<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col footer-col--brand" data-reveal>
            <a href="<?= base_url('/') ?>" class="brand brand--light">
                <span class="brand__name">Xclusive</span>
                <span class="brand__sub">Couture</span>
            </a>
            <p class="footer-col__about">Hand-crafted couture designed to move with you. Made in limited runs, ethically and beautifully.</p>
            <div class="footer-social">
                <a href="<?= e(Setting::get('instagram', '#')) ?>" class="icon-btn" aria-label="Instagram"><?= icon('camera', 30) ?></a>
                <a href="#" class="icon-btn" aria-label="Mail"><?= icon('mail', 30) ?></a>
                <a href="#" class="icon-btn" aria-label="Heart"><?= icon('heart', 30) ?></a>
            </div>
        </div>

        <div class="footer-col" data-reveal>
            <h4 class="footer-col__title">Shop</h4>
            <?php foreach (Category::all() as $cat): ?>
                <a href="<?= base_url('collection/' . e($cat['slug'])) ?>" class="footer-col__link"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="footer-col" data-reveal>
            <h4 class="footer-col__title">Company</h4>
            <a href="<?= base_url('page/about') ?>" class="footer-col__link">About Us</a>
            <a href="<?= base_url('page/contact') ?>" class="footer-col__link">Contact</a>
            <a href="<?= base_url('page/shipping') ?>" class="footer-col__link">Shipping &amp; Returns</a>
            <a href="<?= base_url('page/privacy') ?>" class="footer-col__link">Privacy Policy</a>
        </div>

        <div class="footer-col footer-col--news" data-reveal>
            <h4 class="footer-col__title">Join the Atelier</h4>
            <p class="footer-col__about">Be first to receive new collections and private sale invitations.</p>
            <form action="<?= base_url('newsletter') ?>" method="post" class="news-form">
                <?= csrf_field() ?>
                <input type="email" name="email" placeholder="Your email address" required>
                <button type="submit" class="btn btn--gold"><?= icon('send', 22) ?></button>
            </form>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom__inner">
            <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. All rights reserved.</p>
            <div class="footer-pay">
                <?= icon('credit-card', 30) ?>
                <?= icon('wallet', 30) ?>
                <?= icon('lock', 30) ?>
            </div>
        </div>
    </div>
</footer>

<a href="#top" class="back-to-top" id="backToTop" aria-label="Back to top"><?= icon('arrow-up', 28) ?></a>
