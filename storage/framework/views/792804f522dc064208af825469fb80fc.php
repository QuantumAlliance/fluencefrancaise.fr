<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';
    $isFr = request()->is('fr*');

    $title = $isFr
        ? 'Test fide en français : format, niveaux et préparation'
        : 'fide Test Preparation: Format, Levels, Online Classes';

    $metaDesc = $isFr
        ? 'Test fide en français : oral de 40 min, écrit de 60 min, niveaux A1 à B1. Le niveau exigé pour le permis C et la préparation en ligne avec un tuteur.'
        : 'The fide test in French: a 40-min spoken part, a 60-min written part, levels A1 to B1. C permit levels, common traps and live online prep with a tutor.';

    $canonicalUrl = $isFr ? 'https://fluencefrancaise.fr/fr/test-fide/' : 'https://fluencefrancaise.fr/en/fide-test/';
    $frUrl = 'https://fluencefrancaise.fr/fr/test-fide/';
    $enUrl = 'https://fluencefrancaise.fr/en/fide-test/';

    $homeUrl = $isFr ? '/fr' : '/en';
    $cPermitUrl = $isFr ? '/fr/permis-c-suisse/' : '/en/c-permit-switzerland/';
    $citizenshipUrl = $isFr ? '/fr/naturalisation-suisse/' : '/en/swiss-citizenship/';
    $delfB1Url = $isFr ? '/fr/delf-b1/' : '/en/delf-b1/';
    $delfUrl = $isFr ? '/fr/delf/' : '/en/delf/';
    $contactUrl = $isFr ? '/fr/contact/' : '/en/contact/';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact/#referral';
    $fideSource = 'https://fide-service.ch';
    $richmondSource = 'https://www.richmondchambers.ch/post/swiss-c-permit-language-requirements-a2-b1';

    $linkClass = 'text-[#0055A4] font-semibold hover:underline';

    // Retain the published date until the revised page is published.
    $updatedIso = '2026-11-12';
    $updatedLabel = $isFr ? 'Mis à jour le 12 novembre 2026' : 'Updated 12 November 2026';

    $faqs = $isFr ? [
        [
            'q' => 'Le test fide est-il obligatoire pour le permis C ?',
            'a' => 'Vous devez prouver un niveau A2 à l\'oral et A1 à l\'écrit dans la langue de votre lieu de résidence. Le test fide est un moyen de le prouver. Un diplôme DELF ou DALF est aussi accepté, et certains parcours scolaires dispensent du test.',
        ],
        [
            'q' => 'Combien coûte le test fide ?',
            'a' => 'Jusqu\'à CHF 250 pour les 2 parties, jusqu\'à CHF 170 pour l\'oral seul et jusqu\'à CHF 120 pour l\'écrit seul. Ce sont des prix maximaux : chaque centre fixe son tarif.',
        ],
        [
            'q' => 'Quand reçoit-on les résultats ?',
            'a' => 'Sous 4 semaines après le test, par courrier, sous la forme d\'une notification des résultats. Le passeport des langues est établi si vous atteignez au moins A1 pour un test A1–A2 ou A2 pour un test A2–B1. Pour un test passé entre mi-décembre et mi-janvier, comptez plutôt 6 semaines.',
        ],
        [
            'q' => 'Peut-on passer seulement l\'oral ?',
            'a' => 'Oui. Les 2 parties se passent ensemble ou séparément. Choisissez selon le niveau que votre dossier exige à l\'oral et à l\'écrit.',
        ],
        [
            'q' => 'Existe-t-il un test fide blanc ou en ligne ?',
            'a' => 'Le test lui-même se passe dans un centre d\'examen. Le site officiel propose un test blanc à télécharger et une simulation de la partie orale pour découvrir le format. Nos cours ajoutent des mises en situation corrigées par votre tuteur.',
        ],
        [
            'q' => 'Le DELF remplace-t-il le test fide ?',
            'a' => 'Oui, un diplôme DELF ou DALF est accepté comme preuve de niveau. Avantage : c\'est un diplôme qui n\'expire pas. Voir le <a href="' . $delfB1Url . '" class="' . $linkClass . '">DELF B1</a> et <a href="' . $delfUrl . '" class="' . $linkClass . '">tous les niveaux du DELF</a>.',
        ],
        [
            'q' => 'Fluence Française fait-elle passer le test fide ?',
            'a' => 'Non. Nous vous préparons au test ; vous le passez dans un centre d\'examen fide.',
        ],
    ] : [
        [
            'q' => 'Do I need the fide test for a C permit?',
            'a' => 'You need to prove A2 spoken and A1 written in the language of your place of residence. The fide test is one way to do it. A DELF or DALF diploma is also accepted, and some schooling histories exempt you.',
        ],
        [
            'q' => 'How much does the fide test cost?',
            'a' => 'Up to CHF 250 for both parts, up to CHF 170 for the spoken part only and up to CHF 120 for the written part only. These are maximum prices: each centre sets its own fee.',
        ],
        [
            'q' => 'When do I get my results?',
            'a' => 'Within 4 weeks after the test, by post, as a results notification. A language passport is issued if you reach at least A1 on an A1–A2 test or A2 on an A2–B1 test. For a test taken between mid-December and mid-January, allow about 6 weeks.',
        ],
        [
            'q' => 'Can I take only the spoken part?',
            'a' => 'Yes. You can take the 2 parts together or separately. Choose based on the spoken and written levels your application requires.',
        ],
        [
            'q' => 'Is there a free fide practice test online?',
            'a' => 'The test itself is taken at a test centre. The official fide website offers a downloadable mock test and a speaking simulation, so you can see the format. Our classes add practice scenarios corrected by your tutor.',
        ],
        [
            'q' => 'Can the DELF replace the fide test?',
            'a' => 'Yes, a DELF or DALF diploma is accepted as proof of level. The advantage: it\'s a diploma that never expires. See the <a href="' . $delfB1Url . '" class="' . $linkClass . '">DELF B1</a> and <a href="' . $delfUrl . '" class="' . $linkClass . '">all DELF levels</a>.',
        ],
        [
            'q' => 'Does Fluence Française run the fide test?',
            'a' => 'No. We prepare you for it; you take it at a fide test centre.',
        ],
    ];

    $glance = $isFr ? [
        ['Pour qui', 'Personnes qui demandent un permis B ou C, ou la naturalisation'],
        ['Parties', 'Oral « Parler et comprendre » (40 min) · Écrit « Lire et écrire » (60 min)'],
        ['Niveaux', 'A1, A2, B1'],
        ['Prix', 'Jusqu\'à CHF 250 les 2 parties · jusqu\'à CHF 170 l\'oral seul · jusqu\'à CHF 120 l\'écrit seul'],
        ['Résultats', 'Notification des résultats par courrier sous 4 semaines ; passeport des langues si le niveau minimum est atteint'],
        ['Âge minimum', '16 ans'],
    ] : [
        ['Who it\'s for', 'People applying for a B or C permit, or Swiss citizenship'],
        ['Parts', 'Spoken, “Parler et comprendre” (40 min) · Written, “Lire et écrire” (60 min)'],
        ['Levels', 'A1, A2, B1'],
        ['Price', 'Up to CHF 250 for both parts · up to CHF 170 spoken only · up to CHF 120 written only'],
        ['Results', 'Results notification by post, within 4 weeks; a language passport if the required minimum level is reached'],
        ['Minimum age', '16'],
    ];

    $vocab = $isFr ? [
        ['déjeuner', 'petit-déjeuner', 'le repas du matin'],
        ['dîner', 'déjeuner', 'le repas de midi'],
        ['souper', 'dîner', 'le repas du soir'],
        ['septante, nonante', 'soixante-dix, quatre-vingt-dix', '70, 90'],
        ['huitante (Vaud, Valais, Fribourg)', 'quatre-vingts', '80'],
        ['natel', 'portable', 'téléphone mobile'],
        ['la régie', 'l\'agence immobilière', 'gérance de votre logement'],
    ] : [
        ['déjeuner', 'petit-déjeuner', 'breakfast'],
        ['dîner', 'déjeuner', 'lunch'],
        ['souper', 'dîner', 'dinner'],
        ['septante, nonante', 'soixante-dix, quatre-vingt-dix', '70, 90'],
        ['huitante (Vaud, Valais, Fribourg)', 'quatre-vingts', '80'],
        ['natel', 'portable', 'mobile phone'],
        ['la régie', 'l\'agence immobilière', 'your letting agency'],
    ];

    $facts = $isFr
        ? ['Oral et écrit préparés', 'Mises en situation de la vie en Suisse', 'En ligne, partout en Suisse romande']
        : ['Speaking and writing both covered', 'Real Swiss scenarios', 'Online, anywhere in French-speaking Switzerland'];

    $plan = $isFr ? [
        ['01', 'Le niveau de votre permis, vérifié', 'Permis C, permis C anticipé ou naturalisation : nous partons du niveau exigé, à l\'oral et à l\'écrit.'],
        ['02', 'Votre niveau, mesuré dès le premier cours', 'Votre tuteur situe votre oral et votre écrit face à ce niveau.'],
        ['03', 'Des mises en situation suisses', 'Commune, médecin, régie, école, travail : vous répétez les échanges du test avant de les vivre.'],
        ['04', 'Des cours en direct, 2 ou 4 h par semaine', 'En particulier ou en mini-groupe de 2 à 5 personnes, avec notes de cours et exercices dans votre espace élève.'],
    ] : [
        ['01', 'Your permit\'s level, checked', 'Ordinary C, early C or citizenship: we start from the level required, spoken and written.'],
        ['02', 'Your level, measured in your first class', 'Your tutor places your speaking and writing against that target.'],
        ['03', 'Swiss scenarios', 'Commune, doctor, letting agency, school, work: you rehearse the test\'s conversations before you have them for real.'],
        ['04', 'Live classes, 2 or 4 hours a week', '1:1 or in a group of 2–5, with class notes and practice in your student portal.'],
    ];

    $cities = ['Genève', 'Lausanne', 'Fribourg', 'Neuchâtel', 'Sion'];
