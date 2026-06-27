<div class="page-banner">
    <div class="container">
        <p class="page-banner__crumbs"><a href="<?= base_url('/') ?>">Home</a> / Sign In</p>
        <h1 class="page-banner__title">Welcome Back</h1>
    </div>
</div>

<section class="section section--tight">
    <div class="container">
        <div class="auth-wrap" data-reveal>
            <div style="text-align:center;margin-bottom:1.5rem"><?= icon('user', 72) ?></div>
            <form action="<?= base_url('login') ?>" method="post" class="form-grid">
                <?= csrf_field() ?>
                <div class="field"><label>Email</label><input type="email" name="email" required autofocus></div>
                <div class="field"><label>Password</label><input type="password" name="password" required></div>
                <button type="submit" class="btn btn--dark btn--block"><?= icon('lock', 20) ?> Sign In</button>
            </form>
            <p style="text-align:center;margin-top:1.5rem;color:var(--ink-soft)">
                New here? <a href="<?= base_url('register') ?>" style="color:var(--gold-deep);font-weight:500">Create an account</a>
            </p>
            <p style="text-align:center;margin-top:.6rem;font-size:.82rem;color:var(--ink-soft)">
                Demo: jane@example.com / password
            </p>
        </div>
    </div>
</section>
