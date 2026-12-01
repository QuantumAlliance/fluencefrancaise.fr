<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';
    $isFr = request()->is('fr*');

    $title = $isFr
        ? 'TCF, TEF ou DELF : quel test de français choisir en 2026 ?'
        : 'TCF vs TEF vs DELF: Which French Test Should You Take?';

    $metaDesc = $isFr
        ? 'TCF IRN, TEF IRN ou DELF pour votre titre de séjour ou la naturalisation ? Validité, format, notation comparés, et le bon choix en 3 questions.'
        : 'TCF IRN, TEF IRN or DELF for your residence card or French citizenship? Validity, format and scoring compared, and the right choice in 3 questions.';

    $canonicalUrl = $isFr ? 'https://fluencefrancaise.fr/fr/tcf-tef-ou-delf/' : 'https://fluencefrancaise.fr/en/tcf-vs-tef-vs-delf/';
    $frUrl = 'https://fluencefrancaise.fr/fr/tcf-tef-ou-delf/';
    $enUrl = 'https://fluencefrancaise.fr/en/tcf-vs-tef-vs-delf/';

    $homeUrl = $isFr ? '/fr' : '/en';
    $delfUrl = $isFr ? '/fr/delf/' : '/en/delf/';
    $tcfUrl = $isFr ? '/fr/tcf-irn/' : '/en/tcf-irn/';
    $tefUrl = $isFr ? '/fr/tef-irn/' : '/en/tef-irn/';
    $delfA2Url = $isFr ? '/fr/delf-a2/' : '/en/delf-a2/';
    $delfB1Url = $isFr ? '/fr/delf-b1/' : '/en/delf-b1/';
    $delfB2Url = $isFr ? '/fr/delf-b2/' : '/en/delf-b2/';
    $fideUrl = $isFr ? '/fr/test-fide/' : '/en/fide-test/';
    $civicUrl = $isFr ? '/fr/examen-civique/' : '/en/french-civic-exam/';
    $permitUrl = $isFr ? '/fr/titre-de-sejour-niveau-francais/#carte-pluriannuelle' : '/en/french-residence-permit-language/#multi-year-permit';
    $residentUrl = $isFr ? '/fr/titre-de-sejour-niveau-francais/#carte-de-resident' : '/en/french-residence-permit-language/#resident-card';
    $citizenshipUrl = $isFr ? '/fr/test-francais-naturalisation/' : '/en/french-citizenship-language-test/';
    $contactUrl = $isFr ? '/fr/contact/' : '/en/contact/';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact/#referral';
    // Retain the published date until this revision is published.
    $updatedIso = '2026-11-12';
    $updatedLabel = $isFr ? 'Mis à jour le 12 novembre 2026' : 'Updated 12 November 2026';

    $faqs = $isFr ? [
        [
            'q' => 'Le TCF tout public est-il accepté pour la naturalisation ?',
            'a' => 'Pour vos démarches de séjour et de nationalité, préparez le TCF IRN, la version conçue pour l\'intégration, la résidence et la nationalité. En cas de doute sur un autre format, vérifiez auprès de votre préfecture avant de vous inscrire.',
        ],
        [
            'q' => 'Puis-je utiliser un ancien résultat de TCF ou de TEF ?',
            'a' => 'Seulement s\'il a moins de 2 ans et qu\'il montre le niveau exigé aujourd\'hui. Un ancien B1 ne suffit plus pour une naturalisation demandée depuis 2026.',
        ],
        [
            'q' => 'Le DELF est-il plus difficile que le TCF ?',
            'a' => 'Pas forcément. Il est plus long et comporte des productions plus développées. En contrepartie, sa notation globale pardonne davantage un point faible.',
        ],
        [
            'q' => 'Je ne connais pas mon niveau. Par où commencer ?',
            'a' => 'Par votre premier cours. Votre tuteur mesure vos 4 compétences, puis vous aide à choisir le test.',
        ],
    ] : [
        [
            'q' => 'Is the TCF Tout Public accepted for citizenship?',
            'a' => 'For residence and citizenship applications, prepare the TCF IRN, the version built for integration, residence and citizenship. If you\'re unsure about another format, check with your préfecture before you book.',
        ],
        [
            'q' => 'Can I use an old TCF or TEF result?',
            'a' => 'Only if it\'s under 2 years old and shows the level required today. An old B1 is no longer enough for a citizenship application filed since 2026.',
        ],
        [
            'q' => 'Is the DELF harder than the TCF?',
            'a' => 'Not necessarily. It\'s longer and asks for more developed writing and speaking. In return, its overall scoring is more forgiving of 1 weak section.',
        ],
        [
            'q' => 'I don\'t know my level. Where do I start?',
            'a' => 'With your first class. Your tutor measures all 4 skills, then helps you pick the test.',
        ],
    ];

    $rows = $isFr ? [
        ['Type', 'Test', 'Test', 'Diplôme'],
        ['Organisme', 'France Éducation international', 'Le français des affaires (CCI Paris Île-de-France)', 'France Éducation international'],
        ['Format', '4 épreuves, 1 h 35', '4 épreuves obligatoires, 1 session', '4 épreuves : de 1 h 40 (A2) à 2 h 30 (B2) d\'écrit, plus l\'oral'],
        ['Résultat', 'Un niveau par compétence + niveau global', 'Un niveau par compétence + niveau global', 'Diplôme si 50/100, avec 5/25 minimum par épreuve'],
        ['Validité', '2 ans', '2 ans', 'À vie'],
        ['Sessions', 'Fréquentes dans de nombreux centres', 'Fréquentes dans de nombreux centres', 'À dates fixes, selon chaque centre'],
        ['Accepté pour', 'Carte pluriannuelle, carte de résident, naturalisation', 'Carte pluriannuelle, carte de résident, naturalisation', 'Les mêmes, en France et en Suisse'],
    ] : [
        ['Type', 'Test', 'Test', 'Diploma'],
        ['Run by', 'France Éducation international', 'Le français des affaires (Paris Chamber of Commerce)', 'France Éducation international'],
        ['Format', '4 sections, 1 h 35', '4 compulsory sections, 1 session', '4 sections: 1 h 40 (A2) to 2 h 30 (B2) written, plus the oral'],
        ['Result', 'A level per skill + overall level', 'A level per skill + overall level', 'Diploma at 50/100, with at least 5/25 per section'],
        ['Valid for', '2 years', '2 years', 'Life'],
        ['Sessions', 'Frequent, at many centres', 'Frequent, at many centres', 'Fixed dates, set by each centre'],
        ['Accepted for', 'Multi-year permit, resident card, citizenship', 'Multi-year permit, resident card, citizenship', 'The same, in France and Switzerland'],
    ];

    $questions = $isFr ? [
        [
            '01',
            'Vivez-vous en France ou en Suisse ?',
            'En Suisse romande, regardez d\'abord le test fide, conçu pour les démarches suisses. Le DELF y est aussi accepté. Le TCF IRN et le TEF IRN sont faits pour les démarches françaises.',
        ],
        [
            '02',
            'Votre calendrier est-il sûr ?',
            'Si vous déposez votre dossier bientôt et que tout est prêt, un test valable 2 ans suffit. Si l\'instruction peut traîner, ou si vous visez une autre démarche ensuite (carte de résident, puis nationalité), un diplôme à vie vous évite de repasser un test.',
        ],
        [
            '03',
            'Quel est votre profil de compétences ?',
            'Le TCF et le TEF notent chaque compétence séparément et indiquent aussi un niveau global. Le DELF additionne les points : un point fort peut compenser un point plus faible, tant qu\'aucune épreuve ne descend sous 5 sur 25. Les règles de notation diffèrent d\'un examen à l\'autre.',
        ],
    ] : [
        [
            '01',
            'Do you live in France or Switzerland?',
            'In French-speaking Switzerland, look first at the fide test, built for Swiss applications. The DELF is accepted there too. The TCF IRN and TEF IRN are designed for French applications.',
        ],
        [
            '02',
            'Is your timeline certain?',
            'If you\'re filing soon and everything\'s ready, a test valid for 2 years is enough. If processing could drag on, or you\'re planning another application later (resident card, then citizenship), a lifetime diploma saves you from retaking a test.',
        ],
        [
            '03',
            'What\'s your skill profile?',
            'The TCF and TEF report each skill separately and also indicate an overall level. The DELF adds up the points, so a strong section can make up for a weaker one, as long as none drops below 5 out of 25. The scoring rules differ between exams.',
        ],
    ];

    $levels = $isFr ? [
        ['Carte de séjour pluriannuelle', $permitUrl, 'A2'],
        ['Carte de résident', $residentUrl, 'B1'],
        ['Naturalisation', $citizenshipUrl, 'B2'],
    ] : [
        ['Multi-year residence permit', $permitUrl, 'A2'],
        ['10-year resident card', $residentUrl, 'B1'],
        ['French citizenship', $citizenshipUrl, 'B2'],
    ];

    $prep = $isFr ? [
        ['fa-layer-group', 'Les 3 formats', 'Nous préparons le TCF IRN, le TEF IRN et le DELF.'],
        ['fa-compass', 'Le bon test', 'Votre tuteur vous aide à choisir celui qui convient à votre dossier.'],
        ['fa-bullseye', 'Le format exact', 'Puis vous vous entraînez sur le format que vous allez passer.'],
        ['fa-video', '2 ou 4 heures par semaine', 'En direct, en particulier ou en mini-groupe, après la mesure de vos 4 compétences.'],
    ] : [
        ['fa-layer-group', 'All 3 formats', 'We prepare the TCF IRN, the TEF IRN and the DELF.'],
        ['fa-compass', 'The right test', 'Your tutor helps you pick the one that suits your application.'],
        ['fa-bullseye', 'That exact format', 'Then you train on the format you will actually sit.'],
        ['fa-video', '2 or 4 hours a week', 'Live, 1:1 or in a small group, after all 4 skills are measured.'],
    ];

    $jumps = $isFr ? [
        ['#comparison', 'Comparatif'],
        ['#questions', '3 questions'],
        ['#levels', 'Niveaux'],
        ['#prepare', 'Notre préparation'],
        ['#faq', 'FAQ'],
    ] : [
        ['#comparison', 'Comparison'],
        ['#questions', '3 questions'],
        ['#levels', 'Levels'],
        ['#prepare', 'Our preparation'],
        ['#faq', 'FAQ'],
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
    <meta property="og:type" content="article">
    <meta property="og:title" content="<?php echo e($title); ?>">
    <meta property="og:description" content="<?php echo e($metaDesc); ?>">
    <meta property="og:url" content="<?php echo e($canonicalUrl); ?>">
    <meta property="og:site_name" content="<?php echo e($siteName); ?>">

    <?php
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Article',
                    'headline' => $title,
                    'description' => $metaDesc,
                    'dateModified' => $updatedIso,
                    'author' => ['@type' => 'Organization', 'name' => $siteName, 'url' => 'https://fluencefrancaise.fr'],
                    'publisher' => ['@type' => 'Organization', 'name' => $siteName, 'url' => 'https://fluencefrancaise.fr'],
                    'mainEntityOfPage' => $canonicalUrl,
                    'inLanguage' => $isFr ? 'fr' : 'en',
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => $isFr ? 'Accueil' : 'Home', 'item' => $isFr ? 'https://fluencefrancaise.fr/fr/' : 'https://fluencefrancaise.fr/en/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Guides', 'item' => $isFr ? 'https://fluencefrancaise.fr/fr/' : 'https://fluencefrancaise.fr/en/'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $isFr ? 'TCF, TEF ou DELF' : 'TCF, TEF or DELF', 'item' => $canonicalUrl],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => array_map(fn($faq) => [
                        '@type' => 'Question',
                        'name' => $faq['q'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => trim(preg_replace('/\s+/', ' ', strip_tags($faq['a']))),
                        ],
                    ], $faqs),
                ],
            ],
        ];
    ?>
    <script
        type="application/ld+json"><?php echo json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>

    <?php echo $__env->make('partials.favicon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.tcf-vs-tef-vs-delf-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white text-ink">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="landing-page min-h-screen flex flex-col">
        <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (! ($isFr)): ?>
            <?php echo $__env->make('partials.tcf-vs-tef-vs-delf-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <?php echo $__env->make('partials.tcf-vs-tef-vs-delf-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</body>

</html><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/tcf-vs-tef-vs-delf.blade.php ENDPATH**/ ?>