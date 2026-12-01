
<main class="delf-b2-page">
    <section class="delf-section delf-hero" aria-labelledby="delf-title">
        <div class="delf-container">
            <nav class="delf-breadcrumb" aria-label="Fil d'Ariane">
                <a href="/fr/">Accueil</a>
                <span aria-hidden="true">›</span>
                <span>Examens</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">DELF B2</span>
            </nav>
            <h1 id="delf-title">DELF B2 : le diplôme B2 qui n'expire jamais</h1>
            <p class="delf-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="delf-subhead">Le DELF B2 prouve votre niveau pour la naturalisation, à vie : nous vous préparons aux 4 épreuves, avec corrections détaillées.</p>
            <div class="delf-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="delf-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
            </div>
            <ul class="delf-facts" role="list">
                <?php $__currentLoopData = $facts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($fact); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>

    <section id="at-a-glance" class="delf-section" aria-labelledby="delf-overview-title">
        <div class="delf-container">
            <h2 id="delf-overview-title">Le DELF B2 en bref</h2>
            <p>Le DELF B2 (Diplôme d'études en langue française) est un diplôme délivré par le ministère de l'Éducation nationale, via France Éducation international. Il valide le niveau B2 sur 4 épreuves notées sur 25 points chacune. Il s'obtient avec 50 sur 100, sans aucune épreuve sous 5 sur 25. Il est valable à vie.</p>
            <table class="delf-overview" aria-labelledby="delf-overview-title">
                <tbody>
                    <?php $__currentLoopData = $glanceRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><th scope="row"><?php echo e($row[0]); ?></th><td><?php echo e($row[1]); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </section>

    <section id="why" class="delf-section" aria-labelledby="delf-why-title">
        <div class="delf-container">
            <h2 id="delf-why-title">Pourquoi le DELF B2 plutôt qu'un test ?</h2>
            <p>Le TCF IRN et le TEF IRN donnent une attestation valable 2 ans. Le DELF B2 est un diplôme : une fois obtenu, il ne s'arrête jamais de compter. Si votre dossier de naturalisation risque de prendre du temps, cette différence pèse lourd.</p>
            <p>La notation diffère aussi. Le TCF et le TEF donnent un niveau par compétence et un niveau global. Le DELF B2 se valide sur une note globale : un point fort peut compenser un point plus faible, tant qu'aucune épreuve ne descend sous 5 sur 25.</p>
            <p>En contrepartie, le DELF est plus long, et ses sessions ont lieu à dates fixes dans chaque centre. Il se prépare donc avec un calendrier.</p>
        </div>
    </section>

    <section id="sections" class="delf-section" aria-labelledby="delf-format-title">
        <div class="delf-container">
            <h2 id="delf-format-title">Les 4 épreuves du DELF B2</h2>
            <table class="delf-format" aria-labelledby="delf-format-title">
                <colgroup><col><col><col></colgroup>
                <thead><tr><th scope="col">Épreuve</th><th scope="col">Ce que vous faites</th><th scope="col">Note</th></tr></thead>
                <tbody>
                    <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><th scope="row"><?php echo e($section[1]); ?></th><td><?php echo e($section[2]); ?></td><td><?php echo e($section[3]); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            <p class="delf-table-note">Les 3 premières épreuves se passent ensemble, en 2 h 30. L'oral dure 20 minutes, après 30 minutes de préparation.</p>
        </div>
    </section>

    <section class="delf-section" aria-labelledby="delf-points-title">
        <div class="delf-container">
            <h2 id="delf-points-title">Où les candidats perdent des points au DELF B2</h2>
            <h3>La note éliminatoire</h3>
            <p>Avec 70 sur 100 au total mais 4 sur 25 en production écrite, vous n'avez pas le diplôme. Une seule épreuve négligée suffit.</p>
            <p><strong>Ce que nous faisons :</strong> nous repérons votre épreuve la plus fragile dès le premier cours, et nous la sécurisons en priorité.</p>
            <h3>Un texte qui ne prend pas position</h3>
            <p>Au B2, le correcteur attend une opinion claire, défendue avec des arguments et des exemples. Un texte qui présente « le pour et le contre » sans conclure risque de rester au B1.</p>
            <p><strong>Ce que nous faisons :</strong> un plan en 10 minutes — thèse, 2 arguments, 1 objection, 1 proposition — puis la rédaction.</p>
            <h3>Un oral lu, pas parlé</h3>
            <p>Avec 30 minutes de préparation, la tentation est d'écrire un texte et de le lire. L'examinateur, lui, évalue votre capacité à parler et à réagir.</p>
            <p><strong>Ce que nous faisons :</strong> des notes en mots-clés seulement, et des simulations où votre tuteur vous contredit, comme le fera l'examinateur.</p>
            <h3>Le débat après l'exposé</h3>
            <p>Après votre présentation, l'examinateur discute vos idées. Il peut les contester pour voir si vous savez défendre votre position. Ce n'est pas un piège : c'est l'épreuve.</p>
            <p><strong>Ce que nous faisons :</strong> des formules pour concéder, nuancer et maintenir votre avis, sans perdre le fil.</p>
        </div>
    </section>

    <section id="prepare" class="delf-section" aria-labelledby="delf-prepare-title">
        <div class="delf-container">
            <h2 id="delf-prepare-title">Notre préparation au DELF B2</h2>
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

    <section id="applications" class="delf-section" aria-labelledby="delf-applications-title">
        <div class="delf-container">
            <h2 id="delf-applications-title">Le DELF B2 pour quelle démarche ?</h2>
            <table class="delf-applications" aria-labelledby="delf-applications-title">
                <colgroup><col><col><col></colgroup>
                <thead><tr><th scope="col">Démarche</th><th scope="col">Niveau exigé</th><th scope="col">Le DELF B2 suffit ?</th></tr></thead>
                <tbody>
                    <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><th scope="row"><a href="<?php echo e($application[1]); ?>"><?php echo e($application[0]); ?></a></th><td><?php echo e($application[2]); ?></td><td><?php echo $application[3]; ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            <p class="delf-table-note">En France, la naturalisation par décret et la plupart des premières cartes de séjour demandent aussi l'<a href="<?php echo e($civicUrl); ?>">examen civique</a> depuis 2026. Vous hésitez avec un test ? <a href="<?php echo e($compareUrl); ?>">Comparez le TCF, le TEF et le DELF</a>.</p>
        </div>
    </section>

    <?php echo $__env->make('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'Questions fréquentes sur le DELF B2',
        'eyebrow' => 'VOS QUESTIONS, NOS RÉPONSES',
        'description' => 'Des réponses claires avant de passer à l’étape suivante.',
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
            'description' => "Votre premier cours mesure vos 4 épreuves face au B2 et fixe le plan jusqu'à la session. Vous choisissez le rythme : 2 ou 4 heures par semaine.",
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
            <p class="mt-3">Tous les niveaux : <a href="<?php echo e($delfUrl); ?>">le DELF, de A1 à B2</a>.</p>
            <p class="mt-6">Sources : <a href="<?php echo e($delfSource); ?>" target="_blank" rel="noopener">France Éducation international – DELF B2</a> · <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/F2213" target="_blank" rel="noopener">Service-public.fr – naturalisation</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/delf-b2-fr.blade.php ENDPATH**/ ?>