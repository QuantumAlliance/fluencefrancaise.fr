<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';

    // Determine language based on current URL prefix
    $isFr = request()->is('fr*');

    // Page metadata according to Spec Page 02
    $title = $isFr
        ? "TCF IRN 2026 : format, notation et préparation en ligne"
        : "TCF IRN 2026: Format, Scoring and Online Preparation";

    $metaDesc = $isFr
        ? "TCF IRN 2026 : 4 épreuves, 1 h 35, niveau B2 pour la naturalisation. Format détaillé, pièges à éviter et préparation en ligne avec un tuteur."
        : "TCF IRN in 2026: 4 sections, 1 h 35, and B2 now required for French citizenship. Full format, common traps and live online prep with a tutor.";

    $canonicalUrl = $isFr ? 'https://fluencefrancaise.fr/fr/tcf-irn/' : 'https://fluencefrancaise.fr/en/tcf-irn/';
    $frUrl = 'https://fluencefrancaise.fr/fr/tcf-irn/';
    $enUrl = 'https://fluencefrancaise.fr/en/tcf-irn/';
    $permitUrl = $isFr ? '/fr/titre-de-sejour-niveau-francais/' : '/en/french-residence-permit-language/';
    $langUrl = $isFr ? '/fr/test-francais-naturalisation/' : '/en/french-citizenship-language-test/';
    $civicUrl = $isFr ? '/fr/examen-civique/' : '/en/french-civic-exam/';
    $compareUrl = $isFr ? '/fr/tcf-tef-ou-delf/' : '/en/tcf-vs-tef-vs-delf/';
    $delfB2Url = $isFr ? '/fr/delf-b2/' : '/en/delf-b2/';
    $link = 'class="font-semibold text-[#0055A4] hover:underline"';

    // Visible "Updated" date, also used as schema dateModified. Use the real publish date.
    $updatedIso = '2026-11-11';
    $updatedLabel = $isFr ? 'Mis à jour le 11 novembre 2026' : 'Updated 11 November 2026';

    $facts = $isFr
        ? ['4 compétences travaillées', 'Examens blancs dans votre espace élève', 'Notes de cours après chaque séance']
        : ['All 4 skills covered', 'Mock exams in your student portal', 'Class notes after every session'];

    // FAQ Data
    $faqs = $isFr ? [
        [
            'q' => "Le TCF IRN est-il accepté pour la naturalisation ?",
            'a' => "Oui. L'attestation doit avoir moins de 2 ans et montrer un niveau global B2, selon les règles de notation du TCF IRN. Pour les dossiers déposés avant le 1er janvier 2026, l'ancien niveau B1 s'applique."
        ],
        [
            'q' => "Combien de temps l'attestation est-elle valable ?",
            'a' => '2 ans à compter de la délivrance de votre attestation. Si votre calendrier est incertain, regardez aussi le <a href="/fr/delf-b2/" class="font-semibold text-[#0055A4] hover:underline">DELF B2</a> : c\'est un diplôme, et il n\'expire jamais.'
        ],
        [
            'q' => "Quelle différence entre le TCF IRN et le TCF tout public ?",
            'a' => "Le TCF IRN est la version conçue pour l'intégration, la résidence et la nationalité en France. Il évalue de A1 à B2, les niveaux demandés pour ces démarches. Le TCF tout public sert surtout aux études et au travail."
        ],
        [
            'q' => "Combien de temps faut-il pour passer de B1 à B2 ?",
            'a' => "Il n'existe pas de durée universelle. Tout dépend de votre écart, épreuve par épreuve : un candidat B2 à l'écrit et B1 à l'oral n'a pas le même chemin qu'un candidat B1 partout. Votre premier cours sert à l'estimer."
        ],
        [
            'q' => "Peut-on passer le TCF IRN en ligne ?",
            'a' => "Non. Le test se passe dans un centre agréé. La préparation, elle, se fait entièrement en ligne, en direct avec votre tuteur."
        ],
        [
            'q' => "Peut-on repasser le TCF IRN ?",
            'a' => "Oui, et chaque tentative est payante. Votre centre vous indique quand vous pouvez vous réinscrire. Mieux vaut s'inscrire quand vos examens blancs atteignent le niveau visé dans les 4 épreuves."
        ],
        [
            'q' => "Fluence Française fait-elle passer le TCF IRN ?",
            'a' => "Non. Nous préparons au test ; l'inscription se fait auprès d'un centre agréé par France Éducation international."
        ]
    ] : [
        [
            'q' => "Is the TCF IRN accepted for French citizenship?",
            'a' => "Yes. Your results must be under 2 years old and show an overall B2 level under the TCF IRN scoring rules. Applications filed before 1 January 2026 are judged on the old B1 level."
        ],
        [
            'q' => "How long are TCF IRN results valid?",
            'a' => '2 years from the date your attestation is issued. If your timeline is uncertain, look at the <a href="/en/delf-b2/" class="font-semibold text-[#0055A4] hover:underline">DELF B2</a> too: it\'s a diploma, and it never expires.'
        ],
        [
            'q' => "What's the difference between the TCF IRN and the TCF Tout Public?",
            'a' => "The TCF IRN is the version built for integration, residence and citizenship in France. It tests A1 to B2, the levels those applications ask for. The TCF Tout Public is mainly used for study and work."
        ],
        [
            'q' => "How long does it take to go from B1 to B2?",
            'a' => "There's no universal answer. It depends on your gap in each section: someone at B2 in writing and B1 in speaking has a shorter road than someone at B1 everywhere. Your first class gives you an estimate."
        ],
        [
            'q' => "Can I take the TCF IRN online?",
            'a' => "No. You take it at an approved test centre. The preparation is fully online, live with your tutor."
        ],
        [
            'q' => "Can I retake the TCF IRN?",
            'a' => "Yes, and each attempt costs a new fee. Your test centre tells you when you can re-register. It's better to book once your mock exams hit the target level in all 4 sections."
        ],
        [
            'q' => "Does Fluence Française run the TCF IRN?",
            'a' => "No. We prepare you for it. You register with a test centre approved by France Éducation international."
        ]
    ];
