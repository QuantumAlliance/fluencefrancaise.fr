<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';
    $isFr = request()->is('fr*');

    $title = $isFr
        ? "DELF B1 : épreuves, notation et préparation en ligne"
        : "DELF B1: Exam Format, Scoring and Online Prep";

    $metaDesc = $isFr
        ? "DELF B1 : 4 épreuves, environ 2 h d'écrit et 15 min d'oral, diplôme à vie accepté pour la carte de résident. Pièges à éviter et préparation en ligne."
        : "DELF B1: 4 sections, about 2 hours written plus a 15-min oral, a lifetime diploma accepted for the 10-year resident card. Common traps, online prep.";

    $canonicalUrl = $isFr ? 'https://fluencefrancaise.fr/fr/delf-b1/' : 'https://fluencefrancaise.fr/en/delf-b1/';
    $frUrl = 'https://fluencefrancaise.fr/fr/delf-b1/';
    $enUrl = 'https://fluencefrancaise.fr/en/delf-b1/';

    $residentUrl = $isFr ? '/fr/titre-de-sejour-niveau-francais/' : '/en/french-residence-permit-language/';
    $citizenshipUrl = $isFr ? '/fr/test-francais-naturalisation/' : '/en/french-citizenship-language-test/';
    $cPermitUrl = $isFr ? '/fr/permis-c-suisse/' : '/en/c-permit-switzerland/';
    $swissUrl = $isFr ? '/fr/naturalisation-suisse/' : '/en/swiss-citizenship/';
    $civicUrl = $isFr ? '/fr/examen-civique/' : '/en/french-civic-exam/';
    $compareUrl = $isFr ? '/fr/tcf-tef-ou-delf/' : '/en/tcf-vs-tef-vs-delf/';
    $delfB2Url = $isFr ? '/fr/delf-b2/' : '/en/delf-b2/';
    $delfA2Url = $isFr ? '/fr/delf-a2/' : '/en/delf-a2/';
    $delfUrl = $isFr ? '/fr/delf/' : '/en/delf/';
    $fideUrl = $isFr ? '/fr/test-fide/' : '/en/fide-test/';
    $contactUrl = $isFr ? '/fr/contact/' : '/en/contact/';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact/#referral';
    $link = 'class="font-semibold text-[#0055A4] hover:underline"';
    $delfSource = 'https://www.france-education-international.fr/diplome/delf-tout-public/niveau-b1';
    // Retain the published date until this revision is published.
    $updatedIso = '2026-11-11';
    $updatedLabel = $isFr ? 'Mis à jour le 11 novembre 2026' : 'Updated 11 November 2026';

    $faqs = $isFr ? [
        [
            'q' => 'Le DELF B1 est-il valable pour la carte de résident ?',
            'a' => 'Oui. La carte de résident exige le B1 depuis le 1er janvier 2026, et le DELF B1 le prouve à vie.',
        ],
        [
            'q' => 'Le DELF B1 suffit-il pour la naturalisation ?',
            'a' => "Seulement pour les dossiers déposés avant le 1er janvier 2026. Pour une nouvelle demande, il faut le B2 : visez le <a href=\"{$delfB2Url}\" {$link}>DELF B2</a>.",
        ],
        [
            'q' => 'Quelle note faut-il pour obtenir le DELF B1 ?',
            'a' => "50 sur 100 au total, avec au moins 5 sur 25 dans chaque épreuve. Sous 5 dans une seule épreuve, le diplôme n'est pas délivré.",
        ],
        [
            'q' => "Combien de temps dure l'examen ?",
            'a' => 'Environ 2 heures pour les 3 épreuves collectives, puis 15 minutes d\'oral après 10 minutes de préparation.',
        ],
        [
            'q' => 'Existe-t-il une formation DELF B1 gratuite ?',
            'a' => "France Éducation international publie gratuitement des exemples de sujets, utiles pour découvrir le format. Ce qu'ils ne donnent pas, c'est la correction de vos textes et de votre oral.",
        ],
        [
            'q' => 'Le DELF B1 est-il accepté en Suisse ?',
            'a' => "Oui. Un <a href=\"{$delfUrl}\" {$link}>diplôme DELF</a> est accepté comme alternative au <a href=\"{$fideUrl}\" {$link}>test fide</a> pour prouver votre niveau.",
        ],
        [
            'q' => 'Fluence Française fait-elle passer le DELF ?',
            'a' => "Non. Nous préparons au diplôme ; l'inscription se fait auprès d'un centre d'examen agréé.",
        ],
    ] : [
        [
            'q' => 'Is the DELF B1 valid for the 10-year resident card?',
            'a' => 'Yes. The resident card has required B1 since 1 January 2026, and the DELF B1 proves it for life.',
        ],
        [
            'q' => 'Is the DELF B1 enough for citizenship?',
            'a' => "Only for applications filed before 1 January 2026. New applications need B2, so aim for the <a href=\"{$delfB2Url}\" {$link}>DELF B2</a>.",
        ],
        [
            'q' => 'What score do you need to pass the DELF B1?',
            'a' => '50 out of 100 overall, with at least 5 out of 25 in every section. Below 5 in a single section, no diploma.',
        ],
        [
            'q' => 'How long is the DELF B1 exam?',
            'a' => 'About 2 hours for the 3 written sections, then a 15-minute oral after 10 minutes of prep.',
        ],
        [
            'q' => 'Are there free DELF B1 sample papers?',
            'a' => "Yes. France Éducation international publishes free sample papers that show the format. What they can't give you is feedback on your own writing and speaking.",
        ],
        [
            'q' => 'Is the DELF B1 accepted in Switzerland?',
            'a' => "Yes. A <a href=\"{$delfUrl}\" {$link}>DELF diploma</a> is accepted as an alternative to the <a href=\"{$fideUrl}\" {$link}>fide test</a> to prove your level.",
        ],
        [
            'q' => 'Does Fluence Française run the DELF?',
            'a' => 'No. We prepare you for the diploma. You register with an approved exam centre.',
        ],
    ];

    $glanceRows = $isFr ? [
        ['Pour qui', 'Carte de résident, permis C anticipé ou naturalisation en Suisse, études, travail'],
        ['Épreuves', 'Compréhension orale, compréhension écrite, production écrite, production orale'],
        ['Durée', "Environ 2 h d'écrit + 15 min d'oral (après 10 min de préparation)"],
        ['Réussite', '50/100, avec au moins 5/25 dans chaque épreuve'],
        ['Validité', 'À vie'],
    ] : [
        ["Who it's for", '10-year resident card, early C permit or citizenship in Switzerland, study, work'],
        ['Sections', 'Listening, reading, writing, speaking'],
        ['Duration', 'About 2 h written + a 15-min oral (after 10 min of prep)'],
        ['Pass mark', '50/100, with at least 5/25 in every section'],
        ['Validity', 'Life'],
    ];

    $sections = $isFr ? [
        ['fa-headphones', 'Compréhension orale', 'Vous répondez à des questions sur des documents audio', '25 min environ'],
        ['fa-book-open', 'Compréhension écrite', 'Vous répondez à des questions sur des textes', '45 min'],
        ['fa-pen', 'Production écrite', 'Vous écrivez un texte de 160 mots minimum, en suivant la consigne', '45 min'],
        ['fa-microphone', 'Production orale', 'Entretien sur vous, jeu de rôle, puis point de vue sur un document', '15 min environ, après 10 min de préparation'],
    ] : [
        ['fa-headphones', 'Listening', 'Answer questions on audio documents', 'About 25 min'],
        ['fa-book-open', 'Reading', 'Answer questions on texts', '45 min'],
        ['fa-pen', 'Writing', 'Write at least 160 words, following the task instructions', '45 min'],
        ['fa-microphone', 'Speaking', 'An interview about you, a role play, then your view on a document', 'About 15 min, after 10 min of prep'],
    ];

    $traps = $isFr ? [
        [
            'title' => "L'entretien qui semble facile",
            'body' => "L'oral commence par des questions sur vous : votre vie, votre travail, vos projets. Beaucoup répondent en 1 phrase. L'examinateur n'a alors rien à évaluer.",
            'fix' => 'Des réponses développées sur 10 sujets personnels, avec des détails et des exemples.',
        ],
        [
            'title' => 'Le jeu de rôle subi',
            'body' => "Dans l'exercice d'interaction, vous devez obtenir quelque chose : convaincre, négocier, régler un problème. Se contenter de répondre à l'examinateur ne suffit pas.",
            'fix' => 'Des jeux de rôle où votre tuteur résiste, pour que vous appreniez à mener l\'échange.',
        ],
        [
            'title' => 'Un texte trop court ou au présent',
            'body' => 'La production écrite demande 160 mots minimum. Le correcteur évalue votre respect de la consigne, votre capacité à décrire des faits ou des expériences et à exprimer vos idées. Utilisez les temps du passé quand la consigne les demande.',
            'fix' => 'Un modèle en 3 temps — raconter, réagir, conclure — et un travail ciblé sur le passé composé et l\'imparfait.',
        ],
        [
            'title' => 'La compréhension écrite au chrono',
            'body' => 'La compréhension écrite dure 45 minutes, et il y a beaucoup à lire. Le temps reste serré pour qui lit mot à mot.',
            'fix' => "Des stratégies de lecture rapide : repérer la question, chercher l'information, avancer.",
        ],
    ] : [
        [
            'title' => 'The interview that seems easy',
            'body' => 'The oral opens with questions about you: your life, your job, your plans. Many candidates answer in 1 sentence, which leaves the examiner nothing to assess.',
            'fix' => 'Developed answers on 10 personal topics, with details and examples.',
        ],
        [
            'title' => 'Letting the role play happen to you',
            'body' => "In the interaction task, you have to get something done: persuade, negotiate, solve a problem. Just answering the examiner isn't enough.",
            'fix' => 'Role plays where your tutor pushes back, so you learn to lead the exchange.',
        ],
        [
            'title' => "A text that's too short, or all in the present",
            'body' => 'The writing task asks for at least 160 words. The examiner assesses how well you follow the task instructions, describe facts or experiences, and express your ideas. Use past tenses when the task requires them.',
            'fix' => 'A 3-step model — tell, react, conclude — plus focused work on the passé composé and the imparfait.',
        ],
        [
            'title' => 'Reading against the clock',
            'body' => "The reading section lasts 45 minutes, and there's a lot to read. Time stays tight if you read word by word.",
            'fix' => 'Fast-reading strategies: spot the question, find the information, move on.',
        ],
    ];

    $plan = $isFr ? [
        ['01', 'Vos 4 épreuves, mesurées', "Dès le premier cours, votre tuteur repère votre point fort et l'épreuve à sécuriser."],
        ['02', "Les 3 parties de l'oral, répétées", 'Entretien, jeu de rôle, point de vue : chacune a sa méthode.'],
        ['03', 'Des productions corrigées', 'Chaque texte revient avec ce qui vous coûte des points, et comment le corriger.'],
        ['04', 'Des cours en direct, 2 ou 4 h par semaine', 'En particulier ou en mini-groupe de 2 à 5 personnes, avec examens blancs dans votre espace élève.'],
    ] : [
        ['01', 'Your 4 sections, measured', 'In your first class, your tutor spots your strongest section and the one to secure.'],
        ['02', 'All 3 parts of the oral, rehearsed', 'Interview, role play, point of view: each has its own method.'],
        ['03', 'Corrected writing', "Every text comes back showing what's costing you marks, and how to fix it."],
        ['04', 'Live classes, 2 or 4 hours a week', '1:1 or in a group of 2–5, with mock exams in your student portal.'],
    ];

    $facts = $isFr
        ? ['Les 4 épreuves travaillées', 'Productions écrites corrigées', "Simulations des 3 parties de l'oral"]
        : ['All 4 sections covered', 'Corrected writing', 'Practice for all 3 parts of the oral'];

    $applications = $isFr ? [
        ['Carte de résident (France)', $residentUrl, 'B1', 'Oui', true],
        ['Naturalisation française', $citizenshipUrl, 'B2 depuis 2026', 'Non, sauf dossier déposé avant 2026', false],
        ['Permis C anticipé (Suisse)', $cPermitUrl, 'B1 oral, A1 écrit', 'Oui', true],
        ['Naturalisation suisse', $swissUrl, 'B1 oral, A2 écrit (minimum fédéral)', 'Oui, selon votre canton', true],
    ] : [
        ['10-year resident card (France)', $residentUrl, 'B1', 'Yes', true],
        ['French citizenship', $citizenshipUrl, 'B2 since 2026', 'No, unless filed before 2026', false],
        ['Early C permit (Switzerland)', $cPermitUrl, 'B1 spoken, A1 written', 'Yes', true],
        ['Swiss citizenship', $swissUrl, 'B1 spoken, A2 written (federal minimum)', 'Yes, depending on your canton', true],
    ];
    $applicationsEn = [
        ['10-year resident card', $residentUrl, 'B1', 'Yes', '(France)'],
        ['French citizenship', $citizenshipUrl, 'B2 since 2026', 'No, unless filed before 2026', ''],
        ['Early C permit', $cPermitUrl, 'B1 spoken, A1 written', 'Yes', '(Switzerland)'],
        ['Swiss citizenship', $swissUrl, 'B1 spoken, A2 written (federal minimum)', 'Yes, depending on your canton', ''],
    ];
