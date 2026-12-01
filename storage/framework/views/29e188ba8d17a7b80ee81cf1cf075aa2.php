
<main class="c-permit-spec">
    <section class="goal-section goal-hero" aria-labelledby="c-permit-title">
        <div class="goal-container">
            <nav class="goal-breadcrumb" aria-label="Fil d'Ariane">
                <a href="/fr/">Accueil</a>
                <span aria-hidden="true">›</span>
                <span>Suisse</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">Permis C</span>
            </nav>
            <h1 id="c-permit-title">Permis C : atteignez le niveau de français exigé</h1>
            <p class="goal-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="goal-subhead">Pour le permis C, la langue est la condition que vous maîtrisez le plus : nous vous préparons au niveau exact, à l'oral comme à l'écrit.</p>
            <div class="goal-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="goal-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
            </div>
            <ul class="goal-facts" role="list">
                <li>Préparation au test fide et au DELF</li>
                <li>Mises en situation suisses</li>
                <li>En ligne, partout en Suisse romande</li>
            </ul>
        </div>
    </section>

    <section id="levels" class="goal-section" aria-labelledby="c-permit-levels-title">
        <div class="goal-container">
            <h2 id="c-permit-levels-title">Quel niveau de français pour le permis C ?</h2>
            <p>Pour un permis C ordinaire, il faut le niveau A2 à l'oral et A1 à l'écrit. Pour un permis C anticipé, après 5 ans, il faut le B1 à l'oral et l'A1 à l'écrit. Le niveau se mesure dans la langue nationale de votre lieu de résidence : en Suisse romande, le français.</p>
            <div class="goal-table-scroll" tabindex="0" role="region" aria-labelledby="c-permit-levels-title">
                <table class="goal-levels" aria-labelledby="c-permit-levels-title">
                    <colgroup><col><col><col></colgroup>
                    <thead><tr><th scope="col">Permis C</th><th scope="col">Oral</th><th scope="col">Écrit</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><th scope="row"><?php echo e($row[0]); ?></th><td><?php echo e($row[1]); ?></td><td><?php echo e($row[2]); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <p class="goal-table-note">Regardez la colonne de gauche. Dans les 2 cas, l'oral est plus exigeant que l'écrit. Et pour le permis anticipé, l'écart passe de A2 à B1 : c'est souvent lui qui décide si vous gagnez des années.</p>
        </div>
    </section>

    <section id="glance" class="goal-section" aria-labelledby="c-permit-glance-title">
        <div class="goal-container">
            <h2 id="c-permit-glance-title">Le permis C en bref</h2>
            <p>Le permis C est le permis d'établissement. Contrairement au permis B, il n'est pas lié à un but de séjour précis et vous donne plus de stabilité en Suisse. Il est aussi une étape vers la <a href="/fr/naturalisation-suisse/">naturalisation suisse</a>, qui le demande pour la naturalisation ordinaire.</p>
            <p>Pour l'obtenir, le canton vérifie votre durée de séjour et votre intégration. La loi retient 4 critères d'intégration :</p>
            <ul class="goal-bullets">
                <?php $__currentLoopData = $criteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $criterion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($criterion); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <p>La durée de séjour exigée dépend de votre nationalité et de votre situation. Pour votre cas, renseignez-vous auprès de l'office des migrations de votre canton.</p>
        </div>
    </section>

    <section id="early" class="goal-section" aria-labelledby="c-permit-early-title">
        <div class="goal-container">
            <h2 id="c-permit-early-title">Permis C anticipé : l'oral fait la différence</h2>
            <p>Le permis C anticipé peut permettre de demander l'établissement après 5 ans de séjour admissible, si vous êtes éligible et que votre intégration est réussie. La condition de langue monte alors au B1 à l'oral et reste à l'A1 à l'écrit.</p>
            <p>Le B1, c'est raconter, expliquer, donner son avis et le défendre simplement. L'A2, c'est se faire comprendre dans des situations connues. Entre les 2, il y a un vrai travail, mais la hausse porte sur l'oral ; le niveau A1 à l'écrit reste exigé.</p>
        </div>
    </section>

    <section id="proof" class="goal-section" aria-labelledby="c-permit-proof-title">
        <div class="goal-container">
            <h2 id="c-permit-proof-title">Comment prouver votre niveau ?</h2>
            <div class="goal-table-scroll" tabindex="0" role="region" aria-labelledby="c-permit-proof-title">
                <table class="goal-proof" aria-labelledby="c-permit-proof-title">
                    <colgroup><col><col></colgroup>
                    <thead><tr><th scope="col">Preuve</th><th scope="col">À savoir</th></tr></thead>
                    <tbody>
                        <tr><th scope="row"><a href="/fr/test-fide/">Test fide</a></th><td>Le passeport des langues indique votre niveau à l'oral et à l'écrit</td></tr>
                        <tr><th scope="row"><a href="/fr/delf/">DELF</a> ou DALF (<a href="/fr/delf-b1/">B1</a> …)</th><td>Diplôme sans date limite</td></tr>
                        <tr><th scope="row">Langue maternelle</th><td>Si votre langue maternelle est le français</td></tr>
                        <tr><th scope="row">Scolarité</th><td>Au moins 3 ans de scolarité obligatoire en français, ou une formation secondaire II ou supérieure en français</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="goal-table-note">Avant de réserver un test, vérifiez auprès de votre canton la liste des certificats reconnus. Elle est mise à jour régulièrement.</p>
        </div>
    </section>

    <section id="prepare" class="goal-section" aria-labelledby="c-permit-prepare-title">
        <div class="goal-container">
            <h2 id="c-permit-prepare-title">Notre préparation</h2>
            <ol class="goal-steps">
                <li><strong>Le bon niveau dès le départ.</strong> Permis C ordinaire ou anticipé : nous fixons la cible à l'oral et à l'écrit.</li>
                <li><strong>Votre oral, mesuré au premier cours.</strong> C'est là que se joue le permis, alors nous commençons par là.</li>
                <li><strong>Des mises en situation suisses.</strong> Commune, médecin, régie, employeur, école : les situations du <a href="/fr/test-fide/">test fide</a>, répétées avec votre tuteur.</li>
                <li><strong>Des cours en direct, 2 ou 4 h par semaine.</strong> En particulier ou en mini-groupe de 2 à 5 personnes, avec notes et exercices dans votre espace élève.</li>
            </ol>
            <div class="goal-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="goal-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
            </div>
        </div>
    </section>

    <?php echo $__env->make('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'Questions fréquentes sur le permis C',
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
            'description' => 'Votre premier cours mesure votre oral et votre écrit face au niveau de votre permis. Vous choisissez le rythme : 2 ou 4 heures par semaine.',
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
            <p class="goal-sources">Sources : <a href="<?php echo e($fideSource); ?>" target="_blank" rel="noopener">fide – test fide</a> · <a href="<?php echo e($richmondSource); ?>" target="_blank" rel="noopener">Richmond Chambers – niveaux de langue pour le permis C</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/c-permit-switzerland-fr.blade.php ENDPATH**/ ?>