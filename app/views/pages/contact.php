<div class="page-banner">
    <div class="container">
        <p class="page-banner__crumbs"><a href="<?= base_url('/') ?>">Home</a> / <?= e($heading) ?></p>
        <h1 class="page-banner__title"><?= e($heading) ?></h1>
    </div>
</div>

<section class="section section--tight">
    <div class="container split" style="align-items:start">
        <div data-reveal>
            <h2 style="font-size:2rem">We'd love to hear from you</h2>
            <p style="color:var(--ink-soft);margin:1rem 0 2rem">Questions about sizing, an order, or a private appointment? Our stylists reply within 24 hours.</p>
            <div class="pd-meta">
                <span><?= icon('mail', 30) ?> <?= e(Setting::get('store_email', 'hello@xclusivecouture.com')) ?></span>
                <span><?= icon('bell', 30) ?> <?= e(Setting::get('store_phone', '+1 (555) 200-1900')) ?></span>
                <span><?= icon('home', 30) ?> <?= e(Setting::get('store_address', '24 Atelier Lane, New York')) ?></span>
            </div>
        </div>

        <div class="auth-wrap" style="margin:0" data-reveal data-delay="1">
            <form action="<?= base_url('contact') ?>" method="post" class="form-grid">
                <?= csrf_field() ?>
                <div class="field"><label>Name *</label><input type="text" name="name" required></div>
                <div class="field"><label>Email *</label><input type="email" name="email" required></div>
                <div class="field"><label>Subject</label><input type="text" name="subject"></div>
                <div class="field"><label>Message *</label><textarea name="body" rows="5" required></textarea></div>
                <button type="submit" class="btn btn--dark btn--block"><?= icon('send', 22) ?> Send Message</button>
            </form>
        </div>
    </div>
</section>
