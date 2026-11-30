
<main class="residence-permit-spec">
    <section class="goal-section goal-hero" aria-labelledby="permit-title">
        <div class="goal-container">
            <nav class="goal-breadcrumb" aria-label="Fil d'Ariane">
                <a href="/fr/">Accueil</a>
                <span aria-hidden="true">›</span>
                <span>France</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">Titre de séjour</span>
            </nav>
            <h1 id="permit-title">Titre de séjour : atteignez l'A2 ou le B1 exigé</h1>
            <p class="goal-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="goal-subhead">Depuis le 1er janvier 2026, la plupart des premières cartes pluriannuelles demandent l'A2 et la carte de résident le B1. Nous vous préparons au niveau de votre carte.</p>
            <div class="goal-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="goal-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
            </div>
            <ul class="goal-facts" role="list">
                <?php $__currentLoopData = $facts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($fact); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>

    <section id="niveaux" class="goal-section" aria-labelledby="permit-levels-title">
        <div class="goal-container">
            <h2 id="permit-levels-title">Quel niveau de français pour un titre de séjour en 2026 ?</h2>
            <p>Depuis le 1er janvier 2026, une première carte de séjour pluriannuelle exige le niveau A2. La carte de résident exige le B1. Ces règles concernent les ressortissants non européens de moins de 65 ans. Toutes les cartes ne sont pas concernées : pour une première carte pluriannuelle, les exclusions comprennent les titres hors contrat d'intégration républicaine (CIR), la protection subsidiaire et le statut d'apatride. Les cartes de résident suivent des règles différentes selon leur catégorie. Vérifiez la catégorie de votre carte sur service-public.fr. Pour la plupart des premières demandes, un examen civique s'ajoute aussi, sauf si vous avez plus de 65 ans.</p>
            <div class="goal-table-scroll" tabindex="0" role="region" aria-labelledby="permit-levels-title">
                <table class="goal-levels" aria-labelledby="permit-levels-title">
                    <colgroup><col><col><col></colgroup>
                    <thead><tr><th scope="col">Titre</th><th scope="col">Niveau exigé</th><th scope="col">Avant 2026</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Carte de séjour pluriannuelle (première demande)</th><td>A2</td><td>Pas de niveau exigé</td></tr>
                        <tr><th scope="row">Carte de résident (10 ans)</th><td>B1</td><td>A2</td></tr>
                        <tr><th scope="row"><a href="/fr/test-francais-naturalisation/">Naturalisation</a> (pour comparaison)</th><td>B2</td><td>B1</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="carte-pluriannuelle" class="goal-section" aria-labelledby="permit-a2-title">
        <div class="goal-container">
            <h2 id="permit-a2-title">Carte de séjour pluriannuelle : le niveau A2</h2>
            <p>L'A2 correspond à un français de survie solide. Vous comprenez des phrases simples sur des sujets familiers, vous vous présentez, vous faites vos courses, vous décrivez votre quotidien.</p>
            <p>C'est le premier palier. Pour beaucoup, c'est aussi le plus rapide à atteindre avec un travail régulier. Le <a href="/fr/delf-a2/">DELF A2</a>, le <a href="/fr/tcf-irn/">TCF IRN</a> ou le <a href="/fr/tef-irn/">TEF IRN</a> permettent de le prouver.</p>
        </div>
    </section>

    <section id="carte-de-resident" class="goal-section" aria-labelledby="permit-b1-title">
        <div class="goal-container">
            <h2 id="permit-b1-title">Carte de résident : le niveau B1</h2>
            <p>Le B1 change de dimension. Vous suivez une conversation claire, vous racontez une expérience, vous donnez votre avis et vous le justifiez. Vous vous débrouillez seul dans la plupart des situations de la vie courante.</p>
            <p>Passer de l'A2 au B1, c'est passer de « se faire comprendre » à « tenir une vraie conversation ». Le <a href="/fr/delf-b1/">DELF B1</a>, le <a href="/fr/tcf-irn/">TCF IRN</a> ou le <a href="/fr/tef-irn/">TEF IRN</a> permettent de le prouver.</p>
        </div>
    </section>

    <section class="goal-section" aria-labelledby="permit-real-life-title">
        <div class="goal-container">
            <h2 id="permit-real-life-title">A2 et B1, concrètement</h2>
            <div class="goal-table-scroll" tabindex="0" role="region" aria-labelledby="permit-real-life-title">
                <table class="goal-situations" aria-labelledby="permit-real-life-title">
                    <colgroup><col><col><col></colgroup>
                    <thead><tr><th scope="col">Situation</th><th scope="col">Au niveau A2, vous…</th><th scope="col">Au niveau B1, vous…</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $situations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><th scope="row"><?php echo e($row[0]); ?></th><td><?php echo e($row[1]); ?></td><td><?php echo e($row[2]); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="preuves" class="goal-section" aria-labelledby="permit-proof-title">
        <div class="goal-container">
            <h2 id="permit-proof-title">Quelles preuves sont acceptées ?</h2>
            <p>Le niveau ne se déclare pas, il se prouve. La préfecture accepte une attestation de test ou un diplôme français. Les diplômes délivrés par les autorités d'un autre pays ne sont pas acceptés, même si ce pays est francophone.</p>
            <div class="goal-table-scroll" tabindex="0" role="region" aria-labelledby="permit-proof-title">
                <table class="goal-proof" aria-labelledby="permit-proof-title">
                    <colgroup><col><col></colgroup>
                    <thead><tr><th scope="col">Preuve</th><th scope="col">Validité</th></tr></thead>
                    <tbody>
                        <tr><th scope="row"><a href="/fr/tcf-irn/">TCF IRN</a> ou <a href="/fr/tef-irn/">TEF IRN</a></th><td>2 ans</td></tr>
                        <tr><th scope="row"><a href="/fr/delf/">DELF</a> ou DALF (A2, B1, B2…)</th><td>À vie</td></tr>
                        <tr><th scope="row">DUEF, DFP, DCL</th><td>Diplômes, sans date limite</td></tr>
                        <tr><th scope="row">Diplôme français : CAP, BEP, brevet, CFG, ou certification de niveau 3 et plus</th><td>Diplômes, sans date limite</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="goal-table-note">Vous hésitez entre test et diplôme ? <a href="/fr/tcf-tef-ou-delf/">Comparez le TCF, le TEF et le DELF</a>.</p>
        </div>
    </section>

    <section class="goal-section" aria-labelledby="permit-civic-title">
        <div class="goal-container">
            <h2 id="permit-civic-title">Le test de langue ne suffit plus : l'examen civique</h2>
            <p>Pour la plupart des premières cartes pluriannuelles et des premières cartes de résident, vous devez aussi réussir l'examen civique : 40 questions en français, 45 minutes, 32 bonnes réponses. Votre niveau de lecture compte donc 2 fois. Sa préparation est incluse dans nos cours, sans supplément. <a href="/fr/examen-civique/">Tout savoir sur l'examen civique</a>.</p>
        </div>
    </section>

    <section id="preparation" class="goal-section" aria-labelledby="permit-prepare-title">
        <div class="goal-container">
            <h2 id="permit-prepare-title">Notre préparation</h2>
            <ol class="goal-steps">
                <?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><strong><?php echo e($step[1]); ?>.</strong> <?php echo e($step[2]); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
            <div class="goal-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="goal-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
            </div>
        </div>
    </section>

    <?php echo $__env->make('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'Questions fréquentes',
        'eyebrow' => 'VOS QUESTIONS, NOS RÉPONSES',
        'description' => "Des réponses claires avant de passer à l'étape suivante.",
        'contactText' => 'Une autre question ?',
        'contactUrl' => '/fr/contact/',
        'faqs' => $faqs,
        'questionHeading' => true,
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section id="enroll" class="py-16 sm:py-20 bg-white">
        <?php echo $__env->make('partials.cta-banner', [
            'sectionClass' => '',
            'eyebrow' => 'NOUS VOUS ACCOMPAGNONS',
            'title' => "Votre niveau. Le niveau exigé.<br class='hidden sm:inline'> Nous comblons l'écart.",
            'description' => 'Votre premier cours situe votre niveau face à celui de votre carte. Vous choisissez le rythme : 2 ou 4 heures par semaine.',
            'primaryButtonText' => "S'inscrire",
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Contactez-nous',
            'secondaryButtonUrl' => '/fr/contact/',
            'helperText' => 'Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus',
            'referralNote' => null,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="goal-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Vous venez à deux ? 50 € de remise par mois, pour vous et pour votre ami. <a href="/fr/contact/#parrainage" class="font-semibold text-[#0055A4]">Contactez-nous</a></p>
            <p class="goal-sources">Sources : <a href="<?php echo e($spCards); ?>" target="_blank" rel="noopener">Service-public.fr – carte de résident et carte pluriannuelle : justifier de votre connaissance du français</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/french-residence-permit-language-fr.blade.php ENDPATH**/ ?>