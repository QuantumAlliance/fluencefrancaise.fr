<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';
    $isFr = request()->is('fr*');

    $title = $isFr
        ? 'Permis C Suisse : conditions et niveau de français (A2, B1)'
        : 'C Permit Switzerland: Requirements and Language Level';

    $metaDesc = $isFr
        ? 'Permis C en Suisse : A2 à l\'oral et A1 à l\'écrit, B1 à l\'oral pour le permis C anticipé. Conditions, preuves acceptées et préparation au test fide.'
        : 'C permit Switzerland: A2 spoken and A1 written, or B1 spoken for the early C permit after 5 years. Requirements, accepted proof and online fide test prep.';

    $canonicalUrl = $isFr
        ? 'https://fluencefrancaise.fr/fr/permis-c-suisse/'
        : 'https://fluencefrancaise.fr/en/c-permit-switzerland/';
    $frUrl = 'https://fluencefrancaise.fr/fr/permis-c-suisse/';
    $enUrl = 'https://fluencefrancaise.fr/en/c-permit-switzerland/';

    $homeUrl = $isFr ? '/fr' : '/en';
    $fideUrl = $isFr ? '/fr/test-fide' : '/en/fide-test';
    $delfUrl = $isFr ? '/fr/delf' : '/en/delf';
    $delfB1Url = $isFr ? '/fr/delf-b1' : '/en/delf-b1';
    $citizenshipUrl = $isFr ? '/fr/naturalisation-suisse' : '/en/swiss-citizenship';
    $contactUrl = $isFr ? '/fr/contact' : '/en/contact';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact/#referral';
    $fideSource = 'https://fide-service.ch';
    $richmondSource = 'https://www.richmondchambers.ch/post/swiss-c-permit-language-requirements-a2-b1';
    $link = 'class="font-semibold text-[#0055A4] hover:underline"';
    // Retain the published date until this revision is published.
    $updatedIso = '2026-11-30';
    $updatedLabel = $isFr ? 'Mis à jour le 30 novembre 2026' : 'Updated 30 November 2026';

    $faqs = $isFr ? [
        ['q' => 'Quelle différence entre le permis B et le permis C ?', 'a' => 'Le permis B est une autorisation de séjour, liée à un but et renouvelée régulièrement. Le permis C est une autorisation d\'établissement, plus stable. Il demande aussi un niveau de langue plus élevé.'],
        ['q' => 'Le test fide est-il obligatoire pour le permis C ?', 'a' => 'Vous devez prouver votre niveau, mais pas forcément avec le test fide. Un DELF ou un DALF est accepté, et votre langue maternelle ou votre scolarité peuvent suffire.'],
        ['q' => 'Peut-on obtenir le permis C plus tôt ?', 'a' => 'Oui, de 2 façons. Les ressortissants de nombreux pays d\'Europe de l\'Ouest, des États-Unis et du Canada peuvent l\'obtenir après 5 ans, en vertu d\'accords d\'établissement ou de la réciprocité. Les Britanniques couverts par l\'accord Suisse–Royaume-Uni sur les droits acquis peuvent aussi y avoir droit après 5 ans ; d\'autres règles s\'appliquent aux personnes arrivées à partir du 1er janvier 2021. D\'autres personnes peuvent être admissibles au permis C anticipé après 5 ans de séjour admissible et une intégration réussie, avec le B1 à l\'oral et l\'A1 à l\'écrit.'],
        ['q' => 'Le niveau se mesure-t-il en français partout en Suisse ?', 'a' => 'Non. Il se mesure dans la langue nationale de votre lieu de résidence : le français en Suisse romande, l\'allemand, l\'italien ou le romanche ailleurs.'],
        ['q' => 'Combien de temps pour passer de l\'A2 au B1 à l\'oral ?', 'a' => 'Cela dépend de votre point de départ et de votre rythme. Votre premier cours mesure votre oral et donne une estimation réaliste pour votre cas.'],
    ] : [
        ['q' => 'What\'s the difference between a B and a C permit in Switzerland?', 'a' => 'The B permit is a residence permit, tied to a purpose and renewed regularly. The C permit is a settlement permit and more stable. It also requires a higher language level.'],
        ['q' => 'Do I need the fide test for a C permit?', 'a' => 'You need to prove your level, but not necessarily with the fide test. A DELF or DALF is accepted, and your mother tongue or schooling may be enough.'],
        ['q' => 'Is there a fast track to the C permit?', 'a' => 'Yes, 2 ways. Nationals of many Western European countries, the USA and Canada can get it after 5 years, under settlement agreements or reciprocity. UK nationals covered by the Swiss–UK acquired-rights agreement may also qualify after 5 years; different rules apply to those arriving from 1 January 2021. Other applicants may qualify for early settlement after 5 years of qualifying residence if well integrated, with B1 spoken and A1 written.'],
        ['q' => 'Is the level always measured in French?', 'a' => 'No. It\'s measured in the national language of your place of residence: French in Romandie, German, Italian or Romansh elsewhere.'],
        ['q' => 'How long does it take to go from A2 to B1 speaking?', 'a' => 'It depends on where you start and how often you practise. Your first class measures your speaking and gives you a realistic estimate for your case.'],
    ];

    $levels = $isFr ? [
        ['Ordinaire', 'A2', 'A1'],
        ['Anticipé (après 5 ans de séjour)', 'B1', 'A1'],
    ] : [
        ['Ordinary', 'A2', 'A1'],
        ['Early (after 5 years\' residence)', 'B1', 'A1'],
    ];

    $criteria = $isFr ? [
        'le respect de la sécurité et de l\'ordre publics ;',
        'le respect des valeurs de la Constitution ;',
        'les compétences linguistiques ;',
        'la participation à la vie économique ou l\'acquisition d\'une formation.',
    ] : [
        'respect for public safety and order;',
        'respect for the values of the Federal Constitution;',
        'language skills;',
        'taking part in economic life or in education.',
    ];

    $steps = $isFr ? [
        ['01', 'Le bon niveau dès le départ', 'Permis C ordinaire ou anticipé : nous fixons la cible à l\'oral et à l\'écrit.'],
        ['02', 'Votre oral, mesuré au premier cours', 'C\'est là que se joue le permis, alors nous commençons par là.'],
        ['03', 'Des mises en situation suisses', null],
        ['04', 'Des cours en direct, 2 ou 4 h par semaine', 'En particulier ou en mini-groupe de 2 à 5 personnes, avec notes et exercices dans votre espace élève.'],
    ] : [
        ['01', 'The right level from day 1', 'Ordinary or early C permit: we set the target for speaking and writing.'],
        ['02', 'Your speaking, measured in your first class', 'That\'s where the permit is decided, so that\'s where we start.'],
        ['03', 'Real Swiss scenarios', null],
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
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $isFr ? 'Permis C' : 'C permit', 'item' => $canonicalUrl],
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => $faqSchema,
            ],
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

    <script type="application/ld+json"><?php echo json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); ?></script>

    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.c-permit-switzerland-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white text-slate-800 font-sans selection:bg-[#0055A4] selection:text-white">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="landing-page min-h-screen flex flex-col justify-between">
        <div>
            <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <?php if (! ($isFr)): ?>
                <?php echo $__env->make('partials.c-permit-switzerland-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
                <?php echo $__env->make('partials.c-permit-switzerland-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        </div>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</body>

</html><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/c-permit-switzerland.blade.php ENDPATH**/ ?>