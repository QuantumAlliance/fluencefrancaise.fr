
<main class="delf-a2-page">
    <section class="delf-section delf-hero" aria-labelledby="delf-title">
        <div class="delf-container">
            <nav class="delf-breadcrumb" aria-label="Fil d'Ariane">
                <a href="/fr/">Accueil</a>
                <span aria-hidden="true">›</span>
                <span>Examens</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">DELF A2</span>
            </nav>
            <h1 id="delf-title">DELF A2 : validez l'A2 pour votre carte de séjour</h1>
            <p class="delf-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="delf-subhead">Depuis 2026, la carte pluriannuelle exige l'A2 : le DELF A2 le prouve à vie, et nous vous y préparons en direct.</p>
            <div class="delf-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="delf-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
            </div>
            <ul class="delf-facts" role="list">
                <?php $__currentLoopData = $facts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($fact[1]); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>

    <section id="at-a-glance" class="delf-section" aria-labelledby="delf-overview-title">
        <div class="delf-container">
            <h2 id="delf-overview-title">Le DELF A2 en bref</h2>
            <p>Le DELF A2 est un diplôme officiel du ministère de l'Éducation nationale. Il certifie un français élémentaire solide : vous vous débrouillez dans les situations simples du quotidien. Il compte 4 épreuves notées sur 25. Il s'obtient avec 50 sur 100, sans épreuve sous 5 sur 25, et il est valable à vie.</p>
            <table class="delf-overview" aria-labelledby="delf-overview-title">
                <tbody>
                    <?php $__currentLoopData = $glanceRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><th scope="row"><?php echo e($row[0]); ?></th><td><?php echo e($row[1]); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </section>

    <section id="sections" class="delf-section" aria-labelledby="delf-format-title">
        <div class="delf-container">
            <h2 id="delf-format-title">Les 4 épreuves du DELF A2</h2>
            <table class="delf-format" aria-labelledby="delf-format-title">
                <colgroup><col><col><col></colgroup>
                <thead><tr><th scope="col">Épreuve</th><th scope="col">Ce que vous faites</th><th scope="col">Note</th></tr></thead>
                <tbody>
                    <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><th scope="row"><?php echo e($section[0]); ?></th><td><?php echo e($section[1]); ?></td><td><?php echo e($section[2]); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            <p class="delf-table-note">Les 3 premières épreuves se passent ensemble, en 1 h 40 environ. L'oral dure 6 à 8 minutes, après 10 minutes de préparation.</p>
        </div>
    </section>

    <section id="why" class="delf-section" aria-labelledby="delf-why-title">
        <div class="delf-container">
            <h2 id="delf-why-title">Pourquoi le DELF A2 pour votre carte pluriannuelle ?</h2>
            <p>Depuis le 1er janvier 2026, une première <a href="<?php echo e($permitUrl); ?>">carte de séjour pluriannuelle</a> exige l'A2. Le <a href="<?php echo e($tcfUrl); ?>">TCF IRN</a> et le <a href="<?php echo e($tefUrl); ?>">TEF IRN</a> le prouvent aussi, mais pour 2 ans seulement. Le DELF A2, lui, ne s'arrête jamais de compter.</p>
            <p>Et l'A2 n'est souvent qu'une étape. Si vous visez ensuite la <a href="<?php echo e($residentUrl); ?>">carte de résident</a> (B1), le <a href="<?php echo e($delfB1Url); ?>">DELF B1</a> sera la marche suivante.</p>
        </div>
    </section>

    <section class="delf-section" aria-labelledby="delf-points-title">
        <div class="delf-container">
            <h2 id="delf-points-title">Où les candidats perdent des points au DELF A2</h2>
            <?php $__currentLoopData = $traps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trap): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <h3><?php echo e($trap['title']); ?></h3>
                <p><?php echo e($trap['body']); ?></p>
                <p><strong>Ce que nous faisons :</strong> <?php echo e(lcfirst($trap['fix'])); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <section id="prepare" class="delf-section" aria-labelledby="delf-prepare-title">
        <div class="delf-container">
            <h2 id="delf-prepare-title">Notre préparation au DELF A2</h2>
            <ol class="delf-steps">
                <?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><strong><?php echo e($step[1]); ?>.</strong> <?php echo e($step[2]); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
            <div class="delf-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="delf-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
            </div>
        </div>
    </section>

    <?php echo $__env->make('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'Questions fréquentes sur le DELF A2',
        'eyebrow' => 'VOS QUESTIONS, NOS RÉPONSES',
        'description' => "Des réponses claires avant de passer à l'étape suivante.",
        'contactText' => 'Une autre question ?',
        'contactUrl' => $contactUrl,
        'faqs' => $faqs,
        'questionHeading' => true,
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section id="enroll" class="py-16 sm:py-20 bg-white">
        <?php echo $__env->make('partials.cta-banner', [
            'sectionClass' => '',
            'eyebrow' => 'NOUS VOUS ACCOMPAGNONS',
            'title' => "Votre niveau. Le niveau exigé.<br class='hidden sm:inline'> Nous comblons l'écart.",
            'description' => "Votre premier cours mesure vos 4 épreuves face à l'A2 et fixe le plan jusqu'à la session. Vous choisissez le rythme : 2 ou 4 heures par semaine.",
            'primaryButtonText' => "S'inscrire",
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Contactez-nous',
            'secondaryButtonUrl' => $contactUrl,
            'helperText' => 'Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus',
            'referralNote' => null,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="delf-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Vous venez à deux ? 50 € de remise par mois, pour vous et pour votre ami. <a href="<?php echo e($referralUrl); ?>" class="font-semibold text-[#0055A4]">Contactez-nous</a></p>
            <p class="mt-3">Tous les niveaux : <a href="<?php echo e($delfLevelsUrl); ?>">le DELF, de A1 à B2</a>.</p>
            <p class="mt-6">Sources : <a href="<?php echo e($delfSource); ?>" target="_blank" rel="noopener">France Éducation international – DELF A2</a> · <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/N110" target="_blank" rel="noopener">Service-public.fr – cartes de séjour</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/delf-a2-fr.blade.php ENDPATH**/ ?>