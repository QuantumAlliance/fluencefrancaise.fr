<!DOCTYPE html>
<?php
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';
    $isFr = request()->is('fr*');
    $title = $isFr
        ? 'Cours de français en ligne pour étrangers : de A1 à B2'
        : 'Online French Classes With a Live Tutor: A1 to B2';
    $metaDesc = $isFr
        ? 'Cours de français en ligne en direct avec un tuteur, en particulier ou en mini-groupe. De A1 à B2, pour vos démarches et examens : TCF, TEF, DELF, fide.'
        : 'Live online French classes with a tutor, 1:1 or in a small group. A1 to B2, built around your residence, citizenship or exam goal: TCF, TEF, DELF, fide.';
    $canonicalUrl = $isFr
        ? 'https://fluencefrancaise.fr/fr/cours-de-francais-en-ligne/'
        : 'https://fluencefrancaise.fr/en/online-french-classes/';
    $enUrl = 'https://fluencefrancaise.fr/en/online-french-classes/';
    $frUrl = 'https://fluencefrancaise.fr/fr/cours-de-francais-en-ligne/';
    $homeUrl = $isFr ? '/fr' : '/en';
    $pricingUrl = $isFr ? '/fr#tarifs' : '/en#pricing';
    $referralUrl = $isFr ? '/fr/contact/#parrainage' : '/en/contact/#referral';
    $contactUrl = $isFr ? '/fr/contact' : '/en/contact';
    $permitUrl = $isFr ? '/fr/titre-de-sejour-niveau-francais' : '/en/french-residence-permit-language';
    $citizenshipUrl = $isFr ? '/fr/test-francais-naturalisation' : '/en/french-citizenship-language-test';
    $civicUrl = $isFr ? '/fr/examen-civique' : '/en/french-civic-exam';
    $fideUrl = $isFr ? '/fr/test-fide' : '/en/fide-test';
    $tcfUrl = $isFr ? '/fr/tcf-irn' : '/en/tcf-irn';
    $tefUrl = $isFr ? '/fr/tef-irn' : '/en/tef-irn';
    $delfUrl = $isFr ? '/fr/delf' : '/en/delf';
    // Retain the published date until this revision is published.
    $updatedIso = '2026-11-12';
    $updatedLabel = $isFr ? 'Mis à jour le 12 novembre 2026' : 'Updated 12 November 2026';
