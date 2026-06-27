<div class="admin-login">
    <div class="admin-login__card">
        <div class="admin-login__brand">
            <?= icon('lock', 64) ?>
            <h2 style="margin:.6rem 0 0">Xclusive <span style="color:var(--gold-deep)">Admin</span></h2>
            <p class="muted" style="margin:.2rem 0 0;font-size:.85rem">Sign in to manage your store</p>
        </div>
        <?php if ($msg = flash('error')): ?>
            <div class="admin-flash admin-flash--err" style="margin:0 0 1rem"><?= icon('warning', 20) ?> <?= e($msg) ?></div>
        <?php endif; ?>
        <form action="<?= base_url('admin/login') ?>" method="post" class="form-grid">
            <?= csrf_field() ?>
            <div class="field"><label>Email</label><input type="email" name="email" required autofocus></div>
            <div class="field"><label>Password</label><input type="password" name="password" required></div>
            <button type="submit" class="btn btn--gold" style="justify-content:center"><?= icon('arrow-right', 20) ?> Sign In</button>
        </form>
        <p class="muted" style="text-align:center;margin-top:1.2rem;font-size:.82rem">Demo: admin@xclusive.test / admin123</p>
    </div>
</div>
