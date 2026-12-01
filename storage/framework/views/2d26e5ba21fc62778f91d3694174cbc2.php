<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';
    $isFr = request()->is('fr*');

    $title = $isFr
        ? 'Examen civique 2026 : format, thèmes et préparation'
        : 'French Civic Exam 2026: Format, Themes and How to Prepare';

    $metaDesc = $isFr
        ? 'Examen civique 2026 (naturalisation, carte de résident) : 40 QCM, 45 min, 32 bonnes réponses exigées. Les 5 thèmes et le piège de la lecture.'
        : 'The French civic exam in 2026: 40 multiple-choice questions in French, 45 minutes, 32 correct to pass. The 5 themes, the reading trap and how to prepare.';

    $canonicalUrl = $isFr ? 'https://fluencefrancaise.fr/fr/examen-civique/' : 'https://fluencefrancaise.fr/en/french-civic-exam/';
    $frUrl = 'https://fluencefrancaise.fr/fr/examen-civique/';
    $enUrl = 'https://fluencefrancaise.fr/en/french-civic-exam/';

    $homeUrl = $isFr ? '/fr' : '/en';
    $permitUrl = $isFr ? '/fr/titre-de-sejour-niveau-francais/' : '/en/french-residence-permit-language/';
    $langUrl = $isFr ? '/fr/test-francais-naturalisation/' : '/en/french-citizenship-language-test/';
    $guideUrl = $isFr ? '/fr/naturalisation-francaise/' : '/en/french-citizenship/';
    $tcfUrl = $isFr ? '/fr/tcf-irn/' : '/en/tcf-irn/';
    $tefUrl = $isFr ? '/fr/tef-irn/' : '/en/tef-irn/';
    $delfUrl = $isFr ? '/fr/delf/' : '/en/delf/';
    $contactUrl = $isFr ? '/fr/contact/' : '/en/contact/';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact/#referral';
    $spDomain = 'https://www.service-public.gouv.fr';
    $spCards = $spDomain . '/particuliers/vosdroits/N110';
    $spCitizenship = $spDomain . '/particuliers/vosdroits/F2213';

    // Keep the existing publication date until the updated page is published.
    $updatedIso = '2026-11-12';
    $updatedLabel = $isFr ? 'Mis à jour le 12 novembre 2026' : 'Updated 12 November 2026';

    $faqs = $isFr ? [
        ['q' => 'Combien de questions compte l\'examen civique ?', 'a' => '40 questions à choix multiple : 28 questions de connaissances et 12 mises en situation. Vous avez 45 minutes au maximum.'],
        ['q' => 'Quelle note faut-il pour réussir ?', 'a' => '32 bonnes réponses sur 40, soit 80 %. Vous pouvez donc vous tromper 8 fois au maximum.'],
        ['q' => 'L\'examen civique se passe-t-il en français ?', 'a' => 'Oui, uniquement en français, sans traduction. Un bon niveau de lecture est donc indispensable, même si vous connaissez les réponses.'],
        ['q' => 'Où passer l\'examen civique ?', 'a' => 'Dans un centre agréé par France Éducation international ou par Le français des affaires, en France ou à l\'étranger. Chaque centre fixe ses tarifs et ses dates.'],
        ['q' => 'L\'attestation de réussite expire-t-elle ?', 'a' => 'Non. Une fois l\'examen réussi, l\'attestation reste valable. C\'est une différence importante avec le TCF et le TEF, valables 2 ans.'],
        ['q' => 'Peut-on repasser l\'examen civique ?', 'a' => 'Oui. Chaque nouvelle tentative est payante. Mieux vaut s\'inscrire quand vous obtenez 32 sur 40 en entraînement, de façon régulière.'],
        ['q' => 'La préparation à l\'examen civique coûte-t-elle en plus ?', 'a' => 'Non. Elle est incluse dans nos cours, quelle que soit votre formule. Vous la travaillez avec votre tuteur, en même temps que votre test de langue.'],
        ['q' => 'Fluence Française fait-elle passer l\'examen civique ?', 'a' => 'Non. Nous vous y préparons ; l\'examen se passe dans un centre agréé.'],
    ] : [
        ['q' => 'How many questions are on the civic exam?', 'a' => '40 multiple-choice questions: 28 on knowledge and 12 real-life situations. You have 45 minutes at most.'],
        ['q' => 'What score do you need to pass?', 'a' => '32 correct out of 40, or 80%. That means you can get 8 wrong at most.'],
        ['q' => 'Is the civic exam in English?', 'a' => 'No. It\'s in French only, with no translation. A solid reading level matters even if you know the answers.'],
        ['q' => 'Where do you take the civic exam?', 'a' => 'At a centre approved by France Éducation international or Le français des affaires, in France or abroad. Each centre sets its own prices and dates.'],
        ['q' => 'Does the pass certificate expire?', 'a' => 'No. Once you pass, it stays valid. That\'s a key difference from the TCF and TEF, which last 2 years.'],
        ['q' => 'Can you retake the civic exam?', 'a' => 'Yes, and each attempt costs a new fee. Book it once you\'re scoring 32 out of 40 in practice, consistently.'],
        ['q' => 'Does civic-exam prep cost extra?', 'a' => 'No. It\'s included in our classes, whichever format you choose. You work on it with your tutor, alongside your language test.'],
        ['q' => 'Does Fluence Française run the civic exam?', 'a' => 'No. We prepare you for it; you take it at an approved centre.'],
    ];

    $glance = $isFr ? [
        ['Pour qui', 'La plupart des premières cartes pluriannuelles et premières cartes de résident, naturalisation par décret'],
        ['Format', '40 questions à choix multiple : 28 de connaissances, 12 mises en situation'],
        ['Durée', '45 minutes maximum'],
        ['Seuil de réussite', '32 bonnes réponses sur 40 (80 %)'],
        ['Langue', 'Français uniquement, sans traduction'],
        ['Où', 'Dans un centre agréé, sur ordinateur ou tablette'],
        ['Validité', 'L\'attestation de réussite n\'expire pas'],
    ] : [
        ['Who takes it', 'Most first multi-year permits and first resident cards, citizenship by decree'],
        ['Format', '40 multiple-choice questions: 28 on knowledge, 12 real-life situations'],
        ['Time', '45 minutes maximum'],
        ['Pass mark', '32 out of 40 (80%)'],
        ['Language', 'French only, no translation'],
        ['Where', 'At an approved centre, on a computer or tablet'],
        ['Validity', 'Your pass certificate doesn\'t expire'],
    ];

    $who = $isFr ? [
        'une première demande de carte de séjour pluriannuelle concernée par les règles de 2026 ;',
        'une première demande de carte de résident concernée par les règles de 2026 ;',
        'une demande de naturalisation par décret.',
    ] : [
        'a first carte de séjour pluriannuelle (multi-year residence permit) covered by the 2026 rules;',
        'a first carte de résident (10-year resident card) covered by the 2026 rules;',
        'French citizenship by decree (naturalisation).',
    ];

    $themes = $isFr ? [
        ['01', 'Principes et valeurs de la République', 'Devise, symboles, laïcité.'],
        ['02', 'Droits et devoirs', 'Égalité femmes-hommes, non-discrimination, impôts, école.'],
        ['03', 'Histoire, géographie et culture', 'Grandes dates, territoires, patrimoine.'],
        ['04', 'Système institutionnel et politique', 'Président, Parlement, élections, collectivités.'],
        ['05', 'Vivre dans la société française', 'Santé, emploi, logement, numéros d\'urgence.'],
    ] : [
        ['01', 'Principles and values of the Republic', 'motto, symbols, laïcité (secularism).'],
        ['02', 'Rights and duties', 'gender equality, non-discrimination, taxes, school.'],
        ['03', 'History, geography and culture', 'key dates, territories, heritage.'],
        ['04', 'Institutions and politics', 'president, Parliament, elections, local government.'],
        ['05', 'Living in French society', 'health, work, housing, emergency numbers.'],
    ];

    $plan = $isFr ? [
        ['01', 'Les 5 thèmes, expliqués', 'Votre tuteur vous fait comprendre le pourquoi de chaque règle. Ce que l\'on comprend, on le retient.'],
        ['02', 'Le vocabulaire des questions', 'Suffrage universel, collectivité territoriale, liberté de conscience : les mots qui bloquent la lecture sont travaillés un par un.'],
        ['03', 'Des QCM chronométrés', 'Vous vous entraînez au rythme réel : environ 1 minute par question.'],
        ['04', 'Inclus dans votre préparation', ''],
    ] : [
        ['01', 'The 5 themes, explained', 'Your tutor shows you the why behind each rule. What you understand, you remember.'],
        ['02', 'The vocabulary of the questions', 'Suffrage universel, collectivité territoriale, liberté de conscience: we work through the words that block your reading, one by one.'],
        ['03', 'Timed quizzes', 'You practise at the real pace: about 1 minute a question.'],
        ['04', 'Included in your prep', ''],
    ];

    $facts = $isFr
        ? ['Les 5 thèmes travaillés', 'QCM chronométrés', 'Inclus dans votre préparation']
        : ['All 5 themes covered', 'Timed practice quizzes', 'Included in your prep'];

    $jumps = $isFr ? [
        ['#at-a-glance', 'En bref'],
        ['#who', 'Pour qui'],
        ['#themes', 'Thèmes'],
        ['#prepare', 'Préparation'],
        ['#faq', 'FAQ'],
    ] : [
        ['#at-a-glance', 'At a glance'],
        ['#who', 'Who takes it'],
        ['#themes', 'Themes'],
        ['#prepare', 'Preparation'],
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
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $isFr ? 'Examen civique' : 'Civic exam', 'item' => $canonicalUrl],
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

    <?php echo $__env->make('partials.favicon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.french-civic-exam-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white text-ink">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="landing-page min-h-screen flex flex-col">
        <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (! ($isFr)): ?>
            <?php echo $__env->make('partials.french-civic-exam-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <?php echo $__env->make('partials.french-civic-exam-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</body>

</html>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/french-civic-exam.blade.php ENDPATH**/ ?>