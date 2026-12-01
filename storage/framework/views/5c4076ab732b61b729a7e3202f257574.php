<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';
    $isFr = request()->is('fr*');

    $title = $isFr
        ? 'Titre de séjour 2026 : niveau de français exigé (A2, B1)'
        : 'French Residence Permit Language Requirement 2026: A2, B1';

    $metaDesc = $isFr
        ? 'Carte pluriannuelle : A2. Carte de résident : B1. Les niveaux de français exigés depuis 2026, les tests acceptés, les dispenses et comment vous préparer.'
        : 'Multi-year permit: A2. 10-year resident card: B1. The French levels required since 2026, which tests count, who is exempt and how to prepare online.';

    $canonicalUrl = $isFr
        ? 'https://fluencefrancaise.fr/fr/titre-de-sejour-niveau-francais/'
        : 'https://fluencefrancaise.fr/en/french-residence-permit-language/';
    $frUrl = 'https://fluencefrancaise.fr/fr/titre-de-sejour-niveau-francais/';
    $enUrl = 'https://fluencefrancaise.fr/en/french-residence-permit-language/';

    $homeUrl = $isFr ? '/fr' : '/en';
    $a2Id = $isFr ? 'carte-pluriannuelle' : 'multi-year-permit';
    $b1Id = $isFr ? 'carte-de-resident' : 'resident-card';
    $langUrl = $isFr ? '/fr/test-francais-naturalisation' : '/en/french-citizenship-language-test';
    $civicUrl = $isFr ? '/fr/examen-civique' : '/en/french-civic-exam';
    $tcfUrl = $isFr ? '/fr/tcf-irn' : '/en/tcf-irn';
    $tefUrl = $isFr ? '/fr/tef-irn' : '/en/tef-irn';
    $delfA2Url = $isFr ? '/fr/delf-a2' : '/en/delf-a2';
    $delfB1Url = $isFr ? '/fr/delf-b1' : '/en/delf-b1';
    $delfUrl = $isFr ? '/fr/delf' : '/en/delf';
    $compareUrl = $isFr ? '/fr/tcf-tef-ou-delf' : '/en/tcf-vs-tef-vs-delf';
    $contactUrl = $isFr ? '/fr/contact' : '/en/contact';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact#referral';
    $spCards = 'https://www.service-public.gouv.fr/particuliers/vosdroits/F34501';
    // Retain the published date until this revision is published.
    $updatedIso = '2026-11-12';
    $updatedLabel = $isFr ? 'Mis à jour le 12 novembre 2026' : 'Updated 12 November 2026';

    $link = 'class="font-semibold text-[#0055A4] hover:underline"';

    $faqs = $isFr ? [
        ['q' => 'Quel niveau de français pour la carte de résident en 2026 ?', 'a' => 'Le B1, depuis le 1er janvier 2026. Avant cette date, l\'A2 suffisait.'],
        ['q' => 'Faut-il un niveau de français pour la carte pluriannuelle ?', 'a' => 'Dans la plupart des cas, oui : depuis le 1er janvier 2026, le niveau A2 pour une première demande. Certaines catégories de cartes sont exclues.'],
        ['q' => 'Qui est dispensé ?', 'a' => 'Les personnes de 65 ans et plus. Pour une première carte pluriannuelle, les catégories exclues comprennent les titres hors CIR, la protection subsidiaire et le statut d\'apatride. Les cartes de résident suivent des règles différentes selon leur catégorie. Une dispense est aussi possible en cas de problème de santé ou de handicap qui empêche de passer le test, sur certificat médical.'],
        ['q' => 'Mon diplôme étranger en français est-il accepté ?', 'a' => 'Non. Un diplôme délivré par les autorités d\'un autre pays n\'est pas accepté, même si vos études étaient en français. Seuls les tests, les diplômes DELF et DALF, et certains diplômes français comptent.'],
        ['q' => 'Vaut-il mieux passer un test ou le DELF ?', 'a' => 'Le TCF IRN et le TEF IRN sont plus courts, mais valables 2 ans. Le DELF est plus long, mais valable à vie : utile si vous visez ensuite la carte de résident ou la nationalité.'],
        ['q' => 'Peut-on se préparer entièrement en ligne ?', 'a' => 'Oui. Nos cours se déroulent en direct sur Google Meet. Seul le test se passe dans un centre agréé.'],
    ] : [
        ['q' => 'What French level do you need for the 10-year resident card in 2026?', 'a' => 'B1, since 1 January 2026. Before that, A2 was enough.'],
        ['q' => 'Do you need French for the multi-year residence permit?', 'a' => 'In most cases, yes: since 1 January 2026, A2 for a first application. Some card categories are excluded.'],
        ['q' => 'Who is exempt?', 'a' => 'People aged 65 and over. For a first multi-year permit, excluded categories include permits outside the CIR, subsidiary protection and stateless status. Resident cards have different category-specific rules. An exemption is also possible if a health condition or disability prevents you from taking the test, with a medical certificate.'],
        ['q' => 'Is my foreign degree taught in French accepted?', 'a' => 'No. A diploma issued by another country\'s authorities isn\'t accepted, even if you studied in French. Only the tests, DELF and DALF diplomas, and certain French qualifications count.'],
        ['q' => 'Should I take a test or the DELF?', 'a' => 'The TCF IRN and TEF IRN are shorter but valid for 2 years. The DELF is longer but valid for life, which helps if you\'re aiming for the resident card or citizenship later.'],
        ['q' => 'Can I prepare fully online?', 'a' => 'Yes. Our classes run live on Google Meet. Only the test itself is taken at an approved centre.'],
    ];

    $levels = $isFr ? [
        ['Carte de séjour pluriannuelle (première demande)', 'A2', 'Pas de niveau exigé', null],
        ['Carte de résident (10 ans)', 'B1', 'A2', null],
        ['Naturalisation', 'B2', 'B1', $langUrl],
    ] : [
        ['Multi-year residence permit (first application)', 'A2', 'No level required', null],
        ['10-year resident card', 'B1', 'A2', null],
        ['Citizenship', 'B2', 'B1', $langUrl],
    ];

    $situations = $isFr ? [
        ['Rendez-vous médical', 'Prenez rendez-vous et décrivez un symptôme simple', 'Expliquez l\'historique du problème et posez vos questions'],
        ['Courrier administratif', 'Repérez la date, le lieu et la demande principale', 'Comprenez le contenu et répondez par écrit'],
        ['Travail', 'Échangez des informations simples avec vos collègues', 'Participez à une réunion sur un sujet connu'],
        ['École des enfants', 'Comprenez un mot de l\'enseignant', 'Discutez des progrès de votre enfant'],
    ] : [
        ['Doctor\'s appointment', 'Book it and describe a simple symptom', 'Explain the history of the problem and ask your questions'],
        ['Official letter', 'Find the date, place and main request', 'Understand the content and reply in writing'],
        ['Work', 'Swap simple information with colleagues', 'Take part in a meeting on a familiar topic'],
        ['Your child\'s school', 'Understand a note from the teacher', 'Discuss your child\'s progress'],
    ];

    $plan = $isFr ? [
        ['01', 'Le niveau de votre carte, vérifié', 'A2 ou B1 : nous partons du niveau exigé pour votre démarche.'],
        ['02', 'Votre niveau, mesuré dès le premier cours', 'Votre tuteur situe vos 4 compétences face à ce niveau. Si vous partez de zéro, il démarre directement le programme A1.'],
        ['03', 'Le bon test', 'TCF IRN, TEF IRN ou DELF : nous vous aidons à choisir selon votre calendrier, puis nous préparons ce format.'],
        ['04', 'Des cours en direct, 2 ou 4 h par semaine', 'En particulier ou en mini-groupe de 2 à 5 personnes, avec examens blancs dans votre espace élève.'],
    ] : [
        ['01', 'Your card\'s level, checked', 'A2 or B1: we start from the level your application requires.'],
        ['02', 'Your level, measured in your first class', 'Your tutor places your 4 skills against that target. If you\'re starting from zero, they go straight into the A1 programme.'],
        ['03', 'The right test', 'TCF IRN, TEF IRN or DELF: we help you choose based on your timeline, then train that format.'],
        ['04', 'Live classes, 2 or 4 hours a week', '1:1 or in a group of 2–5, with mock exams in your student portal.'],
    ];

    $facts = $isFr
        ? ['Préparation TCF IRN, TEF IRN et DELF', 'Du A1 au B2', 'Examens blancs dans votre espace élève']
        : ['TCF IRN, TEF IRN and DELF prep', 'A1 to B2', 'Mock exams in your student portal'];

    $jumps = $isFr ? [
        ['#niveaux', 'Niveaux'],
        ['#' . $a2Id, 'Carte pluriannuelle'],
        ['#' . $b1Id, 'Carte de résident'],
        ['#preuves', 'Preuves'],
        ['#preparation', 'Préparation'],
        ['#faq', 'FAQ'],
    ] : [
        ['#levels', 'Levels'],
        ['#' . $a2Id, 'Multi-year A2'],
        ['#' . $b1Id, 'Resident card'],
        ['#proof', 'Proof'],
        ['#prepare', 'Preparation'],
        ['#faq', 'FAQ'],
    ];

    $levelsId = $isFr ? 'niveaux' : 'levels';
    $proofId = $isFr ? 'preuves' : 'proof';
    $prepareId = $isFr ? 'preparation' : 'prepare';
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

    <?php
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebPage',
                    'name' => $title,
                    'description' => $metaDesc,
                    'url' => $canonicalUrl,
                    'inLanguage' => $isFr ? 'fr' : 'en',
                    'dateModified' => $updatedIso,
                    'publisher' => ['@type' => 'Organization', 'name' => $siteName, 'url' => 'https://fluencefrancaise.fr'],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => $isFr ? 'Accueil' : 'Home', 'item' => $isFr ? 'https://fluencefrancaise.fr/fr/' : 'https://fluencefrancaise.fr/en/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'France', 'item' => $isFr ? 'https://fluencefrancaise.fr/fr/' : 'https://fluencefrancaise.fr/en/'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $isFr ? 'Titre de séjour' : 'Residence permits', 'item' => $canonicalUrl],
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

    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.french-residence-permit-language-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white text-slate-800 font-sans selection:bg-[#0055A4] selection:text-white">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="landing-page min-h-screen flex flex-col justify-between">
        <div>
            <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <?php if (! ($isFr)): ?>
                <?php echo $__env->make('partials.french-residence-permit-language-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
                <?php echo $__env->make('partials.french-residence-permit-language-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        </div>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</body>

</html><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/french-residence-permit-language.blade.php ENDPATH**/ ?>