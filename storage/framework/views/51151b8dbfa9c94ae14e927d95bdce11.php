
<main class="guide-delf-spec">
    <section class="guide-section guide-hero" aria-labelledby="delf-guide-title">
        <div class="guide-container">
            <nav class="guide-breadcrumb" aria-label="Fil d'Ariane">
                <a href="/fr/">Accueil</a>
                <span aria-hidden="true">›</span>
                <span>Examens</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">DELF</span>
            </nav>
            <h1 id="delf-guide-title">DELF : choisissez le niveau que votre dossier exige</h1>
            <p class="guide-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="guide-subhead">4 niveaux, de A1 à B2, valables à vie : nous vous aidons à viser celui de votre
                démarche, puis nous vous y préparons.</p>
            <div class="guide-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="guide-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève
                    inclus</p>
            </div>
        </div>
    </section>

    <section id="glance" class="guide-section" aria-labelledby="delf-glance-title">
        <div class="guide-container">
            <h2 id="delf-glance-title">Le DELF en bref</h2>
            <p>Le DELF (Diplôme d'études en langue française) est un diplôme officiel du ministère de l'Éducation
                nationale. Il existe en 4 niveaux, de A1 à B2, chacun indépendant et valable à vie. C'est l'une des
                preuves acceptées pour les titres de séjour et la naturalisation, en France comme en Suisse.</p>
            <div class="guide-table-scroll" tabindex="0" role="region" aria-labelledby="delf-glance-title">
                <table class="guide-levels" aria-labelledby="delf-glance-title">
                    <colgroup>
                        <col>
                        <col>
                        <col>
                        <col>
                    </colgroup>
                    <thead>
                        <tr>
                            <th scope="col">Diplôme</th>
                            <th scope="col">Niveau</th>
                            <th scope="col">À quoi il sert, le plus souvent</th>
                            <th scope="col">Notre page</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <th scope="row"><?php echo e($row[0]); ?></th>
                                <td><?php echo e($row[1]); ?></td>
                                <td><?php echo e($row[2]); ?></td>
                                <td>
                                    <?php if($row[3]): ?>
                                        <a href="<?php echo e($row[3]); ?>"><?php echo e($row[4]); ?></a>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="rules" class="guide-section" aria-labelledby="delf-rules-title">
        <div class="guide-container">
            <h2 id="delf-rules-title">3 règles à connaître avant de choisir</h2>
            <p><strong>1. Vous passez directement le niveau qui vous intéresse.</strong> Inutile d'avoir le DELF A2 pour
                passer le B1. Visez le niveau exigé par votre démarche, pas un de plus, pas un de moins.</p>
            <p><strong>2. La réussite se joue sur 100 points.</strong> 4 épreuves notées sur 25. Il faut 50 sur 100 au
                total, sans aucune épreuve sous 5 sur 25.</p>
            <p><strong>3. Le diplôme n'expire jamais.</strong> C'est la grande différence avec le <a
                    href="/fr/tcf-irn/">TCF IRN</a> et le <a href="/fr/tef-irn/">TEF IRN</a>, dont l'attestation vaut 2
                ans.</p>
        </div>
    </section>

    <section id="applications" class="guide-section" aria-labelledby="delf-applications-title">
        <div class="guide-container">
            <h2 id="delf-applications-title">Quel DELF pour quelle démarche ?</h2>
            <p>Partez de votre objectif. Le bon diplôme est celui qui correspond au niveau exigé.</p>
            <div class="guide-table-scroll" tabindex="0" role="region" aria-labelledby="delf-applications-title">
                <table class="guide-applications" aria-labelledby="delf-applications-title">
                    <colgroup>
                        <col>
                        <col>
                        <col>
                    </colgroup>
                    <thead>
                        <tr>
                            <th scope="col">Vous visez…</th>
                            <th scope="col">Niveau exigé</th>
                            <th scope="col">Diplôme conseillé</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row"><a href="/fr/titre-de-sejour-niveau-francais/#carte-pluriannuelle">Carte
                                    pluriannuelle</a></th>
                            <td>A2</td>
                            <td>DELF A2</td>
                        </tr>
                        <tr>
                            <th scope="row"><a href="/fr/titre-de-sejour-niveau-francais/#carte-de-resident">Carte de
                                    résident</a></th>
                            <td>B1</td>
                            <td>DELF B1</td>
                        </tr>
                        <tr>
                            <th scope="row"><a href="/fr/test-francais-naturalisation/">Nationalité française</a></th>
                            <td>B2</td>
                            <td>DELF B2</td>
                        </tr>
                        <tr>
                            <th scope="row"><a href="/fr/permis-c-suisse/">Permis C en Suisse</a></th>
                            <td>A2 ou B1 à l'oral</td>
                            <td>DELF A2 ou B1, ou le <a href="/fr/test-fide/">test fide</a></td>
                        </tr>
                        <tr>
                            <th scope="row"><a href="/fr/naturalisation-suisse/">Naturalisation suisse</a></th>
                            <td>B1 oral, A2 écrit au minimum</td>
                            <td>DELF B1</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="guide-table-note">Vous hésitez entre un diplôme et un test ? <a
                    href="/fr/tcf-tef-ou-delf/">Comparez le TCF, le TEF et le DELF</a>.</p>
        </div>
    </section>

    <section id="dalf" class="guide-section" aria-labelledby="delf-dalf-title">
        <div class="guide-container">
            <h2 id="delf-dalf-title">Et le DALF ?</h2>
            <p>Le DALF certifie les niveaux avancés, C1 et C2. Aucune démarche de séjour ou de nationalité ne les exige
                : le DELF B2 couvre le niveau le plus élevé demandé, celui de la naturalisation française.</p>
        </div>
    </section>

    <section id="prepare" class="guide-section" aria-labelledby="delf-prepare-title">
        <div class="guide-container">
            <h2 id="delf-prepare-title">Notre préparation au DELF</h2>
            <ol class="guide-steps">
                <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><strong><?php echo e($step[1]); ?>.</strong> <?php echo e($step[2]); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
            <div class="guide-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="guide-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève
                    inclus</p>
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
            'description' => 'Votre premier cours fixe votre niveau et le diplôme à viser. Vous choisissez le rythme : 2 ou 4 heures par semaine.',
            'primaryButtonText' => "S'inscrire",
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Contactez-nous',
            'secondaryButtonUrl' => '/fr/contact/',
            'helperText' => 'Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus',
            'referralNote' => null,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div
            class="guide-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Vous venez à deux ? 50 € de remise par mois, pour vous et pour votre ami. <a
                    href="/fr/contact/#parrainage" class="font-semibold text-[#0055A4]">Contactez-nous</a></p>
            <p class="guide-sources">Sources : <a href="<?php echo e($feiSource); ?>" target="_blank" rel="noopener">France
                    Éducation international – DELF tout public</a> · <a href="<?php echo e($digiSource); ?>" target="_blank"
                    rel="noopener">Digischool – déroulement du DELF</a></p>
        </div>
    </section>
</main><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/delf-fr.blade.php ENDPATH**/ ?>