?>
<html lang="<?php echo e($isFr ? 'fr' : 'en'); ?>" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
                "name": "<?php echo e($title); ?>",
                "description": "<?php echo e($metaDesc); ?>",
                "provider": { "@type": "Organization", "name": "<?php echo e($siteName); ?>", "url": "https://fluencefrancaise.fr" },
                "courseMode": "online",
                <?php if (! ($isFr)): ?>
                    "dateModified": "<?php echo e($updatedIso); ?>",
                <?php endif; ?>
                "url": "<?php echo e($canonicalUrl); ?>"
            },
            {
                "@type": "BreadcrumbList",
                "itemListElement": [
                    { "@type": "ListItem", "position": 1, "name": "<?php echo e($isFr ? 'Accueil' : 'Home'); ?>", "item": "<?php echo e($isFr ? 'https://fluencefrancaise.fr/fr' : 'https://fluencefrancaise.fr/en'); ?>" },
                    { "@type": "ListItem", "position": 2, "name": "<?php echo e($isFr ? 'Examens' : 'Exams'); ?>", "item": "<?php echo e($isFr ? 'https://fluencefrancaise.fr/fr#exams' : 'https://fluencefrancaise.fr/en#exams'); ?>" },
                    { "@type": "ListItem", "position": 3, "name": "DELF B1", "item": "<?php echo e($canonicalUrl); ?>" }
                ]
            },
            {
                "@type": "FAQPage",
                "mainEntity": [
                    <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        {
                            "@type": "Question",
                            "name": <?php echo json_encode($faq['q'], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
                            "acceptedAnswer": { "@type": "Answer", "text": <?php echo json_encode(trim(preg_replace('/\s+/', ' ', strip_tags($faq['a']))), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?> }
                        }<?php if(!$loop->last): ?>,<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                ]
            }
        ]
    }
    </script>

    <?php echo $__env->make('partials.favicon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.delf-b1-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white text-ink">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="landing-page min-h-screen flex flex-col">
        <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (! ($isFr)): ?>
            <?php echo $__env->make('partials.delf-b1-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <?php echo $__env->make('partials.delf-b1-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</body>

</html><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/delf-b1.blade.php ENDPATH**/ ?>