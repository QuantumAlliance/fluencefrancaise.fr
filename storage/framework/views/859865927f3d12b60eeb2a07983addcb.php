
<main class="swiss-citizenship-spec">
    <section class="goal-section goal-hero" aria-labelledby="swiss-citizenship-title">
        <div class="goal-container">
            <nav class="goal-breadcrumb" aria-label="Fil d'Ariane">
                <a href="/fr/">Accueil</a>
                <span aria-hidden="true">›</span>
                <span>Suisse</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">Naturalisation</span>
            </nav>
            <h1 id="swiss-citizenship-title">Naturalisation suisse : atteignez le niveau de langue exigé</h1>
            <p class="goal-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="goal-subhead">Pour devenir Suisse, il faut le B1 à l'oral et l'A2 à l'écrit au minimum : nous vous préparons à ce niveau, et à l'entretien.</p>
            <div class="goal-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="goal-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
            </div>
            <ul class="goal-facts" role="list">
                <li>Préparation au test fide et au DELF</li>
                <li>Oral B1 ciblé</li>
                <li>En ligne, partout en Suisse romande</li>
            </ul>
        </div>
    </section>

    <section id="requirements" class="goal-section" aria-labelledby="swiss-requirements-title">
        <div class="goal-container">
            <h2 id="swiss-requirements-title">Les conditions de la naturalisation suisse</h2>
            <p>Pour une naturalisation ordinaire, il faut un permis C, au moins 10 ans de séjour en Suisse dont 3 dans les 5 dernières années, et une intégration réussie. Le niveau de langue minimum est B1 à l'oral et A2 à l'écrit. Votre canton et votre commune ajoutent leurs propres conditions.</p>
            <div class="goal-table-scroll" tabindex="0" role="region" aria-labelledby="swiss-requirements-title">
                <table class="goal-requirements" aria-labelledby="swiss-requirements-title">
                    <colgroup><col><col></colgroup>
                    <thead><tr><th scope="col">Condition</th><th scope="col">Ce qui est demandé</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $requirements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <th scope="row"><?php echo e($row[0]); ?></th>
                                <td>
                                    <?php if($row[1] === 'cpermit'): ?>
                                        <a href="/fr/permis-c-suisse/">Permis C</a><?php echo e($row[3]); ?>

                                    <?php else: ?>
                                        <?php echo e($row[2]); ?>

                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="language" class="goal-section" aria-labelledby="swiss-language-title">
        <div class="goal-container">
            <h2 id="swiss-language-title">Quel niveau de français pour la naturalisation suisse ?</h2>
            <p>Le minimum fédéral est B1 à l'oral, en expression comme en compréhension, et A2 à l'écrit. Certains cantons demandent davantage ; Genève applique le minimum fédéral. Vérifiez la règle de votre canton avant de réserver un test.</p>
            <p>Le niveau se mesure dans la langue officielle de votre canton : le français en Suisse romande. Vous le prouvez avec le <a href="/fr/test-fide/">test fide</a>, un diplôme <a href="/fr/delf-b1/">DELF B1</a> ou plus, votre langue maternelle ou votre parcours scolaire.</p>
            <p>L'écart clé se trouve à l'oral. Le B1, c'est raconter, expliquer, donner son avis et le défendre. C'est aussi ce dont vous aurez besoin le jour de l'entretien.</p>
        </div>
    </section>

    <section id="interview" class="goal-section" aria-labelledby="swiss-interview-title">
        <div class="goal-container">
            <h2 id="swiss-interview-title">La langue compte 2 fois : test et entretien</h2>
            <p>Les cantons vérifient aussi vos connaissances sur la Suisse et sur votre canton : géographie, histoire, politique, vie sociale. Selon le canton, cela passe par un entretien, un test, ou les 2.</p>
            <p>Tout se déroule en français. Un candidat qui connaît les réponses mais peine à s'exprimer part avec un handicap. Votre oral sert donc 2 fois : pour prouver votre niveau, puis pour montrer votre intégration.</p>
        </div>
    </section>

    <section id="marriage" class="goal-section" aria-labelledby="swiss-marriage-title">
        <div class="goal-container">
            <h2 id="swiss-marriage-title">Naturalisation facilitée pour les conjoints</h2>
            <p>Si vous êtes marié à une personne de nationalité suisse, une procédure facilitée existe. Si vous vivez en Suisse, elle demande notamment 3 ans de mariage et 5 ans de séjour en Suisse, dont l'année qui précède la demande. Si vous vivez à l'étranger avec votre conjoint suisse, vous pouvez y avoir droit après 6 ans de mariage, si vous avez des liens étroits avec la Suisse. Votre intégration, langue comprise, est aussi examinée : renseignez-vous sur ce qui s'applique à votre dossier.</p>
        </div>
    </section>

    <section id="prepare" class="goal-section" aria-labelledby="swiss-prepare-title">
        <div class="goal-container">
            <h2 id="swiss-prepare-title">Notre préparation</h2>
            <ol class="goal-steps">
                <li><strong>La cible de votre canton.</strong> Nous vérifions le niveau exigé à l'oral et à l'écrit là où vous vivez.</li>
                <li><strong>Votre oral, mesuré au premier cours.</strong> Votre tuteur situe votre expression et votre compréhension face au B1.</li>
                <li><strong>Le test, puis l'entretien.</strong> Nous préparons le <a href="/fr/test-fide/">test fide</a> ou le <a href="/fr/delf/">DELF</a>, puis l'entretien en français : parler de votre parcours, de votre commune, de la Suisse.</li>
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
        'title' => 'Questions fréquentes sur la naturalisation suisse',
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
            'description' => 'Votre premier cours mesure votre oral et votre écrit face au niveau de votre canton. Vous choisissez le rythme : 2 ou 4 heures par semaine.',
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
            <p class="goal-sources">Sources : <a href="<?php echo e($genevaSource); ?>" target="_blank" rel="noopener">République et canton de Genève – Devenir Suisse</a> · <a href="<?php echo e($richmondSource); ?>" target="_blank" rel="noopener">Richmond Chambers – naturalisation ordinaire</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/swiss-citizenship-fr.blade.php ENDPATH**/ ?>