?>
<html lang="<?php echo e($isFr ? 'fr' : 'en'); ?>" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?></title>
    <meta name="description" content="<?php echo e($metaDesc); ?>">
    <link rel="canonical" href="<?php echo e($canonicalUrl); ?>">
    <link rel="alternate" hreflang="fr" href="<?php echo e($frUrl); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo e($enUrl); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo e($frUrl); ?>">

    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo e($title); ?>">
    <meta property="og:description" content="<?php echo e($metaDesc); ?>">
    <meta property="og:url" content="<?php echo e($canonicalUrl); ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo e($siteName); ?>">

    <!-- Schema.org JSON-LD -->
    <?php
        // JSON-LD built with json_encode (the old hand-written version used addslashes(),
        // which produced invalid JSON, so search engines ignored the whole block).
        $course = [
            '@type' => 'Course',
            'name' => $isFr ? 'Préparation au TCF IRN en ligne' : 'TCF IRN Online Preparation',
            'description' => $metaDesc,
            'provider' => [
                '@type' => 'EducationalOrganization',
                'name' => 'Fluence Française',
                'url' => 'https://fluencefrancaise.fr',
            ],
            'courseMode' => 'online',
            'inLanguage' => ['fr', 'en'],
        ];
        if (!$isFr) {
            // dateModified = the visible "Updated" date (developer guide §9.5)
            $course['dateModified'] = $updatedIso;
        }

        // Match the visible breadcrumb required by the TCF IRN page specification.
        $breadcrumbItems = $isFr ? [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://fluencefrancaise.fr/fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Examens', 'item' => 'https://fluencefrancaise.fr/fr/#exams'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'TCF IRN', 'item' => $canonicalUrl],
        ] : [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://fluencefrancaise.fr/en/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Exams', 'item' => 'https://fluencefrancaise.fr/en/#exams'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'TCF IRN', 'item' => $canonicalUrl],
        ];

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                $course,
                ['@type' => 'BreadcrumbList', 'itemListElement' => $breadcrumbItems],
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

    <?php echo $__env->make('partials.favicon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Shared tricolor theme (fonts, tailwind config, components, aurora) -->
    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('partials.tcf-irn-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white text-ink">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="landing-page min-h-screen flex flex-col">
        <!-- Top Site Header (Floating pill navbar) -->
        <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (! ($isFr)): ?>
            <?php echo $__env->make('partials.tcf-irn-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <?php echo $__env->make('partials.tcf-irn-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <!-- FOOTER: Standard Unified Component -->
        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</body>

</html>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/tcf-irn.blade.php ENDPATH**/ ?>