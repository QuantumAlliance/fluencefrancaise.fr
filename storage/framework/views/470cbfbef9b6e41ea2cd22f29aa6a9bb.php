
<main class="guide-citizenship-spec">
    <section class="guide-section guide-hero" aria-labelledby="citizenship-guide-title">
        <div class="guide-container">
            <nav class="guide-breadcrumb" aria-label="Fil d'Ariane">
                <a href="/fr/">Accueil</a>
                <span aria-hidden="true">›</span>
                <span>Guides</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">Naturalisation française</span>
            </nav>
            <h1 id="citizenship-guide-title">Naturalisation française : les conditions, étape par étape</h1>
            <p class="guide-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="guide-subhead">Résidence, langue, examen civique, entretien : voici tout ce que demande la nationalité française en 2026, dans l'ordre où vous le ferez.</p>
        </div>
    </section>

    <section id="routes" class="guide-section" aria-labelledby="citizenship-routes-title">
        <div class="guide-container">
            <h2 id="citizenship-routes-title">Comment obtenir la nationalité française ?</h2>
            <p>Un adulte étranger devient français de 2 façons principales. La naturalisation par décret demande en général 5 ans de résidence en France. La déclaration par mariage demande au moins 4 ans de mariage avec une personne française. Dans les 2 cas, il faut prouver votre niveau de français.</p>
            <div class="guide-table-scroll" tabindex="0" role="region" aria-labelledby="citizenship-routes-title">
                <table class="guide-routes" aria-labelledby="citizenship-routes-title">
                    <colgroup><col><col><col><col></colgroup>
                    <thead>
                        <tr>
                            <th scope="col">Voie</th>
                            <th scope="col">Condition principale</th>
                            <th scope="col">Langue</th>
                            <th scope="col">Examen civique</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <th scope="row"><?php echo e($route[0]); ?></th>
                                <td><?php echo e($route[1]); ?></td>
                                <td><?php echo e($route[2]); ?></td>
                                <td><?php echo e($route[3]); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="requirements" class="guide-section" aria-labelledby="citizenship-requirements-title">
        <div class="guide-container">
            <h2 id="citizenship-requirements-title">Les conditions de la naturalisation par décret</h2>
            <div class="guide-table-scroll" tabindex="0" role="region" aria-labelledby="citizenship-requirements-title">
                <table class="guide-requirements" aria-labelledby="citizenship-requirements-title">
                    <colgroup><col><col></colgroup>
                    <thead><tr><th scope="col">Condition</th><th scope="col">Ce qui est demandé</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Âge</th><td>18 ans (demande possible dès 17 ans)</td></tr>
                        <tr><th scope="row">Résidence</th><td>5 ans en France. 2 ans si vous avez obtenu un diplôme d'enseignement supérieur français après 2 ans d'études. Aucune durée minimale dans certains cas, par exemple pour les réfugiés</td></tr>
                        <tr><th scope="row">Séjour régulier</th><td>Un titre de séjour valide au moment de la demande (sauf ressortissants de l'UE, de l'EEE et suisses)</td></tr>
                        <tr><th scope="row">Langue</th><td><a href="/fr/test-francais-naturalisation/">Niveau B2</a> à l'oral et à l'écrit</td></tr>
                        <tr><th scope="row"><a href="/fr/examen-civique/">Examen civique</a></th><td>Réussite obligatoire : 32 bonnes réponses sur 40</td></tr>
                        <tr><th scope="row">Valeurs</th><td>Signature de la charte des droits et devoirs du citoyen français</td></tr>
                        <tr><th scope="row">Insertion professionnelle</th><td>Des revenus stables et suffisants pour votre foyer</td></tr>
                        <tr><th scope="row">Conduite</th><td>Pas de condamnation qui fasse obstacle</td></tr>
                        <tr><th scope="row">Coût</th><td>Timbre fiscal de 255 € (127,50 € en Guyane)</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="guide-table-note">Certaines de ces conditions ne dépendent pas de vous aujourd'hui. 2 d'entre elles, si : la langue et l'examen civique. Ce sont aussi les 2 qui se préparent.</p>
        </div>
    </section>

    <section id="steps" class="guide-section" aria-labelledby="citizenship-steps-title">
        <div class="guide-container">
            <h2 id="citizenship-steps-title">La naturalisation en 7 étapes</h2>
            <ol class="guide-steps">
                <li><strong>Vérifier votre éligibilité.</strong> Durée de résidence, titre de séjour, revenus : relisez les conditions ci-dessus sur <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/F2213" target="_blank" rel="noopener">service-public.fr</a>.</li>
                <li><strong>Prouver votre niveau B2.</strong> Avec le <a href="/fr/tcf-irn/">TCF IRN</a>, le <a href="/fr/tef-irn/">TEF IRN</a> ou le <a href="/fr/delf-b2/">DELF B2</a>. Le TCF et le TEF sont valables 2 ans ; le DELF, à vie.</li>
                <li><strong>Réussir l'examen civique.</strong> 40 questions en français, 45 minutes, 32 bonnes réponses.</li>
                <li><strong>Constituer et déposer votre dossier.</strong> La demande peut se faire en ligne.</li>
                <li><strong>Passer l'entretien.</strong> La préfecture vérifie votre assimilation, en français. Vous y signez la charte des droits et devoirs du citoyen français.</li>
                <li><strong>Attendre la décision.</strong> En cas d'accord, le décret de naturalisation est publié au Journal officiel.</li>
                <li><strong>La cérémonie d'accueil.</strong> Vous êtes invité à une cérémonie d'accueil dans la citoyenneté française.</li>
            </ol>
        </div>
    </section>

    <section id="french-role" class="guide-section" aria-labelledby="citizenship-french-role-title">
        <div class="guide-container">
            <h2 id="citizenship-french-role-title">Le français, au cœur de 3 étapes sur 7</h2>
            <p>Le test de langue, l'examen civique et l'entretien se déroulent tous en français. Un niveau B2 solide ne sert donc pas qu'à cocher une case. Il vous aide à lire vite les 40 questions civiques, puis à répondre avec aisance pendant l'entretien.</p>
            <p>Depuis 2026, le niveau exigé est passé du B1 au B2. Si vous lisez encore « B1 » ailleurs, l'information date d'avant la réforme.</p>
        </div>
    </section>

    <section id="marriage" class="guide-section" aria-labelledby="citizenship-marriage-title">
        <div class="guide-container">
            <h2 id="citizenship-marriage-title">Nationalité française par mariage</h2>
            <p>Vous pouvez demander la nationalité par déclaration après 4 ans de mariage avec une personne française, si vous avez résidé en France de façon régulière et ininterrompue pendant au moins 3 ans depuis le mariage, ou si votre conjoint français était inscrit au registre des Français établis hors de France pendant votre résidence à l'étranger. Sinon, il faut en général 5 ans de mariage. La communauté de vie doit être continue depuis le mariage.</p>
            <p>Depuis le 1er janvier 2026, vous devez aussi prouver le niveau B2 à l'oral et à l'écrit, par un diplôme ou une attestation de test reconnus. L'examen civique n'est pas exigé, mais un entretien vérifie votre assimilation.</p>
        </div>
    </section>

    <section id="prepare" class="guide-section" aria-labelledby="citizenship-prepare-title">
        <div class="guide-container">
            <h2 id="citizenship-prepare-title">Comment nous vous préparons</h2>
            <p>Pour la naturalisation par décret, nous préparons les 3 étapes en français de votre dossier : le <a href="/fr/tcf-tef-ou-delf/">test de langue</a> au niveau B2, l'examen civique, et l'aisance à l'oral pour l'entretien. Dès le premier cours, votre tuteur mesure vos 4 compétences face au B2 et construit votre plan. Cours en direct, 2 ou 4 heures par semaine.</p>
            <div class="guide-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="guide-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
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
            'description' => "Pour la naturalisation par décret, la langue et l'examen civique sont 2 conditions que vous pouvez préparer dès aujourd'hui. Commencez par votre premier cours.",
            'primaryButtonText' => "S'inscrire",
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Contactez-nous',
            'secondaryButtonUrl' => '/fr/contact/',
            'helperText' => 'Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus',
            'referralNote' => null,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="guide-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Vous venez à deux ? 50 € de remise par mois, pour vous et pour votre ami. <a href="/fr/contact/#parrainage" class="font-semibold text-[#0055A4]">Contactez-nous</a></p>
            <p class="guide-disclaimer">Cette page donne une information générale. Pour une situation particulière, consultez service-public.fr ou un professionnel du droit.</p>
            <p class="guide-sources">Sources : <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/F2213" target="_blank" rel="noopener">Service-public.fr – naturalisation</a> · <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/F2726" target="_blank" rel="noopener">Service-public.fr – nationalité par mariage</a> · <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/F11926" target="_blank" rel="noopener">Service-public.fr – niveau de français</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/french-citizenship-fr.blade.php ENDPATH**/ ?>