<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';

    // Determine language based on current URL prefix
    $isFr = request()->is('fr*');

    // Page metadata
    $title = $isFr
        ? 'Test de français naturalisation 2026 : le niveau B2 exigé'
        : 'French Citizenship Language Test 2026: B2 Now Required';

    $metaDesc = $isFr
        ? 'Depuis 2026, la naturalisation exige le niveau B2 à l\'oral et à l\'écrit. Les tests acceptés, leur validité et comment atteindre le B2 en ligne.'
        : 'Since January 2026, French citizenship requires B2 French, spoken and written. See which tests count, how long results last and how to reach B2 online.';

    $canonicalUrl = $isFr ? 'https://fluencefrancaise.fr/fr/test-francais-naturalisation/' : 'https://fluencefrancaise.fr/en/french-citizenship-language-test/';
    $frUrl = 'https://fluencefrancaise.fr/fr/test-francais-naturalisation/';
    $enUrl = 'https://fluencefrancaise.fr/en/french-citizenship-language-test/';
    $tcfUrl = $isFr ? '/fr/tcf-irn/' : '/en/tcf-irn/';
    $tefUrl = $isFr ? '/fr/tef-irn/' : '/en/tef-irn/';
    $delfB2Url = $isFr ? '/fr/delf-b2/' : '/en/delf-b2/';
    $compareUrl = $isFr ? '/fr/tcf-tef-ou-delf/' : '/en/tcf-vs-tef-vs-delf/';
    $civicUrl = $isFr ? '/fr/examen-civique/' : '/en/french-civic-exam/';
    $guideUrl = $isFr ? '/fr/naturalisation-francaise/' : '/en/french-citizenship/';
    $permitUrl = $isFr ? '/fr/titre-de-sejour-niveau-francais/' : '/en/french-residence-permit-language/';
    $contactUrl = $isFr ? '/fr/contact/' : '/en/contact/';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact/#referral';
    $spDomain = 'https://www.service-public.gouv.fr';
    $spCitizenship = $spDomain . '/particuliers/vosdroits/F2213';
    $spCards = $spDomain . '/particuliers/vosdroits/N110';
    $link = 'class="font-semibold text-[#0055A4] hover:underline"';

    // Retain the published update date until this revision is published.
    $updatedIso = '2026-11-12';
    $updatedLabel = $isFr ? 'Mis à jour le 12 novembre 2026' : 'Updated 12 November 2026';

    // FAQ Data
    $faqs = $isFr ? [
        ['q' => 'Le niveau B1 suffit-il encore pour la naturalisation ?', 'a' => 'Seulement pour les dossiers déposés avant le 1er janvier 2026. Pour toute nouvelle demande, c\'est le B2, à l\'oral et à l\'écrit.'],
        ['q' => 'Existe-t-il un test gratuit avec certificat valable pour la naturalisation ?', 'a' => 'Non. Les tests en ligne gratuits servent seulement à vous situer. Seuls le TCF, le TEF, le DELF, le DALF ou certains diplômes français sont acceptés dans un dossier.'],
        ['q' => 'Combien coûte le test de français pour la naturalisation ?', 'a' => 'Chaque centre agréé fixe son tarif. Pour le TCF IRN ou le TEF IRN, comptez généralement entre 130 et 210 €. Une nouvelle tentative est facturée à nouveau.'],
        ['q' => 'Peut-on passer le test de français en ligne ?', 'a' => 'Non. Le TCF, le TEF et le DELF se passent dans un centre agréé. La préparation, elle, peut se faire entièrement en ligne.'],
        ['q' => 'Mon diplôme étranger en français me dispense-t-il du test ?', 'a' => 'Non. Un diplôme délivré par un autre pays ne compte pas, même si vos études étaient en français. En dehors du TCF et du TEF, seuls les diplômes français ou un diplôme attestant votre niveau de français au B2 ou plus sont acceptés.'],
        ['q' => 'Qui est dispensé du test de français ?', 'a' => 'Les personnes dont le handicap ou l\'état de santé rend l\'évaluation impossible, sur certificat médical. Et, pour la naturalisation, les réfugiés ou apatrides de plus de 70 ans résidant en France depuis au moins 15 ans avec un titre de séjour. Vérifiez votre situation sur <a href="' . $spCitizenship . '" target="_blank" rel="noopener" class="font-semibold text-[#0055A4] hover:underline">service-public.fr</a>.'],
        ['q' => 'Ces règles valent-elles pour la nationalité par mariage ?', 'a' => 'En partie. Depuis le 1er janvier 2026, la nationalité par mariage exige aussi le B2 à l\'oral et à l\'écrit. Mais elle passe par une déclaration : pas d\'examen civique, un entretien d\'assimilation à la place. Consultez notre <a href="' . $guideUrl . '" class="font-semibold text-[#0055A4] hover:underline">guide de la naturalisation française</a>.'],
    ] : [
        ['q' => 'Is B1 still enough for French citizenship?', 'a' => 'Only for applications filed before 1 January 2026. Any new application needs B2, spoken and written.'],
        ['q' => 'Is there a free French test with a certificate for citizenship?', 'a' => 'No. Free online tests only tell you where you stand. Only the TCF, TEF, DELF, DALF or certain French qualifications are accepted in an application.'],
        ['q' => 'How much does the French citizenship language test cost?', 'a' => 'Each approved centre sets its own price. For the TCF IRN or TEF IRN, expect roughly €130–210. A retake is charged again.'],
        ['q' => 'Can I take the test online?', 'a' => 'No. The TCF, TEF and DELF are taken at an approved centre. The preparation can be fully online.'],
        ['q' => 'Does my foreign degree taught in French exempt me?', 'a' => 'No. A degree issued by another country doesn\'t count, even if it was taught in French. Besides the TCF and TEF, only French qualifications or a diploma certifying your French at B2 or above are accepted.'],
        ['q' => 'Who is exempt from the language test?', 'a' => 'People whose disability or health makes testing impossible, with a medical certificate. Also, for naturalisation, refugees or stateless people over 70 who have lived in France for at least 15 years with a residence permit. Check your case on <a href="' . $spCitizenship . '" target="_blank" rel="noopener" class="font-semibold text-[#0055A4] hover:underline">service-public.fr</a>.'],
        ['q' => 'Do these rules apply to citizenship through marriage?', 'a' => 'Partly. Since 1 January 2026, citizenship through marriage also requires B2, spoken and written. But it goes through a declaration: no civic exam, and an assimilation interview instead. See our <a href="' . $guideUrl . '" class="font-semibold text-[#0055A4] hover:underline">French citizenship guide</a>.'],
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
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $isFr ? 'Naturalisation' : 'Citizenship', 'item' => $canonicalUrl],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => array_map(fn ($faq) => [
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
    <script type="application/ld+json"><?php echo json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>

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
    <?php echo $__env->make('partials.citizenship-language-test-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="bg-white text-slate-800 font-sans antialiased selection:bg-[#0055A4] selection:text-white">

    <div class="min-h-screen flex flex-col justify-between">
        <div>
            <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <?php if (! ($isFr)): ?>
                <?php echo $__env->make('partials.citizenship-language-test-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
                <?php echo $__env->make('partials.citizenship-language-test-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        </div>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

</body>

</html>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/citizenship-language-test.blade.php ENDPATH**/ ?>