?>
<html lang="<?php echo e($isFr ? 'fr' : 'en'); ?>" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php echo $__env->make('partials.favicon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <title><?php echo e($title); ?></title>
    <meta name="description" content="<?php echo e($metaDesc); ?>">
    <link rel="canonical" href="<?php echo e($canonicalUrl); ?>">
    <link rel="alternate" hreflang="fr" href="<?php echo e($frUrl); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo e($enUrl); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo e($enUrl); ?>">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo e($title); ?>">
    <meta property="og:description" content="<?php echo e($metaDesc); ?>">
    <meta property="og:url" content="<?php echo e($canonicalUrl); ?>">
    <meta property="og:site_name" content="<?php echo e($siteName); ?>">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "Course",
                "name": <?php echo json_encode($title, JSON_UNESCAPED_UNICODE); ?>,
                "description": <?php echo json_encode($metaDesc, JSON_UNESCAPED_UNICODE); ?>,
                "url": "<?php echo e($canonicalUrl); ?>",
                "provider": {
                    "@type": "EducationalOrganization",
                    "name": "<?php echo e($siteName); ?>",
                    "url": "https://fluencefrancaise.fr"
                },
                "courseMode": "online",
                <?php if (! ($isFr)): ?>
                "dateModified": "<?php echo e($updatedIso); ?>",
                <?php endif; ?>
                "inLanguage": "<?php echo e($isFr ? 'fr' : 'en'); ?>"
            },
            {
                "@type": "BreadcrumbList",
                "itemListElement": [
                    { "@type": "ListItem", "position": 1, "name": "<?php echo e($isFr ? 'Accueil' : 'Home'); ?>", "item": "<?php echo e($isFr ? 'https://fluencefrancaise.fr/fr/' : 'https://fluencefrancaise.fr/en/'); ?>" },
                    { "@type": "ListItem", "position": 2, "name": "<?php echo e($isFr ? 'Suisse' : 'Switzerland'); ?>", "item": "<?php echo e($isFr ? 'https://fluencefrancaise.fr/fr/' : 'https://fluencefrancaise.fr/en/'); ?>" },
                    { "@type": "ListItem", "position": 3, "name": "<?php echo e($isFr ? 'Test fide' : 'fide test'); ?>", "item": "<?php echo e($canonicalUrl); ?>" }
                ]
            },
            {
                "@type": "FAQPage",
                "mainEntity": [
                    <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        {
                            "@type": "Question",
                            "name": <?php echo json_encode($faq['q'], JSON_UNESCAPED_UNICODE); ?>,
                            "acceptedAnswer": {
                                "@type": "Answer",
                                "text": <?php echo json_encode(trim(preg_replace('/\s+/', ' ', strip_tags($faq['a']))), JSON_UNESCAPED_UNICODE); ?>

                            }
                        }<?php if(!$loop->last): ?>,<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                ]
            }
        ]
    }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.fide-test-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="bg-white text-slate-800 font-sans antialiased selection:bg-[#0055A4] selection:text-white">

    <div class="min-h-screen flex flex-col justify-between">
        <div>
            <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <?php if (! ($isFr)): ?>
                <?php echo $__env->make('partials.fide-test-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
                <?php echo $__env->make('partials.fide-test-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        </div>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

</body>

</html>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/fide-test.blade.php ENDPATH**/ ?>