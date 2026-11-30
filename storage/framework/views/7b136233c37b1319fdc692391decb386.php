<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';

    $isFr = request()->is('fr*');

    $title = $isFr
        ? "DELF A2 : épreuves, notation et préparation en ligne"
        : "DELF A2: Exam Format, Scoring and Online Prep";

    $metaDesc = $isFr
        ? "DELF A2 : 4 épreuves, environ 1 h 40 d'écrit et un oral de 6 à 8 min. Diplôme à vie, accepté pour la carte pluriannuelle. Pièges à éviter et préparation."
        : "DELF A2: 4 sections, about 1 h 40 written plus a 6–8 min oral. A lifetime diploma accepted for France's multi-year permit. Common traps, live prep.";

    $canonicalUrl = $isFr ? 'https://fluencefrancaise.fr/fr/delf-a2/' : 'https://fluencefrancaise.fr/en/delf-a2/';
    $frUrl = 'https://fluencefrancaise.fr/fr/delf-a2/';
    $enUrl = 'https://fluencefrancaise.fr/en/delf-a2/';

    $permitUrl = $isFr ? '/fr/titre-de-sejour-niveau-francais/#carte-pluriannuelle' : '/en/french-residence-permit-language/#multi-year-permit';
    $residentUrl = $isFr ? '/fr/titre-de-sejour-niveau-francais/#carte-de-resident' : '/en/french-residence-permit-language/#resident-card';
    $tcfUrl = $isFr ? '/fr/tcf-irn/' : '/en/tcf-irn/';
    $tefUrl = $isFr ? '/fr/tef-irn/' : '/en/tef-irn/';
    $delfB1Url = $isFr ? '/fr/delf-b1/' : '/en/delf-b1/';
    $cPermitUrl = $isFr ? '/fr/permis-c-suisse/' : '/en/c-permit-switzerland/';
    $delfLevelsUrl = $isFr ? '/fr/delf/' : '/en/delf/';
    $contactUrl = $isFr ? '/fr/contact/' : '/en/contact/';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact/#referral';
    $coursesUrl = $isFr ? '/fr/cours-de-francais-en-ligne' : '/our-courses';

    $link = 'class="font-semibold text-[#0055A4] hover:underline"';
    $delfSource = 'https://www.france-education-international.fr/diplome/delf-tout-public/niveau-a2';
    // Retain the published date until this revision is published.
    $updatedIso = '2026-11-11';
    $updatedLabel = $isFr ? 'Mis à jour le 11 novembre 2026' : 'Updated 11 November 2026';

    $faqs = $isFr ? [
        [
            'q' => "Le DELF A2 est-il accepté pour la carte de séjour pluriannuelle ?",
            'a' => "Oui. Depuis le 1er janvier 2026, une première carte pluriannuelle exige l'A2, et le DELF A2 le prouve à vie.",
        ],
        [
            'q' => "Le DELF A2 suffit-il pour la carte de résident ?",
            'a' => "Non. La carte de résident exige le B1 depuis 2026. Il vous faudra le <a href=\"{$delfB1Url}\" {$link}>DELF B1</a> ou un test au niveau B1.",
        ],
        [
            'q' => "Quelle note faut-il pour obtenir le DELF A2 ?",
            'a' => "50 sur 100 au total, avec au moins 5 sur 25 dans chaque épreuve.",
        ],
        [
            'q' => "Peut-on passer le DELF A2 en ligne ?",
            'a' => "Non. L'examen se passe dans un centre agréé. La préparation, elle, peut se faire entièrement en ligne.",
        ],
        [
            'q' => "Le DELF A2 est-il utile en Suisse ?",
            'a' => "Oui. Pour un permis C ordinaire, il faut l'A2 à l'oral et l'A1 à l'écrit, et un diplôme DELF est accepté. Voir le <a href=\"{$cPermitUrl}\" {$link}>permis C</a>.",
        ],
    ] : [
        [
            'q' => "Is the DELF A2 accepted for France's multi-year residence permit?",
            'a' => "Yes. Since 1 January 2026, a first multi-year permit requires A2, and the DELF A2 proves it for life.",
        ],
        [
            'q' => "Is the DELF A2 enough for the 10-year resident card?",
            'a' => "No. The resident card has required B1 since 2026. You'll need the <a href=\"{$delfB1Url}\" {$link}>DELF B1</a> or a test at B1.",
        ],
        [
            'q' => "What score do you need to pass the DELF A2?",
            'a' => "50 out of 100 overall, with at least 5 out of 25 in every section.",
        ],
        [
            'q' => "Can I take the DELF A2 online?",
            'a' => "No. The exam is taken at an approved centre. The preparation can be fully online.",
        ],
        [
            'q' => "Is the DELF A2 useful in Switzerland?",
            'a' => "Yes. An ordinary C permit needs A2 spoken and A1 written, and a DELF diploma is accepted. See the <a href=\"{$cPermitUrl}\" {$link}>C permit</a>.",
        ],
    ];

    $glanceRows = $isFr ? [
        ['Pour qui', 'Carte de séjour pluriannuelle, permis C ordinaire en Suisse, premier diplôme de français'],
        ['Épreuves', 'Compréhension orale, compréhension écrite, production écrite, production orale'],
        ['Durée', "Environ 1 h 40 d'écrit + 6 à 8 min d'oral (après 10 min de préparation)"],
        ['Réussite', '50/100, avec au moins 5/25 dans chaque épreuve'],
        ['Validité', 'À vie'],
    ] : [
        ["Who it's for", "France's multi-year residence permit, Switzerland's ordinary C permit, a first French diploma"],
        ['Sections', 'Listening, reading, writing, speaking'],
        ['Duration', 'About 1 h 40 written + a 6–8 min oral (after 10 min of prep)'],
        ['Pass mark', '50/100, with at least 5/25 in every section'],
        ['Validity', 'Life'],
    ];

    $sections = $isFr ? [
        ['Compréhension orale', 'Vous répondez à des questions sur des documents audio courts du quotidien', '/25'],
        ['Compréhension écrite', 'Vous répondez à des questions sur des documents simples : annonces, messages, articles courts', '/25'],
        ['Production écrite', 'Vous rédigez des textes courts : décrire, raconter, inviter, répondre', '/25'],
        ['Production orale', 'Entretien sur vous, monologue sur un sujet du quotidien, puis jeu de rôle', '/25'],
    ] : [
        ['Listening', 'Answer questions on short everyday recordings', '/25'],
        ['Reading', 'Answer questions on simple documents: ads, messages, short articles', '/25'],
        ['Writing', 'Write short texts: describe, narrate, invite, reply', '/25'],
        ['Speaking', 'An interview about you, a short talk on an everyday topic, then a role play', '/25'],
    ];

    $traps = $isFr ? [
        [
            'title' => 'Répondre à la moitié de la consigne',
            'body' => "Une consigne d'A2 contient souvent 2 ou 3 demandes : décrire, puis inviter, puis proposer une date. Oublier l'une d'elles coûte des points, même avec un français correct.",
            'fix' => 'Souligner chaque demande de la consigne, puis cocher chacune dans votre texte.',
        ],
        [
            'title' => 'Un oral trop court',
            'body' => "L'oral est court : 6 à 8 minutes. Chaque réponse doit donc montrer votre niveau. Une réponse en 3 mots ne le permet pas.",
            'fix' => 'Des réponses développées sur les thèmes du quotidien : famille, travail, logement, loisirs.',
        ],
        [
            'title' => 'Le jeu de rôle sans stratégie',
            'body' => "Acheter un billet, réserver une table, demander un renseignement : le jeu de rôle suit des scénarios prévisibles. Ceux qui les ont répétés partent avec un avantage net.",
            'fix' => "Les scénarios les plus courants, répétés avec votre tuteur jusqu'à l'aisance.",
        ],
    ] : [
        [
            'title' => 'Answering half the task',
            'body' => 'An A2 writing task often contains 2 or 3 requests: describe, then invite, then suggest a date. Miss one and you lose marks, even with correct French.',
            'fix' => 'Underline every request in the task, then tick each one off in your text.',
        ],
        [
            'title' => "An oral that's too short",
            'body' => "The oral is brief: 6 to 8 minutes. Every answer has to show your level, and a 3-word answer can't.",
            'fix' => 'Developed answers on everyday topics: family, work, home, free time.',
        ],
        [
            'title' => 'A role play with no plan',
            'body' => "Buying a ticket, booking a table, asking for information: role plays follow predictable scenarios. Candidates who've rehearsed them start with a clear edge.",
            'fix' => "The most common scenarios, rehearsed with your tutor until they're easy.",
        ],
    ];

    $plan = $isFr ? [
        ['01', 'Vos 4 épreuves, mesurées', "Dès le premier cours, votre tuteur repère votre point fort et l'épreuve à sécuriser. Si vous partez de zéro, il démarre directement le programme A1."],
        ['02', 'Les scénarios du quotidien', 'Logement, santé, transports, achats : le vocabulaire du test est celui de votre vie.'],
        ['03', 'Des textes et des oraux corrigés', 'Chaque production revient avec ce qui vous coûte des points.'],
        ['04', 'Des cours en direct, 2 ou 4 h par semaine', 'En particulier ou en mini-groupe de 2 à 5 personnes, avec examens blancs dans votre espace élève.'],
    ] : [
        ['01', 'Your 4 sections, measured', "In your first class, your tutor spots your strongest section and the one to secure. If you're starting from zero, they go straight into the A1 programme."],
        ['02', 'Everyday scenarios', "Housing, health, transport, shopping: the test's vocabulary is your daily life."],
        ['03', 'Corrected writing and speaking', "Everything you produce comes back showing what's costing you marks."],
        ['04', 'Live classes, 2 or 4 hours a week', '1:1 or in a group of 2–5, with mock exams in your student portal.'],
    ];

    $facts = $isFr ? [
        ['fa-check', 'Les 4 épreuves travaillées'],
        ['fa-pen-nib', 'Textes corrigés'],
        ['fa-comments', "Simulations des 3 parties de l'oral"],
    ] : [
        ['fa-check', 'All 4 sections covered'],
        ['fa-pen-nib', 'Corrected writing'],
        ['fa-comments', 'Practice for all 3 parts of the oral'],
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
                "provider": {
                    "@type": "Organization",
                    "name": "<?php echo e($siteName); ?>",
                    "url": "https://fluencefrancaise.fr"
                },
                "courseMode": "online",
                <?php if (! ($isFr)): ?>
                "dateModified": "<?php echo e($updatedIso); ?>",
                <?php endif; ?>
                "url": "<?php echo e($canonicalUrl); ?>"
            },
            {
                "@type": "BreadcrumbList",
                "itemListElement": [
                    {
                        "@type": "ListItem",
                        "position": 1,
                        "name": "<?php echo e($isFr ? 'Accueil' : 'Home'); ?>",
                        "item": "<?php echo e($isFr ? 'https://fluencefrancaise.fr/fr' : 'https://fluencefrancaise.fr/en'); ?>"
                    },
                    {
                        "@type": "ListItem",
                        "position": 2,
                        "name": "<?php echo e($isFr ? 'Examens' : 'Exams'); ?>",
                        "item": "<?php echo e($isFr ? 'https://fluencefrancaise.fr/fr#exams' : 'https://fluencefrancaise.fr/en#exams'); ?>"
                    },
                    {
                        "@type": "ListItem",
                        "position": 3,
                        "name": "DELF A2",
                        "item": "<?php echo e($canonicalUrl); ?>"
                    }
                ]
            },
            {
                "@type": "FAQPage",
                "mainEntity": [
                    <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        {
                            "@type": "Question",
                            "name": <?php echo json_encode($faq['q'], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
                            "acceptedAnswer": {
                                "@type": "Answer",
                                "text": <?php echo json_encode(trim(preg_replace('/\s+/', ' ', strip_tags($faq['a']))), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>

                            }
                        }<?php if(!$loop->last): ?>,<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                ]
            }
        ]
    }
    </script>

    <?php echo $__env->make('partials.favicon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.delf-a2-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white text-ink">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="landing-page min-h-screen flex flex-col">
        <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (! ($isFr)): ?>
            <?php echo $__env->make('partials.delf-a2-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <?php echo $__env->make('partials.delf-a2-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</body>

</html><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/delf-a2.blade.php ENDPATH**/ ?>