?>
<html lang="<?php echo e($isFr ? 'fr' : 'en'); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- SEO Meta Tags -->
    <title><?php echo e($title); ?></title>
    <meta name="description" content="<?php echo e($metaDesc); ?>">
    <link rel="canonical" href="<?php echo e($canonicalUrl); ?>">
    <link rel="alternate" hreflang="fr" href="<?php echo e($frUrl); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo e($enUrl); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo e($enUrl); ?>">
    <meta name="robots" content="<?php echo e($settings['robots'] ?? 'index, follow'); ?>">

    <!-- Social Media Meta Tags -->
    <?php echo $__env->make('partials.social-meta', [
        'ogType' => 'article',
        'ogUrl' => $canonicalUrl,
        'ogTitle' => $title,
        'ogDescription' => $metaDesc,
        'ogSiteName' => $siteName,
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php
        $faqs = $isFr ? [
            ['q' => 'Je ne connais pas mon niveau. Par où commencer ?', 'a' => 'Par votre premier cours. Votre tuteur mesure votre niveau dans chaque compétence et fixe votre plan à partir de là.'],
            ['q' => 'Combien de temps pour atteindre le B1 ou le B2 ?', 'a' => 'Cela dépend de votre point de départ, de votre rythme et de votre travail entre les cours. Votre tuteur vous donne une estimation réaliste après le premier cours, puis la vérifie avec vos examens blancs.'],
            ['q' => 'Particulier ou mini-groupe : que choisir ?', 'a' => 'Le particulier va plus vite, car tout le cours suit votre écart. Le mini-groupe coûte moins cher et vous fait parler avec d\'autres apprenants. Avec une date d\'examen proche, le particulier est souvent le choix le plus sûr.'],
            ['q' => 'Je suis débutant complet. Puis-je commencer ?', 'a' => 'Oui. Si vous partez de zéro, votre tuteur démarre directement le programme A1. Vous avancez ensuite vers le niveau de votre démarche, étape par étape.'],
            ['q' => 'Comment fonctionne le parrainage ?', 'a' => 'Si vous vous inscrivez avec un ami, vous bénéficiez chacun de 50 € de remise par mois. <a href="' . $referralUrl . '" class="font-semibold text-primary-600 hover:underline">Contactez-nous</a> pour l\'activer.'],
        ] : [
            ['q' => 'I don\'t know my level. Where do I start?', 'a' => 'With your first class. Your tutor measures your level in each skill and builds your plan from there.'],
            ['q' => 'How long does it take to reach B1 or B2?', 'a' => 'It depends on where you start, your pace and the work you do between classes. Your tutor gives you a realistic estimate after the first class, then checks it against your mock exams.'],
            ['q' => 'One-on-one or small group: which should I choose?', 'a' => 'One-on-one is faster, because the whole class follows your gap. A small group costs less and gets you speaking with other learners. With an exam date coming up, one-on-one is usually the safer choice.'],
            ['q' => 'I\'m a complete beginner. Can I start?', 'a' => 'Yes. If you\'re starting from zero, your tutor goes straight into the A1 programme. You then build towards the level your application needs, step by step.'],
            ['q' => 'How does the referral offer work?', 'a' => 'Sign up with a friend and you each get €50 off per month. <a href="' . $referralUrl . '" class="font-semibold text-primary-600 hover:underline">Contact us</a> to activate it.'],
        ];
        $faqSchema = [];
        foreach ($faqs as $faq) {
            $faqSchema[] = [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(preg_replace('/\s+/', ' ', strip_tags($faq['a'])))],
            ];
        }
        $courseSchema = [
            '@type' => 'Course',
            'name' => $title,
            'description' => $metaDesc,
            'url' => $canonicalUrl,
            'inLanguage' => $isFr ? 'fr' : 'en',
            'provider' => ['@type' => 'Organization', 'name' => $siteName, 'url' => 'https://fluencefrancaise.fr'],
            'courseMode' => 'online',
            'hasCourseInstance' => [
                ['@type' => 'CourseInstance', 'name' => $isFr ? 'Particulier standard' : 'Standard one-on-one', 'courseMode' => 'online'],
                ['@type' => 'CourseInstance', 'name' => $isFr ? 'Particulier 2 heures' : '2-hour one-on-one', 'courseMode' => 'online'],
                ['@type' => 'CourseInstance', 'name' => $isFr ? 'Mini-groupe' : 'Small group', 'courseMode' => 'online'],
            ],
        ];
        if (!$isFr) {
            $courseSchema['dateModified'] = $updatedIso;
        }
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                $courseSchema,
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => $isFr ? 'Accueil' : 'Home', 'item' => $isFr ? 'https://fluencefrancaise.fr/fr' : 'https://fluencefrancaise.fr/en'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => $isFr ? 'Cours' : 'Courses', 'item' => $canonicalUrl],
                    ],
                ],
                ['@type' => 'FAQPage', 'mainEntity' => $faqSchema],
            ],
        ];
    ?>
    <script
        type="application/ld+json"><?php echo json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); ?></script>

    <?php echo $__env->make('partials.favicon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.online-french-classes-en-styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="landing-page min-h-screen flex flex-col">
        <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (! ($isFr)): ?>
            <?php echo $__env->make('partials.online-french-classes-en', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <?php echo $__env->make('partials.online-french-classes-fr', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    <script>
        document.querySelectorAll('.faq-toggle, .lvl-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                var content = this.parentElement.querySelector('.lvl-content') || this.nextElementSibling;
                var icon = this.querySelector('i.fa-plus, i.fa-chevron-down');
                var isOpen = !content.classList.contains('hidden');
                content.classList.toggle('hidden');
                if (icon) icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(135deg)';
            });
        });
    </script>
</body>

</html><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/our-courses.blade.php ENDPATH**/ ?>