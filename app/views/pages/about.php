<div class="page-banner">
    <div class="container">
        <p class="page-banner__crumbs"><a href="<?= base_url('/') ?>">Home</a> / <?= e($heading) ?></p>
        <h1 class="page-banner__title"><?= e($heading) ?></h1>
    </div>
</div>

<section class="section">
    <div class="container split">
        <div class="split__media" data-reveal>
            <img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=1100&q=80" alt="Atelier">
        </div>
        <div data-reveal data-delay="1">
            <p class="section-head__eyebrow">Est. 2014</p>
            <h2 class="split__title">A house built on craft</h2>
            <p style="color:var(--ink-soft);margin:1.2rem 0">Xclusive Couture began in a small atelier with a single belief: that beautiful clothing should be made slowly, by people who care. Today we still design in limited runs, working with artisans who treat every seam as a signature.</p>
            <p style="color:var(--ink-soft)">From the first sketch to the final stitch, every piece is considered, intentional and made to be worn for years - never seasons.</p>
        </div>
    </div>
</section>

<section class="section section--tight" style="background:var(--bg-2)">
    <div class="container values">
        <?php foreach ([
            ['leaf','Responsible Fabrics','Natural and certified materials, sourced with care.'],
            ['sparkle','Hand Finishing','Details completed by master tailors, never machines alone.'],
            ['gift','Limited Runs','Small collections so each piece stays special.'],
            ['heart','Made to Last','Timeless design built to outlive trends.'],
        ] as $i => $v): ?>
            <div class="value-card" data-reveal data-delay="<?= $i + 1 ?>">
                <?= icon($v[0], 64) ?>
                <h4><?= e($v[1]) ?></h4>
                <p><?= e($v[2]) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section" style="text-align:center">
    <div class="container" data-reveal>
        <h2 class="section-head__title">Step into the collection</h2>
        <p style="color:var(--ink-soft);margin:1rem 0 2rem">Discover pieces designed to move with you.</p>
        <a href="<?= base_url('shop') ?>" class="btn btn--dark">Shop Now</a>
    </div>
</section>
