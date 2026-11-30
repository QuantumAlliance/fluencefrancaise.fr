<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';

    // Determine language based on current URL prefix
    $isFr = request()->is('fr*');

    // Page metadata
    $title = $isFr
        ? 'Naturalisation suisse : conditions et niveau de français'
        : 'Swiss Citizenship 2026: Requirements and Language Level';

    $metaDesc = $isFr
        ? 'Naturalisation suisse ordinaire : permis C, 10 ans de séjour, B1 à l\'oral et A2 à l\'écrit. Conditions, preuves de langue et préparation en ligne.'
        : 'Swiss citizenship by ordinary naturalisation: a C permit, 10 years of residence, B1 spoken and A2 written. Requirements, language proof and online prep.';

    $canonicalUrl = $isFr ? 'https://fluencefrancaise.fr/fr/naturalisation-suisse/' : 'https://fluencefrancaise.fr/en/swiss-citizenship/';
    $frUrl = 'https://fluencefrancaise.fr/fr/naturalisation-suisse/';
    $enUrl = 'https://fluencefrancaise.fr/en/swiss-citizenship/';

    $cPermitUrl = $isFr ? '/fr/permis-c-suisse/' : '/en/c-permit-switzerland/';
    $fideUrl = $isFr ? '/fr/test-fide' : '/en/fide-test';
    $delfUrl = $isFr ? '/fr/delf' : '/en/delf';
    $delfB1Url = $isFr ? '/fr/delf-b1' : '/en/delf-b1';
    $contactUrl = $isFr ? '/fr/contact' : '/en/contact';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact/#referral';
    $genevaSource = 'https://www.ge.ch/devenir-suisse';
    $richmondSource = 'https://www.richmondchambers.ch/swiss-settlement-citizenship/swiss-citizenship-by-naturalisation';
    $link = 'class="font-semibold text-[#0055A4] hover:underline"';
    // Retain the published date until this revision is published.
    $updatedIso = '2026-11-12';
    $updatedLabel = $isFr ? 'Mis à jour le 12 novembre 2026' : 'Updated 12 November 2026';

    $faqs = $isFr ? [
        ['q' => 'Combien d\'années faut-il pour demander la nationalité suisse ?', 'a' => 'Au moins 10 ans de séjour en Suisse, dont 3 dans les 5 ans avant la demande. Les années passées en Suisse entre 8 et 18 ans comptent double, mais vous devez y avoir réellement vécu au moins 6 ans. Le canton fixe en plus une durée minimale chez lui.'],
        ['q' => 'Faut-il un permis C pour la naturalisation ?', 'a' => 'Pour la naturalisation ordinaire, oui. Le permis C est obligatoire et doit rester valable pendant toute la procédure. La naturalisation facilitée n\'exige pas forcément de permis C.'],
        ['q' => 'Le test fide est-il obligatoire ?', 'a' => 'Il faut prouver votre niveau. Le test fide est un moyen de le faire. Un DELF ou un DALF, votre langue maternelle ou votre scolarité peuvent aussi être acceptés.'],
        ['q' => 'Quel est le canton le plus facile pour la naturalisation ?', 'a' => 'Aucun classement officiel n\'existe. Les cantons diffèrent sur la durée de séjour sur place, le niveau de langue et la forme de l\'examen de connaissances. Ce qui compte, ce sont les règles du canton où vous vivez.'],
        ['q' => 'Le niveau A2 à l\'oral suffit-il ?', 'a' => 'Non. Le minimum fédéral est B1 à l\'oral. L\'A2 à l\'oral correspond au <a href="' . $cPermitUrl . '" class="font-semibold text-[#0055A4] hover:underline">permis C ordinaire</a>, pas à la naturalisation.'],
    ] : [
        ['q' => 'How many years does it take to get Swiss citizenship?', 'a' => 'At least 10 years of residence in Switzerland, including 3 of the 5 years before you apply. Years spent in Switzerland between ages 8 and 18 count double, but you must have actually lived there for at least 6 years. Your canton also sets its own minimum residence.'],
        ['q' => 'Do you need a C permit for Swiss citizenship?', 'a' => 'For ordinary naturalisation, yes. The C permit is required and must stay valid throughout the procedure. Facilitated naturalisation does not necessarily require a C permit.'],
        ['q' => 'Is the fide test compulsory?', 'a' => 'You have to prove your level. The fide test is one way to do it. A DELF or DALF, your mother tongue or your schooling may also be accepted.'],
        ['q' => 'What\'s the easiest canton to get Swiss citizenship?', 'a' => 'There\'s no official ranking. Cantons differ on local residence periods, language level and the format of the knowledge check. What matters is the rules of the canton you live in.'],
        ['q' => 'Is A2 speaking enough?', 'a' => 'No. The federal minimum is B1 spoken. A2 spoken is the level for an <a href="/en/c-permit-switzerland/" class="font-semibold text-[#0055A4] hover:underline">ordinary C permit</a>, not for citizenship.'],
    ];

    $requirements = $isFr ? [
        ['Permis', 'cpermit', 'Permis C', ', valable pendant toute la procédure'],
        ['Séjour en Suisse', 'text', '10 ans au moins, dont 3 dans les 5 ans avant la demande. Les années entre 8 et 18 ans comptent double, mais vous devez avoir réellement vécu en Suisse au moins 6 ans'],
        ['Séjour dans le canton', 'text', 'Fixé par chaque canton, en général de 2 à 5 ans'],
        ['Intégration', 'text', 'Respect de l\'ordre public et des valeurs de la Constitution, participation à la vie économique ou à une formation'],
        ['Langue', 'text', 'B1 à l\'oral et A2 à l\'écrit au minimum, dans la langue de votre canton'],
        ['Connaissances', 'text', 'Bonne connaissance de la vie en Suisse : géographie, histoire, politique, société'],
    ] : [
        ['Permit', 'cpermit', 'A C permit', ', valid throughout the procedure'],
        ['Residence in Switzerland', 'text', 'At least 10 years, including 3 of the 5 years before you apply. Years between ages 8 and 18 count double, but you must have actually lived in Switzerland for at least 6 years'],
        ['Residence in your canton', 'text', 'Set by each canton, usually 2 to 5 years'],
        ['Integration', 'text', 'Respect for public order and constitutional values, taking part in working life or education'],
        ['Language', 'text', 'At least B1 spoken and A2 written, in your canton\'s language'],
        ['Knowledge', 'text', 'Familiarity with life in Switzerland: geography, history, politics, society'],
    ];

    $steps = $isFr ? [
        ['01', 'La cible de votre canton', 'Nous vérifions le niveau exigé à l\'oral et à l\'écrit là où vous vivez.'],
        ['02', 'Votre oral, mesuré au premier cours', 'Votre tuteur situe votre expression et votre compréhension face au B1.'],
        ['03', 'Le test, puis l\'entretien', null],
        ['04', 'Des cours en direct, 2 ou 4 h par semaine', 'En particulier ou en mini-groupe de 2 à 5 personnes, avec notes et exercices dans votre espace élève.'],
    ] : [
        ['01', 'Your canton\'s target', 'We check the spoken and written level required where you live.'],
        ['02', 'Your speaking, measured in your first class', 'Your tutor places your speaking and listening against B1.'],
        ['03', 'The test, then the interview', null],
        ['04', 'Live classes, 2 or 4 hours a week', '1:1 or in a group of 2–5, with notes and practice in your student portal.'],
    ];

    $faqSchema = [];
    foreach ($faqs as $faq) {
        $faqSchema[] = [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => trim(preg_replace('/\s+/', ' ', strip_tags($faq['a']))),
            ],
        ];
    }
    $webPageSchema = [
        '@type' => 'WebPage',
        'name' => $title,
        'description' => $metaDesc,
        'url' => $canonicalUrl,
        'inLanguage' => $isFr ? 'fr' : 'en',
        'publisher' => ['@type' => 'Organization', 'name' => $siteName, 'url' => 'https://fluencefrancaise.fr'],
    ];
    if (!$isFr) {
        $webPageSchema['dateModified'] = $updatedIso;
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            $webPageSchema,
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => $isFr ? 'Accueil' : 'Home', 'item' => $isFr ? 'https://fluencefrancaise.fr/fr' : 'https://fluencefrancaise.fr/en'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $isFr ? 'Suisse' : 'Switzerland', 'item' => $isFr ? 'https://fluencefrancaise.fr/fr' : 'https://fluencefrancaise.fr/en'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $isFr ? 'Naturalisation' : 'Citizenship', 'item' => $canonicalUrl],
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

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo e($title); ?>">
    <meta property="og:description" content="<?php echo e($metaDesc); ?>">
    <meta property="og:url" content="<?php echo e($canonicalUrl); ?>">
    <meta property="og:site_name" content="<?php echo e($siteName); ?>">

    <script type="application/ld+json"><?php echo json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); ?></script>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS (Vite build) -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.swiss-citizenship-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="bg-white text-slate-800 font-sans antialiased selection:bg-[#0055A4] selection:text-white">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="min-h-screen flex flex-col justify-between">
        <div>
            <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <?php if (! ($isFr)): ?>
                <?php echo $__env->make('partials.swiss-citizenship-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
                <?php echo $__env->make('partials.swiss-citizenship-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        </div>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

</body>

</html><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/swiss-citizenship.blade.php ENDPATH**/ ?>