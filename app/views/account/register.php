<div class="page-banner">
    <div class="container">
        <p class="page-banner__crumbs"><a href="<?= base_url('/') ?>">Home</a> / Create Account</p>
        <h1 class="page-banner__title">Join the Atelier</h1>
    </div>
</div>

<section class="section section--tight">
    <div class="container">
        <div class="auth-wrap" data-reveal>
            <div style="text-align:center;margin-bottom:1.5rem"><?= icon('sparkle', 72) ?></div>
            <form action="<?= base_url('register') ?>" method="post" class="form-grid">
                <?= csrf_field() ?>
                <div class="field"><label>Full Name</label><input type="text" name="name" required autofocus></div>
                <div class="field"><label>Email</label><input type="email" name="email" required></div>
                <div class="field"><label>Phone (optional)</label><input type="text" name="phone"></div>
                <div class="field"><label>Password (min 6 characters)</label><input type="password" name="password" minlength="6" required></div>
                <button type="submit" class="btn btn--dark btn--block"><?= icon('check', 20) ?> Create Account</button>
            </form>
            <p style="text-align:center;margin-top:1.5rem;color:var(--ink-soft)">
                Already have an account? <a href="<?= base_url('login') ?>" style="color:var(--gold-deep);font-weight:500">Sign in</a>
            </p>
        </div>
    </div>
</section>
