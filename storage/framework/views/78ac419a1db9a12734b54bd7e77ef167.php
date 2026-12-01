<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';
    $isFr = request()->is('fr*');

    $title = $isFr
        ? "DELF B2 : épreuves, notation et préparation en ligne"
        : "DELF B2: Exam Format, Scoring and Online Prep";

    $metaDesc = $isFr
        ? "DELF B2 : 4 épreuves, 50/100 pour réussir, diplôme valable à vie et accepté pour la naturalisation. Les pièges de chaque épreuve et préparation en ligne."
        : "DELF B2: 4 sections, 50/100 to pass, a lifetime diploma accepted for French citizenship. See a corrected B2 essay and prepare live online with a tutor.";

    $canonicalUrl = $isFr ? 'https://fluencefrancaise.fr/fr/delf-b2/' : 'https://fluencefrancaise.fr/en/delf-b2/';
    $frUrl = 'https://fluencefrancaise.fr/fr/delf-b2/';
    $enUrl = 'https://fluencefrancaise.fr/en/delf-b2/';

    $residentUrl = $isFr ? '/fr/titre-de-sejour-niveau-francais/' : '/en/french-residence-permit-language/';
    $citizenshipUrl = $isFr ? '/fr/test-francais-naturalisation/' : '/en/french-citizenship-language-test/';
    $swissUrl = $isFr ? '/fr/naturalisation-suisse/' : '/en/swiss-citizenship/';
    $civicUrl = $isFr ? '/fr/examen-civique/' : '/en/french-civic-exam/';
    $compareUrl = $isFr ? '/fr/tcf-tef-ou-delf/' : '/en/tcf-vs-tef-vs-delf/';
    $delfB1Url = $isFr ? '/fr/delf-b1/' : '/en/delf-b1/';
    $delfUrl = $isFr ? '/fr/delf/' : '/en/delf/';
    $contactUrl = $isFr ? '/fr/contact/' : '/en/contact/';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact/#referral';
    $samplesUrl = 'https://www.france-education-international.fr/diplome/delf-tout-public/niveau-b2/exemples-sujets';
    $linkClass = 'font-semibold text-[#0055A4] hover:underline';
    $delfSource = 'https://www.france-education-international.fr/diplome/delf-tout-public/niveau-b2';
    // Retain the published date until this revision is published.
    $updatedIso = '2026-11-12';
    $updatedLabel = $isFr ? 'Mis à jour le 12 novembre 2026' : 'Updated 12 November 2026';

    $faqs = $isFr ? [
        [
            'q' => 'Le DELF B2 est-il accepté pour la naturalisation ?',
            'a' => 'Oui. Il prouve le niveau B2 exigé depuis le 1er janvier 2026, et il n\'expire pas. Contrairement au TCF ou au TEF, vous n\'avez pas à le repasser si votre dossier tarde.',
        ],
        [
            'q' => 'Quelle note faut-il pour obtenir le DELF B2 ?',
            'a' => '50 sur 100 au total, avec au moins 5 sur 25 dans chacune des 4 épreuves. Sous 5 dans une seule épreuve, le diplôme n\'est pas délivré.',
        ],
        [
            'q' => 'Qu\'est-ce qu\'un bon score au DELF B2 ?',
            'a' => 'Le diplôme s\'obtient dès 50 sur 100, et c\'est le diplôme qui compte pour vos démarches. En entraînement, visez plutôt 60 : cela vous laisse une marge le jour de l\'examen.',
        ],
        [
            'q' => 'Combien de temps dure l\'examen ?',
            'a' => '2 h 30 pour les 3 épreuves collectives, puis 20 minutes d\'oral après 30 minutes de préparation.',
        ],
        [
            'q' => 'Existe-t-il une formation DELF B2 gratuite ?',
            'a' => 'France Éducation international publie gratuitement des <a href="' . $samplesUrl . '" target="_blank" rel="noopener" class="' . $linkClass . '">exemples de sujets</a>. Ils montrent le format. Ce qui leur manque, c\'est la correction de vos propres textes et de votre oral, et c\'est là que se gagnent les points.',
        ],
        [
            'q' => 'Où et quand passer le DELF B2 ?',
            'a' => 'Dans un centre d\'examen agréé (Alliances françaises, universités, instituts), en France ou à l\'étranger. Chaque centre fixe ses dates de session : renseignez-vous tôt pour caler votre préparation.',
        ],
        [
            'q' => 'Fluence Française fait-elle passer le DELF ?',
            'a' => 'Non. Nous préparons au diplôme ; l\'inscription se fait auprès d\'un centre d\'examen agréé.',
        ],
    ] : [
        [
            'q' => 'Is the DELF B2 accepted for French citizenship?',
            'a' => 'Yes. It proves the B2 level required since 1 January 2026, and it doesn\'t expire. Unlike the TCF or TEF, you won\'t need to retake it if your application drags on.',
        ],
        [
            'q' => 'What score do you need to pass the DELF B2?',
            'a' => '50 out of 100 overall, with at least 5 out of 25 in each of the 4 sections. Below 5 in a single section, no diploma.',
        ],
        [
            'q' => 'What is a good DELF B2 score?',
            'a' => 'The diploma starts at 50 out of 100, and the diploma is what counts for your applications. In practice, aim for 60: it gives you a margin on exam day.',
        ],
        [
            'q' => 'How long is the DELF B2 exam?',
            'a' => '2 h 30 for the 3 written sections, then a 20-minute oral after 30 minutes of prep.',
        ],
        [
            'q' => 'Are there free DELF B2 sample papers?',
            'a' => 'Yes. France Éducation international publishes <a href="' . $samplesUrl . '" target="_blank" rel="noopener" class="' . $linkClass . '">free sample papers</a> that show the format. What they can\'t give you is feedback on your own writing and speaking, which is where the marks are won.',
        ],
        [
            'q' => 'Where and when can I take the DELF B2?',
            'a' => 'At an approved exam centre (Alliances Françaises, universities, institutes), in France or abroad. Each centre sets its own session dates, so check early to plan your prep.',
        ],
        [
            'q' => 'Does Fluence Française run the DELF?',
            'a' => 'No. We prepare you for the diploma. You register with an approved exam centre.',
        ],
    ];

    $glanceRows = $isFr ? [
        ['Pour qui', 'Naturalisation, carte de résident, études, travail — en France comme en Suisse'],
        ['Épreuves', 'Compréhension orale, compréhension écrite, production écrite, production orale'],
        ['Durée', "2 h 30 d'épreuves écrites + 20 min d'oral (après 30 min de préparation)"],
        ['Réussite', '50/100, avec au moins 5/25 dans chaque épreuve'],
        ['Validité', 'À vie'],
    ] : [
        ["Who it's for", 'Citizenship, resident card, study, work — in France and Switzerland'],
        ['Sections', 'Listening, reading, writing, speaking'],
        ['Duration', '2 h 30 of written papers + a 20-min oral (after 30 min of prep)'],
        ['Pass mark', '50/100, with at least 5/25 in every section'],
        ['Validity', 'Life'],
    ];

    $sections = $isFr ? [
        ['fa-headphones', 'Compréhension orale', 'Vous répondez à des questions sur des documents audio', '/25'],
        ['fa-book-open', 'Compréhension écrite', 'Vous répondez à des questions sur des textes', '/25'],
        ['fa-pen', 'Production écrite', 'Vous prenez position dans un texte argumenté (lettre, article, contribution à un débat)', '/25'],
        ['fa-microphone', 'Production orale', 'Vous défendez un point de vue à partir d\'un court document, puis vous débattez avec l\'examinateur', '/25'],
    ] : [
        ['fa-headphones', 'Listening', 'Answer questions on audio documents', '/25'],
        ['fa-book-open', 'Reading', 'Answer questions on texts', '/25'],
        ['fa-pen', 'Writing', 'Take a position in an argued text (letter, article, contribution to a debate)', '/25'],
        ['fa-microphone', 'Speaking', 'Defend a point of view based on a short document, then debate it with the examiner', '/25'],
    ];

    $traps = $isFr ? [
        [
            'title' => 'La note éliminatoire',
            'body' => 'Avec 70 sur 100 au total mais 4 sur 25 en production écrite, vous n\'avez pas le diplôme. Une seule épreuve négligée suffit.',
            'fix' => 'Nous repérons votre épreuve la plus fragile dès le premier cours, et nous la sécurisons en priorité.',
        ],
        [
            'title' => 'Un texte qui ne prend pas position',
            'body' => 'Au B2, le correcteur attend une opinion claire, défendue avec des arguments et des exemples. Un texte qui présente « le pour et le contre » sans conclure risque de rester au B1.',
            'fix' => 'Un plan en 10 minutes — thèse, 2 arguments, 1 objection, 1 proposition — puis la rédaction.',
        ],
        [
            'title' => 'Un oral lu, pas parlé',
            'body' => 'Avec 30 minutes de préparation, la tentation est d\'écrire un texte et de le lire. L\'examinateur, lui, évalue votre capacité à parler et à réagir.',
            'fix' => 'Des notes en mots-clés seulement, et des simulations où votre tuteur vous contredit, comme le fera l\'examinateur.',
        ],
        [
            'title' => 'Le débat après l\'exposé',
            'body' => 'Après votre présentation, l\'examinateur discute vos idées. Il peut les contester pour voir si vous savez défendre votre position. Ce n\'est pas un piège : c\'est l\'épreuve.',
            'fix' => 'Des formules pour concéder, nuancer et maintenir votre avis, sans perdre le fil.',
        ],
    ] : [
        [
            'title' => 'The elimination mark',
            'body' => 'Score 70 out of 100 overall but 4 out of 25 in writing, and you don\'t get the diploma. 1 neglected section is enough.',
            'fix' => 'We identify your most fragile section in your first class and secure it first.',
        ],
        [
            'title' => 'An essay that doesn\'t take a side',
            'body' => 'At B2, the examiner expects a clear opinion, backed by arguments and examples. A text that lists pros and cons without concluding risks staying at B1.',
            'fix' => 'A 10-minute plan — thesis, 2 arguments, 1 objection, 1 proposal — then the writing.',
        ],
        [
            'title' => 'Reading your speaking notes aloud',
            'body' => 'With 30 minutes of prep, it\'s tempting to write a script and read it. But the examiner is assessing how you speak and react.',
            'fix' => 'Keyword-only notes, and simulations where your tutor pushes back, as the examiner will.',
        ],
        [
            'title' => 'The debate after your presentation',
            'body' => 'After you present, the examiner discusses your ideas and may challenge them to see if you can defend your position. It isn\'t a trap: it\'s the test.',
            'fix' => 'Phrases to concede, nuance and hold your view without losing the thread.',
        ],
    ];

    $plan = $isFr ? [
        ['01', 'Vos 4 épreuves, mesurées', 'Dès le premier cours, votre tuteur repère votre point fort et l\'épreuve à sécuriser.'],
        ['02', 'Des productions corrigées en détail', 'Chaque texte revient avec ce qui vous coûte des points, et comment le corriger.'],
        ['03', 'Des simulations d\'oral', 'Préparation de 30 minutes, exposé, puis débat avec votre tuteur dans le rôle de l\'examinateur.'],
        ['04', 'Des cours en direct, 2 ou 4 h par semaine', 'En particulier ou en mini-groupe de 2 à 5 personnes, avec examens blancs dans votre espace élève.'],
    ] : [
        ['01', 'Your 4 sections, measured', 'In your first class, your tutor spots your strongest section and the one to secure.'],
        ['02', 'Detailed essay corrections', 'Every text comes back showing what\'s costing you marks, and how to fix it.'],
        ['03', 'Speaking simulations', '30 minutes of prep, your presentation, then a debate with your tutor playing the examiner.'],
        ['04', 'Live classes, 2 or 4 hours a week', '1:1 or in a group of 2–5, with mock exams in your student portal.'],
    ];

    $facts = $isFr
        ? ['Les 4 épreuves travaillées', 'Productions écrites corrigées', 'Simulations d\'oral avec votre tuteur']
        : ['All 4 sections covered', 'Corrected essays', 'Speaking simulations with your tutor'];

    $spare = $isFr
        ? 'Oui, avec marge (ou le <a href="' . $delfB1Url . '" class="font-semibold text-[#0055A4] hover:underline">DELF B1</a>)'
        : 'Yes, with room to spare (or the <a href="' . $delfB1Url . '" class="font-semibold text-[#0055A4] hover:underline">DELF B1</a>)';

    $applications = $isFr ? [
        ['Naturalisation française', $citizenshipUrl, 'B2', 'Oui', false],
        ['Carte de résident', $residentUrl, 'B1', $spare, true],
        ['Naturalisation suisse', $swissUrl, 'B1 oral, A2 écrit (minimum fédéral)', 'Oui', false],
    ] : [
        ['French citizenship', $citizenshipUrl, 'B2', 'Yes', false],
        ['10-year resident card', $residentUrl, 'B1', $spare, true],
        ['Swiss citizenship', $swissUrl, 'B1 spoken, A2 written (federal minimum)', 'Yes', false],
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
                    { "@type": "ListItem", "position": 3, "name": "DELF B2", "item": "<?php echo e($canonicalUrl); ?>" }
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
    <?php echo $__env->make('partials.delf-b2-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white text-ink">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="landing-page min-h-screen flex flex-col">
        <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (! ($isFr)): ?>
            <?php echo $__env->make('partials.delf-b2-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <?php echo $__env->make('partials.delf-b2-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</body>

</html>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/delf-b2.blade.php ENDPATH**/ ?>