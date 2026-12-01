<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';
    $isFr = request()->is('fr*');

    $title = $isFr
        ? 'Naturalisation française 2026 : conditions et étapes'
        : 'French Citizenship 2026: Requirements, Routes and Steps';

    $metaDesc = $isFr
        ? 'Nationalité française 2026 : résidence et niveau B2, examen civique pour la naturalisation par décret, entretien. Naturalisation et mariage, étape par étape.'
        : 'French citizenship in 2026: residence and B2 French, the civic exam for naturalisation by decree, and the interview. Naturalisation and marriage, step by step.';

    $canonicalUrl = $isFr ? 'https://fluencefrancaise.fr/fr/naturalisation-francaise/' : 'https://fluencefrancaise.fr/en/french-citizenship/';
    $frUrl = 'https://fluencefrancaise.fr/fr/naturalisation-francaise/';
    $enUrl = 'https://fluencefrancaise.fr/en/french-citizenship/';

    $homeUrl = $isFr ? '/fr' : '/en';
    $langUrl = $isFr ? '/fr/test-francais-naturalisation/' : '/en/french-citizenship-language-test/';
    $civicUrl = $isFr ? '/fr/examen-civique/' : '/en/french-civic-exam/';
    $tcfUrl = $isFr ? '/fr/tcf-irn/' : '/en/tcf-irn/';
    $tefUrl = $isFr ? '/fr/tef-irn/' : '/en/tef-irn/';
    $delfB2Url = $isFr ? '/fr/delf-b2/' : '/en/delf-b2/';
    $compareUrl = $isFr ? '/fr/tcf-tef-ou-delf/' : '/en/tcf-vs-tef-vs-delf/';
    $contactUrl = $isFr ? '/fr/contact/' : '/en/contact/';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact/#referral';
    $spNaturalisation = 'https://www.service-public.gouv.fr/particuliers/vosdroits/F2213';
    $spMarriage = 'https://www.service-public.gouv.fr/particuliers/vosdroits/F2726';
    $spLevel = 'https://www.service-public.gouv.fr/particuliers/vosdroits/F11926';
    // Retain the published date until this revision is published.
    $updatedIso = '2026-11-12';
    $updatedLabel = $isFr ? 'Mis à jour le 12 novembre 2026' : 'Updated 12 November 2026';

    $faqs = $isFr ? [
        [
            'q' => 'Combien de temps faut-il vivre en France pour demander la nationalité ?',
            'a' => 'En général 5 ans pour la naturalisation. Cette durée passe à 2 ans si vous avez obtenu un diplôme d\'enseignement supérieur français après 2 ans d\'études, et certains profils sont dispensés de durée.',
        ],
        [
            'q' => 'Quel niveau de français pour la nationalité française ?',
            'a' => "Le B2 à l'oral et à l'écrit, depuis le 1er janvier 2026, pour la naturalisation comme pour la nationalité par mariage. Tous les détails sur notre page <a href=\"{$langUrl}\" class=\"font-semibold text-[#0055A4] hover:underline\">test de français pour la naturalisation</a>.",
        ],
        [
            'q' => 'Combien coûte une demande de naturalisation ?',
            'a' => 'Un timbre fiscal de 255 € (127,50 € en Guyane). Tout test de langue nécessaire est facturé séparément, tout comme l\'examen civique pour la naturalisation par décret.',
        ],
        [
            'q' => 'Peut-on garder sa nationalité d\'origine ?',
            'a' => 'La France autorise la double nationalité. Mais votre pays d\'origine peut avoir ses propres règles : renseignez-vous auprès de ses autorités.',
        ],
        [
            'q' => 'L\'examen civique est-il obligatoire pour la nationalité par mariage ?',
            'a' => 'Non. Il est exigé pour la naturalisation par décret. La déclaration par mariage passe par un entretien d\'assimilation.',
        ],
    ] : [
        [
            'q' => 'How long do you have to live in France to get citizenship?',
            'a' => 'Usually 5 years for naturalisation. That drops to 2 years if you earned a French higher-education diploma after 2 years of study, and some profiles have no minimum.',
        ],
        [
            'q' => 'What level of French do you need for French citizenship?',
            'a' => "B2, spoken and written, since 1 January 2026, for naturalisation and for citizenship through marriage. Full details on our <a href=\"{$langUrl}\" class=\"font-semibold text-[#0055A4] hover:underline\">French citizenship language test</a> page.",
        ],
        [
            'q' => 'How much does a citizenship application cost?',
            'a' => 'A €255 tax stamp (€127.50 in French Guiana). Any required language test is charged separately, as is the civic exam for naturalisation by decree.',
        ],
        [
            'q' => 'Can I keep my original nationality?',
            'a' => 'France allows dual nationality. But your country of origin may have its own rules, so check with its authorities.',
        ],
        [
            'q' => 'Is the civic exam required for citizenship by marriage?',
            'a' => 'No. It\'s required for naturalisation by decree. Citizenship by marriage goes through an assimilation interview.',
        ],
    ];

    $routes = $isFr ? [
        ['Naturalisation par décret', '5 ans de résidence (parfois moins)', 'B2 depuis 2026', 'Oui', true],
        ['Déclaration par mariage', '4 ans de mariage (5 ans dans certains cas)', 'B2 depuis 2026', 'Non, mais un entretien d\'assimilation', false],
    ] : [
        ['Naturalisation by decree', '5 years of residence (sometimes less)', 'B2 since 2026', 'Yes', true],
        ['Declaration by marriage', '4 years of marriage (5 in some cases)', 'B2 since 2026', 'No, but an assimilation interview', false],
    ];

    $requirements = $isFr ? [
        ['Âge', '18 ans (demande possible dès 17 ans)', null],
        ['Résidence', '5 ans en France. 2 ans si vous avez obtenu un diplôme d\'enseignement supérieur français après 2 ans d\'études. Aucune durée minimale dans certains cas, par exemple pour les réfugiés', null],
        ['Séjour régulier', 'Un titre de séjour valide au moment de la demande (sauf ressortissants de l\'UE, de l\'EEE et suisses)', null],
        ['Langue', 'Niveau B2 à l\'oral et à l\'écrit', $langUrl],
        ['Examen civique', 'Réussite obligatoire : 32 bonnes réponses sur 40', $civicUrl],
        ['Valeurs', 'Signature de la charte des droits et devoirs du citoyen français', null],
        ['Insertion professionnelle', 'Des revenus stables et suffisants pour votre foyer', null],
        ['Conduite', 'Pas de condamnation qui fasse obstacle', null],
        ['Coût', 'Timbre fiscal de 255 € (127,50 € en Guyane)', null],
    ] : [
        ['Age', '18 (you can apply from 17).', null],
        ['Residence', '5 years in France. 2 years if you earned a French higher-education diploma after 2 years of study. No minimum in some cases, such as for refugees.', null],
        ['Legal stay', 'A valid residence permit when you apply (except EU, EEA and Swiss nationals).', null],
        ['Language', 'B2, spoken and written.', $langUrl],
        ['Civic exam', 'Must pass: 32 correct answers out of 40.', $civicUrl],
        ['Values', 'Sign the charter of rights and duties of the French citizen.', null],
        ['Work', 'Stable income that\'s sufficient for your household.', null],
        ['Conduct', 'No conviction that bars you.', null],
        ['Cost', 'A €255 tax stamp (€127.50 in French Guiana).', null],
    ];

    $steps = $isFr ? [
        ['Vérifier votre éligibilité', 'Durée de résidence, titre de séjour, revenus : relisez les conditions ci-dessus sur service-public.fr.', 'sp'],
        ['Prouver votre niveau B2', 'Avec le TCF IRN, le TEF IRN ou le DELF B2. Le TCF et le TEF sont valables 2 ans ; le DELF, à vie.', 'tests'],
        ['Réussir l\'examen civique', '40 questions en français, 45 minutes, 32 bonnes réponses.', null],
        ['Constituer et déposer votre dossier', 'La demande peut se faire en ligne.', null],
        ['Passer l\'entretien', 'La préfecture vérifie votre assimilation, en français. Vous y signez la charte des droits et devoirs du citoyen français.', null],
        ['Attendre la décision', 'En cas d\'accord, le décret de naturalisation est publié au Journal officiel.', null],
        ['La cérémonie d\'accueil', 'Vous êtes invité à une cérémonie d\'accueil dans la citoyenneté française.', null],
    ] : [
        ['Check you\'re eligible', 'Residence, permit, income: go through the conditions above on service-public.fr.', 'sp'],
        ['Prove B2 French', 'With the TCF IRN, the TEF IRN or the DELF B2. TCF and TEF results last 2 years; the DELF lasts for life.', 'tests'],
        ['Pass the civic exam', '40 questions in French, 45 minutes, 32 correct.', null],
        ['Build and file your application', 'You can apply online.', null],
        ['Attend the interview', 'The préfecture checks your assimilation, in French. You sign the charter of rights and duties there.', null],
        ['Wait for the decision', 'If approved, your naturalisation decree is published in the Journal officiel.', null],
        ['The welcome ceremony', 'You\'re invited to a ceremony welcoming you into French citizenship.', null],
    ];

    $prep = $isFr ? [
        ['fa-language', 'Le niveau B2', 'Le test de langue, avec le TCF IRN, le TEF IRN ou le DELF B2.'],
        ['fa-landmark', 'L\'examen civique', '40 questions en français, à préparer en même temps que la langue.'],
        ['fa-comments', 'L\'entretien', 'L\'aisance à l\'oral pour répondre à la préfecture, en français.'],
        ['fa-route', 'Votre plan', 'Dès le premier cours, vos 4 compétences sont mesurées face au B2. Puis 2 ou 4 heures par semaine.'],
    ] : [
        ['fa-language', 'The B2 language test', 'TCF IRN, TEF IRN or DELF B2: the certificate your application needs.'],
        ['fa-landmark', 'The civic exam', '40 questions in French, prepared alongside the language.'],
        ['fa-comments', 'The interview', 'Confident speaking, in French, for the préfecture.'],
        ['fa-route', 'Your plan', 'In your first class, all 4 skills are measured against B2. Then 2 or 4 hours a week.'],
    ];

    $jumps = $isFr ? [
        ['#routes', 'Voies'],
        ['#requirements', 'Conditions'],
        ['#steps', '7 étapes'],
        ['#marriage', 'Mariage'],
        ['#prepare', 'Préparation'],
        ['#faq', 'FAQ'],
    ] : [
        ['#routes', 'Routes'],
        ['#requirements', 'Requirements'],
        ['#steps', '7 steps'],
        ['#marriage', 'Marriage'],
        ['#prepare', 'Preparation'],
        ['#faq', 'FAQ'],
    ];

    $crumb = $isFr ? 'Naturalisation française' : 'French citizenship';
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
                    '@type' => 'HowTo',
                    'name' => $isFr ? 'La naturalisation en 7 étapes' : 'French naturalisation in 7 steps',
                    'step' => array_map(fn($step, $index) => [
                        '@type' => 'HowToStep',
                        'position' => $index + 1,
                        'name' => $step[0],
                        'text' => trim(preg_replace('/\s+/', ' ', $step[1])),
                    ], $steps, array_keys($steps)),
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => $isFr ? 'Accueil' : 'Home', 'item' => $isFr ? 'https://fluencefrancaise.fr/fr/' : 'https://fluencefrancaise.fr/en/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Guides', 'item' => $isFr ? 'https://fluencefrancaise.fr/fr/' : 'https://fluencefrancaise.fr/en/'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $crumb, 'item' => $canonicalUrl],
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
    <?php echo $__env->make('partials.french-citizenship-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white text-ink">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="landing-page min-h-screen flex flex-col">
        <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (! ($isFr)): ?>
            <?php echo $__env->make('partials.french-citizenship-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <?php echo $__env->make('partials.french-citizenship-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</body>

</html><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/french-citizenship.blade.php ENDPATH**/ ?>