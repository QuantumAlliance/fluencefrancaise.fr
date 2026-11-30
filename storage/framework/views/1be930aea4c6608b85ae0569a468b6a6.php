<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';
    $isFr = request()->is('fr*');

    $title = $isFr
        ? 'DELF A1, A2, B1, B2 : quel niveau pour vos démarches ?'
        : 'DELF Levels A1 to B2: Which One Do You Need?';
    $metaDesc = $isFr
        ? 'DELF A1 à B2 : quel diplôme pour la carte pluriannuelle, la carte de résident ou la naturalisation ? Notation, validité à vie et préparation en ligne.'
        : 'DELF A1 to B2: which diploma for a multi-year permit, resident card or French citizenship? Scoring, lifetime validity and live online preparation.';

    $canonicalUrl = $isFr ? 'https://fluencefrancaise.fr/fr/delf/' : 'https://fluencefrancaise.fr/en/delf/';
    $frUrl = 'https://fluencefrancaise.fr/fr/delf/';
    $enUrl = 'https://fluencefrancaise.fr/en/delf/';
    $homeUrl = $isFr ? '/fr' : '/en';

    $a2Url = $isFr ? '/fr/delf-a2/' : '/en/delf-a2/';
    $b1Url = $isFr ? '/fr/delf-b1/' : '/en/delf-b1/';
    $b2Url = $isFr ? '/fr/delf-b2/' : '/en/delf-b2/';
    $permitUrl = $isFr ? '/fr/titre-de-sejour-niveau-francais/' : '/en/french-residence-permit-language/';
    $a2Anchor = $permitUrl . ($isFr ? '#carte-pluriannuelle' : '#multi-year-permit');
    $b1Anchor = $permitUrl . ($isFr ? '#carte-de-resident' : '#resident-card');
    $citizenshipUrl = $isFr ? '/fr/test-francais-naturalisation/' : '/en/french-citizenship-language-test/';
    $cPermitUrl = $isFr ? '/fr/permis-c-suisse/' : '/en/c-permit-switzerland/';
    $swissUrl = $isFr ? '/fr/naturalisation-suisse/' : '/en/swiss-citizenship/';
    $fideUrl = $isFr ? '/fr/test-fide/' : '/en/fide-test/';
    $tcfUrl = $isFr ? '/fr/tcf-irn/' : '/en/tcf-irn/';
    $tefUrl = $isFr ? '/fr/tef-irn/' : '/en/tef-irn/';
    $compareUrl = $isFr ? '/fr/tcf-tef-ou-delf/' : '/en/tcf-vs-tef-vs-delf/';
    $contactUrl = $isFr ? '/fr/contact/' : '/en/contact/';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact/#referral';
    $feiSource = 'https://www.france-education-international.fr/delf-dalf';
    $digiSource = 'https://www.digischool.fr/articles/fle/deroulement-examen-delf/';
    $link = 'class="font-semibold text-[#0055A4] hover:underline"';
    $updatedIso = '2026-11-12';
    $updatedLabel = $isFr ? 'Mis à jour le 12 novembre 2026' : 'Updated 12 November 2026';

    $levels = $isFr ? [
        ['DELF A1', 'A1', 'Un premier diplôme, pour démarrer', null, null],
        ['DELF A2', 'A2', 'Carte de séjour pluriannuelle, permis C ordinaire en Suisse', $a2Url, 'DELF A2'],
        ['DELF B1', 'B1', 'Carte de résident, permis C anticipé et naturalisation en Suisse', $b1Url, 'DELF B1'],
        ['DELF B2', 'B2', 'Naturalisation française', $b2Url, 'DELF B2'],
    ] : [
        ['DELF A1', 'A1', 'A first diploma, to get started', null, null],
        ['DELF A2', 'A2', 'Multi-year residence permit; ordinary C permit in Switzerland', $a2Url, 'DELF A2'],
        ['DELF B1', 'B1', '10-year resident card; early C permit and citizenship in Switzerland', $b1Url, 'DELF B1'],
        ['DELF B2', 'B2', 'French citizenship', $b2Url, 'DELF B2'],
    ];

    $steps = $isFr ? [
        ['01', 'Le bon niveau', 'Nous partons de votre démarche pour fixer la cible.'],
        ['02', 'Vos 4 épreuves, mesurées', 'Dès le premier cours, votre tuteur repère votre point fort et l\'épreuve à sécuriser. Si vous partez de zéro, il démarre directement le programme A1.'],
        ['03', 'Des productions corrigées et des oraux simulés', 'C\'est là que se gagnent les points.'],
        ['04', 'Des cours en direct, 2 ou 4 h par semaine', 'En particulier ou en mini-groupe de 2 à 5 personnes, avec examens blancs dans votre espace élève.'],
    ] : [
        ['01', 'The right level', 'We start from your application to set the target.'],
        ['02', 'Your 4 sections, measured', 'In your first class, your tutor spots your strongest section and the one to secure. If you\'re starting from zero, they go straight into the A1 programme.'],
        ['03', 'Corrected writing and simulated orals', 'That\'s where the marks are won.'],
        ['04', 'Live classes, 2 or 4 hours a week', '1:1 or in a group of 2–5, with mock exams in your student portal.'],
    ];

    $faqs = $isFr ? [
        ['q' => 'Faut-il passer les niveaux du DELF dans l\'ordre ?', 'a' => 'Non. Chaque diplôme est indépendant. Vous vous inscrivez directement au niveau que vous visez.'],
        ['q' => 'Le DELF est-il accepté pour les titres de séjour et la naturalisation ?', 'a' => 'Oui, en France comme en Suisse, au niveau exigé par votre démarche.'],
        ['q' => 'Quelle différence entre le DELF et le DALF ?', 'a' => 'Le DELF couvre les niveaux A1 à B2. Le DALF couvre les niveaux avancés, C1 et C2, au-delà de ce que demandent les démarches de séjour et de nationalité.'],
        ['q' => 'Où passer le DELF ?', 'a' => 'Dans un centre d\'examen agréé : Alliances françaises, universités, instituts, en France et dans le monde. Chaque centre fixe ses dates de session.'],
        ['q' => 'Comment savoir quel niveau viser ?', 'a' => 'Partez du niveau exigé par votre démarche, dans le tableau ci-dessus. Votre premier cours situera ensuite chaque compétence face à ce niveau.'],
    ] : [
        ['q' => 'Do you have to take the DELF levels in order?', 'a' => 'No. Each diploma stands alone. You register directly for the level you want.'],
        ['q' => 'Is the DELF accepted for residence permits and citizenship?', 'a' => 'Yes, in France and in Switzerland, at the level your application requires.'],
        ['q' => 'What\'s the difference between the DELF and the DALF?', 'a' => 'The DELF covers A1 to B2. The DALF covers the advanced levels, C1 and C2, beyond what residence and citizenship applications ask for.'],
        ['q' => 'Where can I take the DELF?', 'a' => 'At an approved exam centre: Alliances Françaises, universities and institutes, in France and around the world. Each centre sets its own session dates.'],
        ['q' => 'How do I know which level to aim for?', 'a' => 'Start from the level your application requires, in the table above. Your first class then places each skill against that level.'],
    ];

    $faqSchema = [];
    foreach ($faqs as $faq) {
        $faqSchema[] = [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(preg_replace('/\s+/', ' ', strip_tags($faq['a'])))],
        ];
    }
    $schema = [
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
                '@type' => 'ItemList',
                'name' => $isFr ? 'Niveaux du DELF' : 'DELF levels',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'DELF A1'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'DELF A2', 'url' => 'https://fluencefrancaise.fr' . $a2Url],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'DELF B1', 'url' => 'https://fluencefrancaise.fr' . $b1Url],
                    ['@type' => 'ListItem', 'position' => 4, 'name' => 'DELF B2', 'url' => 'https://fluencefrancaise.fr' . $b2Url],
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => $isFr ? 'Accueil' : 'Home', 'item' => $isFr ? 'https://fluencefrancaise.fr/fr' : 'https://fluencefrancaise.fr/en'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $isFr ? 'Examens' : 'Exams', 'item' => $canonicalUrl],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'DELF', 'item' => $canonicalUrl],
                ],
            ],
            ['@type' => 'FAQPage', 'mainEntity' => $faqSchema],
        ],
    ];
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
    <script
        type="application/ld+json"><?php echo json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); ?></script>
    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.delf-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white text-ink">
    <div class="landing-page min-h-screen flex flex-col">
        <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (! ($isFr)): ?>
            <?php echo $__env->make('partials.delf-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <?php echo $__env->make('partials.delf-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</body>

</html><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/delf.blade.php ENDPATH**/ ?>