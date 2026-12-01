
<main class="fide-exam-page">
    <section class="fide-section fide-hero" aria-labelledby="fide-title">
        <div class="fide-container">
            <nav class="fide-breadcrumb" aria-label="Fil d'Ariane">
                <a href="/fr/">Accueil</a>
                <span aria-hidden="true">›</span>
                <span>Suisse</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">Test fide</span>
            </nav>
            <h1 id="fide-title">Test fide : atteignez le niveau exigé pour votre permis</h1>
            <p class="fide-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="fide-subhead">Le test fide évalue votre français de tous les jours en Suisse : nous vous préparons au niveau exact de votre permis.</p>
            <div class="fide-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="fide-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
            </div>
            <ul class="fide-facts" role="list">
                <?php $__currentLoopData = $facts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($fact); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>

    <section class="fide-section" aria-labelledby="fide-overview-title">
        <div class="fide-container">
            <h2 id="fide-overview-title">Le test fide en bref</h2>
            <p>Le test fide est le test de langue conçu pour les démarches de migration en Suisse : permis de séjour et naturalisation. Il comprend une partie orale de 40 minutes et une partie écrite de 60 minutes. Il évalue les niveaux A1, A2 et B1, à travers des situations de la vie quotidienne en Suisse.</p>
            <table class="fide-overview" aria-labelledby="fide-overview-title">
                <tbody>
                    <?php $__currentLoopData = $glance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><th scope="row"><?php echo e($label); ?></th><td><?php echo e($value); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="fide-section" aria-labelledby="fide-levels-title">
        <div class="fide-container">
            <h2 id="fide-levels-title">Quel niveau fide pour votre permis ?</h2>
            <p>Tout dépend de votre démarche. Le niveau se mesure dans la langue nationale parlée là où vous habitez : en Suisse romande, le français. Pour la naturalisation, le minimum fédéral est B1 à l'oral et A2 à l'écrit, et certains cantons demandent davantage.</p>
            <div class="fide-table-scroll" tabindex="0" role="region" aria-labelledby="fide-levels-title">
                <table class="fide-levels" aria-labelledby="fide-levels-title">
                    <colgroup><col><col><col></colgroup>
                    <thead><tr><th scope="col">Démarche</th><th scope="col">Oral</th><th scope="col">Écrit</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Permis B (certains cas)</th><td>A1</td><td>—</td></tr>
                        <tr><th scope="row"><a href="<?php echo e($cPermitUrl); ?>">Permis C ordinaire</a></th><td>A2</td><td>A1</td></tr>
                        <tr><th scope="row"><a href="<?php echo e($cPermitUrl); ?>">Permis C anticipé</a> (après 5 ans)</th><td>B1</td><td>A1</td></tr>
                        <tr><th scope="row"><a href="<?php echo e($citizenshipUrl); ?>">Naturalisation</a></th><td>B1</td><td>A2 (minimum fédéral)</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="fide-table-note">Regardez l'écart entre les 2 colonnes. Pour le permis C, l'oral est plus exigeant que l'écrit. C'est souvent là que la préparation doit porter en premier.</p>
        </div>
    </section>

    <section class="fide-section" aria-labelledby="fide-format-title">
        <div class="fide-container">
            <h2 id="fide-format-title">Le format du test fide</h2>
            <div class="fide-table-scroll" tabindex="0" role="region" aria-labelledby="fide-format-title">
                <table class="fide-format" aria-labelledby="fide-format-title">
                    <colgroup><col><col><col></colgroup>
                    <thead><tr><th scope="col">Partie</th><th scope="col">Ce que vous faites</th><th scope="col">Durée</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Oral « Parler et comprendre »</th><td>Vous échangez avec un examinateur et vous comprenez des situations du quotidien</td><td>40 min</td></tr>
                        <tr><th scope="row">Écrit « Lire et écrire »</th><td>Vous lisez des documents et vous rédigez des textes courts liés à la vie en Suisse</td><td>60 min</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="fide-table-note">Les situations viennent de votre vie réelle : le travail, le cabinet médical, la commune. Vous pouvez passer les 2 parties ensemble ou séparément. Si votre dossier ne demande qu'un niveau oral, l'oral seul peut suffire.</p>
        </div>
    </section>

    <section class="fide-section" aria-labelledby="fide-points-title">
        <div class="fide-container">
            <h2 id="fide-points-title">Où les candidats perdent des points au test fide</h2>
            <h3 id="fide-vocabulary-title">Le français des manuels n'est pas celui de Suisse romande</h3>
            <p>Le test se déroule dans un décor suisse. Or beaucoup de méthodes enseignent le français de France. 7 exemples qui piègent les candidats :</p>
            <div class="fide-table-scroll" tabindex="0" role="region" aria-labelledby="fide-vocabulary-title">
                <table class="fide-vocabulary" aria-labelledby="fide-vocabulary-title">
                    <thead><tr><th scope="col">En Suisse romande</th><th scope="col">En France</th><th scope="col">Sens</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $vocab; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$swiss, $france, $meaning]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><th scope="row"><?php echo e($swiss); ?></th><td><?php echo e($france); ?></td><td><?php echo e($meaning); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <p class="fide-table-note">Un rendez-vous « pour le dîner » n'est pas le soir. Ce genre de détail fait perdre une réponse.</p>
            <p><strong>Ce que nous faisons :</strong> des mises en situation suisses, avec le vocabulaire de la région où vous vivez.</p>
            <h3>La peur de demander de répéter</h3>
            <p>À l'oral, beaucoup de candidats se taisent plutôt que d'avouer qu'ils n'ont pas compris. Pourtant, demander une précision fait partie de la communication. « Pardon, vous pouvez répéter ? » vaut mieux qu'un silence.</p>
            <p><strong>Ce que nous faisons :</strong> nous entraînons les phrases qui gardent l'échange ouvert, jusqu'à ce qu'elles sortent sans réfléchir.</p>
            <h3>Vouloir écrire trop compliqué</h3>
            <p>Au niveau A1 ou A2, un message simple qui répond à toute la consigne vaut plus qu'une phrase ambitieuse pleine d'erreurs. La consigne d'abord, le style ensuite.</p>
            <p><strong>Ce que nous faisons :</strong> des modèles de messages pour les situations courantes — excuser une absence, déplacer un rendez-vous, répondre à la régie.</p>
            <h3>Préparer le mauvais niveau</h3>
            <p>Préparer le B1 alors que votre permis demande l'A2, ce sont des mois en trop. Viser l'A2 alors que votre canton exige le B1, c'est un refus.</p>
            <p><strong>Ce que nous faisons :</strong> nous vérifions d'abord le niveau exigé pour votre démarche, puis nous construisons le plan.</p>
        </div>
    </section>

    <section class="fide-section" aria-labelledby="fide-locations-title">
        <div class="fide-container">
            <h2 id="fide-locations-title">Préparer le test fide à Genève, Lausanne, Fribourg, Neuchâtel ou Sion</h2>
            <p>Nos cours se suivent en ligne, en direct. Vous vous préparez depuis chez vous, où que vous viviez en Suisse romande, aux horaires qui vous conviennent. Le test, lui, se passe dans un centre d'examen fide : la liste des centres et des dates est sur <a href="<?php echo e($fideSource); ?>" target="_blank" rel="noopener">fide-service.ch</a>.</p>
        </div>
    </section>

    <section class="fide-section" aria-labelledby="fide-prepare-title">
        <div class="fide-container">
            <h2 id="fide-prepare-title">Notre préparation au test fide</h2>
            <ol class="fide-steps">
                <?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><strong><?php echo e($step[1]); ?>.</strong> <?php echo e($step[2]); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
            <div class="fide-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="fide-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
            </div>
        </div>
    </section>

    <?php echo $__env->make('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'Questions fréquentes sur le test fide',
        'eyebrow' => 'VOS QUESTIONS, NOS RÉPONSES',
        'description' => 'Des réponses claires avant de passer à l’étape suivante.',
        'contactText' => 'Une autre question ?',
        'contactUrl' => $contactUrl,
        'faqs' => $faqs,
        'questionHeading' => true,
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section class="py-16 sm:py-20 bg-white" id="fide-enroll">
        <?php echo $__env->make('partials.cta-banner', [
            'sectionClass' => '',
            'eyebrow' => 'NOUS VOUS ACCOMPAGNONS',
            'title' => "Votre niveau. Le niveau exigé.<br class='hidden sm:inline'> Nous comblons l'écart.",
            'description' => 'Votre premier cours mesure votre oral et votre écrit face au niveau de votre permis. Vous choisissez le rythme : 2 ou 4 heures par semaine.',
            'primaryButtonText' => "S'inscrire",
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Contactez-nous',
            'secondaryButtonUrl' => $contactUrl,
            'helperText' => 'Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus',
            'referralNote' => null,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="fide-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Vous venez à deux ? 50 € de remise par mois, pour vous et pour votre ami. <a href="<?php echo e($referralUrl); ?>" class="font-semibold text-[#0055A4]">Contactez-nous</a></p>
            <p class="mt-6">Sources : <a href="<?php echo e($fideSource); ?>" target="_blank" rel="noopener">fide – test fide</a> · <a href="<?php echo e($richmondSource); ?>" target="_blank" rel="noopener">Richmond Chambers – niveaux de langue pour le permis C</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/fide-test-fr.blade.php ENDPATH**/ ?>