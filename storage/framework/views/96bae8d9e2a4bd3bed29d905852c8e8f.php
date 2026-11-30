<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';

    // Determine language based on current URL prefix
    $isFr = request()->is('fr*');

    // Page metadata according to Spec Page 06
    $title = $isFr
        ? "TEF IRN 2026 : épreuves, règles et préparation en ligne"
        : "TEF IRN 2026: Sections, Rules and Online Preparation";

    $metaDesc = $isFr
        ? "TEF IRN 2026 : 4 épreuves obligatoires, attestation valable 2 ans, niveau A2, B1 ou B2 selon votre dossier. Pièges à éviter et préparation en ligne."
        : "TEF IRN in 2026: 4 compulsory sections, results valid 2 years, A2, B1 or B2 depending on your application. Common traps and live online prep.";

    $canonicalUrl = $isFr ? 'https://fluencefrancaise.fr/fr/tef-irn/' : 'https://fluencefrancaise.fr/en/tef-irn/';
    $frUrl = 'https://fluencefrancaise.fr/fr/tef-irn/';
    $enUrl = 'https://fluencefrancaise.fr/en/tef-irn/';
    $tcfUrl = $isFr ? '/fr/tcf-irn/' : '/en/tcf-irn/';
    $compareUrl = $isFr ? '/fr/tcf-tef-ou-delf/' : '/en/tcf-vs-tef-vs-delf/';
    $permitUrl = $isFr ? '/fr/titre-de-sejour-niveau-francais/' : '/en/french-residence-permit-language/';
    $langUrl = $isFr ? '/fr/test-francais-naturalisation/' : '/en/french-citizenship-language-test/';
    $civicUrl = $isFr ? '/fr/examen-civique/' : '/en/french-civic-exam/';
    $delfB2Url = $isFr ? '/fr/delf-b2/' : '/en/delf-b2/';
    $linkClass = 'text-[#0055A4] font-semibold hover:underline';

    $tefSource = 'https://www.lefrancaisdesaffaires.fr/tests-diplomes/test-evaluation-francais-tef/tef-irn/';
    // Retain the published date until this revision is published.
    $updatedIso = '2026-11-12';
    $updatedLabel = $isFr ? 'Mis à jour le 12 novembre 2026' : 'Updated 12 November 2026';

    // FAQ Data
    $faqs = $isFr ? [
        [
            'q' => "Le TEF IRN est-il accepté pour la naturalisation ?",
            'a' => "Oui. L'attestation doit avoir moins de 2 ans et montrer un niveau global B2, selon les règles officielles de notation du TEF IRN, pour toute demande déposée depuis le 1er janvier 2026."
        ],
        [
            'q' => "TEF IRN ou TCF IRN : lequel choisir ?",
            'a' => 'Les 2 sont acceptés pour les mêmes démarches, avec la même validité de 2 ans. Choisissez selon les dates et les centres près de chez vous. Voir aussi le <a href="' . $tcfUrl . '" class="' . $linkClass . '">TCF IRN</a> et notre comparatif <a href="' . $compareUrl . '" class="' . $linkClass . '">TCF, TEF ou DELF</a>.'
        ],
        [
            'q' => "Que se passe-t-il si j'abandonne une épreuve ?",
            'a' => "Vous ne recevez pas d'attestation. Les 4 épreuves du TEF IRN sont indissociables : il faut toutes les passer."
        ],
        [
            'q' => "Quand reçoit-on les résultats ?",
            'a' => "Sous 1 à 10 jours ouvrés après le test, selon Le français des affaires."
        ],
        [
            'q' => "Existe-t-il un TEF IRN en ligne gratuit ?",
            'a' => "Le test officiel se passe dans un centre agréé et il est payant. Les entraînements gratuits en ligne servent à vous situer, sans valeur dans un dossier. Pour savoir où vous en êtes, votre premier cours mesure vos 4 compétences."
        ],
        [
            'q' => "Le TEF IRN est-il plus facile que le TCF IRN ?",
            'a' => "Aucun des 2 n'est « plus facile » : ils mesurent les mêmes niveaux. Ce qui change, c'est le format. Un candidat à l'aise avec l'un peut l'être moins avec l'autre, d'où l'intérêt de s'entraîner sur le bon."
        ],
        [
            'q' => "Fluence Française fait-elle passer le TEF IRN ?",
            'a' => "Non. Nous préparons au test ; l'inscription se fait auprès d'un centre agréé par Le français des affaires."
        ]
    ] : [
        [
            'q' => "Is the TEF IRN accepted for French citizenship?",
            'a' => "Yes. Your results must be under 2 years old and show an overall B2 level under the official TEF IRN scoring rules for any application filed since 1 January 2026."
        ],
        [
            'q' => "TEF IRN or TCF IRN: which should I take?",
            'a' => 'Both are accepted for the same applications, with the same 2-year validity. Choose based on dates and test centres near you. See the <a href="' . $tcfUrl . '" class="' . $linkClass . '">TCF IRN</a> and our <a href="' . $compareUrl . '" class="' . $linkClass . '">TCF vs TEF vs DELF comparison</a>.'
        ],
        [
            'q' => "What happens if I leave a section?",
            'a' => "You get no results. The TEF IRN's 4 sections can't be separated: you have to sit them all."
        ],
        [
            'q' => "When do I get my results?",
            'a' => "Within 1 to 10 working days after the test, according to Le français des affaires."
        ],
        [
            'q' => "Is there a free TEF IRN practice test online?",
            'a' => "The real test is taken at an approved centre, and it's paid. Free online practice tells you where you stand but has no value in an application. To see where you stand, your first class measures all 4 skills."
        ],
        [
            'q' => "Is the TEF IRN easier than the TCF IRN?",
            'a' => "Neither is “easier”: they measure the same levels. What differs is the format. Someone comfortable with one can struggle with the other, which is why you train for the one you'll take."
        ],
        [
            'q' => "Does Fluence Française run the TEF IRN?",
            'a' => "No. We prepare you for it. You register with a centre approved by Le français des affaires."
        ]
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

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo e($title); ?>">
    <meta property="og:description" content="<?php echo e($metaDesc); ?>">
    <meta property="og:url" content="<?php echo e($canonicalUrl); ?>">
    <meta property="og:site_name" content="<?php echo e($siteName); ?>">

    <!-- Schema.org JSON-LD -->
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
                <?php if (! ($isFr)): ?>
                "dateModified": "<?php echo e($updatedIso); ?>",
                <?php endif; ?>
                "courseMode": "online"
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
                        "name": "TEF IRN",
                        "item": "<?php echo e($canonicalUrl); ?>"
                    }
                ]
            },
            {
                "@type": "FAQPage",
                "mainEntity": [
                    <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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

    <!-- Tailwind Play CDN & Google Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            200: '#bae0fd',
                            300: '#7cc5fb',
                            400: '#36a7f7',
                            500: '#0055a4',
                            600: '#00478a',
                            700: '#003970',
                            800: '#002654',
                            900: '#001a3a',
                        },
                        navy: {
                            800: '#002654',
                            900: '#001a3a',
                            950: '#001026',
                        },
                        tricolor: {
                            blue: '#0055A4',
                            white: '#FFFFFF',
                            red: '#EF4135',
                        }
                    },
                    fontFamily: {
                        sans: ['Urbanist', 'system-ui', 'sans-serif'],
                        display: ['Urbanist', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php echo $__env->make('partials.favicon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Shared tricolor theme (fonts, tailwind config, components, aurora) -->
    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.tef-irn-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white text-ink">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="landing-page min-h-screen flex flex-col">
        <!-- Top Site Header (Floating pill navbar) -->
        <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <!-- MAIN PAGE CONTENT -->
        <?php if (! ($isFr)): ?>
            <?php echo $__env->make('partials.tef-irn-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <?php echo $__env->make('partials.tef-irn-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <!-- FOOTER: Standard Unified Component -->
        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</body>

</html>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/tef-irn.blade.php ENDPATH**/ ?>