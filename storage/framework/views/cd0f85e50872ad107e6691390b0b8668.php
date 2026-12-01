<!DOCTYPE html>
<?php
    // Page 02 · TCF IRN · ENGLISH (spec: documentsforenglishpages/02-TCF-IRN.pdf)
    // The French page (/fr/tcf-irn/) is still served by resources/views/tcf-irn.blade.php.
    $settings = \App\Models\Settings::pluck('value', 'key')->toArray();
    $siteName = $settings['site_name'] ?? 'Fluence Française';

    $title = 'TCF IRN 2026: Format, Scoring and Online Preparation';
    $metaDesc = 'TCF IRN in 2026: 4 sections, 1 h 35, and B2 now required for French citizenship. Full format, common traps and live online prep with a tutor.';

    $canonicalUrl = 'https://fluencefrancaise.fr/en/tcf-irn/';
    $frUrl = 'https://fluencefrancaise.fr/fr/tcf-irn/';

    // Visible "Updated" date = schema dateModified. Set to the real publish date.
    $updatedIso = '2026-11-26';
    $updatedLabel = 'Updated 26 November 2026';

    // FILL IN: enrolment link (developer guide §8). /register until the client sends it.
    $enrollUrl = '/register';
    $underButton = 'Live classes on Google Meet · 1:1 or small group · Student portal included';

    $link = 'class="font-semibold text-primary-600 underline decoration-primary-200 underline-offset-4 hover:text-primary-700 hover:decoration-primary-600"';

    $facts = ['All 4 skills covered', 'Mock exams in your student portal', 'Class notes after every session'];

    $glance = [
        ["Who it's for", 'Anyone applying for a carte de séjour pluriannuelle (multi-year permit), a carte de résident (10-year card) or French citizenship'],
        ['Levels tested', 'A1 to B2'],
        ['Sections', 'Listening, reading, writing, speaking'],
        ['Duration', '1 h 35 in total'],
        ['Validity', '2 years from the date the attestation is issued'],
    ];

    $format = [
        ['Listening', '25 multiple-choice questions', '20 min'],
        ['Reading', '25 multiple-choice questions', '35 min'],
        ['Writing', '3 tasks', '30 min'],
        ['Speaking', '1-to-1 interview with an examiner', '10 min'],
    ];

    $traps = [
        [
            'icon' => 'fa-stopwatch',
            'h3' => 'The clock, more than the grammar',
            'text' => "Reading gives you 35 minutes for 25 questions. That's 84 seconds a question, reading included. Spend 3 minutes stuck on 1 question, and you've used the time of 2.",
            'do' => 'timed drills until the pace is automatic.',
        ],
        [
            'icon' => 'fa-headphones',
            'h3' => 'Ears trained on slow French',
            'text' => 'The audio is short and spoken at natural speed. Most courses speak slowly. People find out the difference on exam day.',
            'do' => 'native-speed listening practice in your student portal from week 1.',
        ],
        [
            'icon' => 'fa-pen-nib',
            'h3' => '3 texts in 30 minutes',
            'text' => 'The writing section asks for 3 pieces in 30 minutes. The classic trap: polishing the first and rushing the last. The examiner reads all 3.',
            'do' => 'a time plan for each task and sentence structures you adapt rather than memorise.',
        ],
        [
            'icon' => 'fa-comments',
            'h3' => 'Answers that are too short',
            'text' => 'In 10 minutes, the examiner needs to hear B2 skills: arguing, nuancing, giving examples. A 2-sentence answer gives them nothing to mark.',
            'do' => 'a simple pattern for every answer — 1 idea, 1 example, 1 nuance.',
        ],
    ];

    $steps = [
        ['Your level, section by section.', 'In your first class, your tutor places each skill against the level your application needs.'],
        ['A plan built on your gap.', "Your hours go to the sections where you're furthest from the target. No generic syllabus."],
        ['Live classes, 2 or 4 hours a week.', '1:1 or in a group of 2–5, on Google Meet. You get the class notes after every session.'],
        ['Timed mock exams.', 'Your student portal has exam-format tests and practice banks for each skill. Every piece of homework gets feedback.'],
    ];

    $levels = [
        ['Multi-year residence permit', 'A2', 'French level for residence permits', '/en/french-residence-permit-language/'],
        ['10-year resident card', 'B1', 'French level for residence permits', '/en/french-residence-permit-language/'],
        ['French citizenship', 'B2', 'The French citizenship language test', '/en/french-citizenship-language-test/'],
    ];

    $faqs = [
        [
            'q' => 'Is the TCF IRN accepted for French citizenship?',
            'a' => 'Yes. Your results must be under 2 years old and show an overall B2 level under the TCF IRN scoring rules. Applications filed before 1 January 2026 are judged on the old B1 level.',
        ],
        [
            'q' => 'How long are TCF IRN results valid?',
            'a' => '2 years from the date your attestation is issued. If your timeline is uncertain, look at the <a href="/en/delf-b2/" ' . $link . '>DELF B2</a> too: it\'s a diploma, and it never expires.',
        ],
        [
            'q' => "What's the difference between the TCF IRN and the TCF Tout Public?",
            'a' => 'The TCF IRN is the version built for integration, residence and citizenship in France. It tests A1 to B2, the levels those applications ask for. The TCF Tout Public is mainly used for study and work.',
        ],
        [
            'q' => 'How long does it take to go from B1 to B2?',
            'a' => "There's no universal answer. It depends on your gap in each section: someone at B2 in writing and B1 in speaking has a shorter road than someone at B1 everywhere. Your first class gives you an estimate.",
        ],
        [
            'q' => 'Can I take the TCF IRN online?',
            'a' => 'No. You take it at an approved test centre. The preparation is fully online, live with your tutor.',
        ],
        [
            'q' => 'Can I retake the TCF IRN?',
            'a' => "Yes, and each attempt costs a new fee. Your test centre tells you when you can re-register. It's better to book once your mock exams hit the target level in all 4 sections.",
        ],
        [
            'q' => 'Does Fluence Française run the TCF IRN?',
            'a' => 'No. We prepare you for it. You register with a test centre approved by France Éducation international.',
        ],
    ];

    $sources = [
        ['France Éducation international – TCF IRN', 'https://www.france-education-international.fr/article/tcf-integration-residence-et-nationalite'],
        ['Service-public.fr – citizenship', 'https://www.service-public.fr/particuliers/vosdroits/F2213'],
        ['Service-public.fr – residence cards', 'https://www.service-public.fr/particuliers/vosdroits/N110'],
    ];

    // JSON-LD: Course (courseMode online) · FAQPage · BreadcrumbList (Home + current page only)
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Course',
                'name' => 'TCF IRN Online Preparation',
                'description' => $metaDesc,
                'url' => $canonicalUrl,
                'inLanguage' => 'en',
                'dateModified' => $updatedIso,
                'courseMode' => 'online',
                'provider' => [
                    '@type' => 'EducationalOrganization',
                    'name' => $siteName,
                    'url' => 'https://fluencefrancaise.fr/en/',
                ],
                'hasCourseInstance' => [
                    '@type' => 'CourseInstance',
                    'courseMode' => 'online',
                ],
            ],
            [
                '@type' => 'FAQPage',
                'dateModified' => $updatedIso,
                'mainEntity' => array_map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f['a'])],
                ], $faqs),
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://fluencefrancaise.fr/en/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'TCF IRN', 'item' => $canonicalUrl],
                ],
            ],
        ],
    ];
?>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title); ?></title>
    <meta name="description" content="<?php echo e($metaDesc); ?>">
    <meta name="robots" content="<?php echo e($settings['robots'] ?? 'index, follow'); ?>">
    <link rel="canonical" href="<?php echo e($canonicalUrl); ?>">
    <link rel="alternate" hreflang="fr" href="<?php echo e($frUrl); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo e($canonicalUrl); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo e($frUrl); ?>">

    <?php echo $__env->make('partials.social-meta', [
        'ogType' => 'website',
        'ogUrl' => $canonicalUrl,
        'ogTitle' => $title,
        'ogDescription' => $metaDesc,
        'ogSiteName' => $siteName,
        'ogImage' => isset($settings['site_logo']) ? asset('storage/' . $settings['site_logo']) : null,
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <script type="application/ld+json"><?php echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>

    <?php echo $__env->make('partials.favicon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('partials.custom-scripts-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="antialiased bg-white">
    <?php echo $__env->make('partials.custom-scripts-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="landing-page">
        <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <main>
            <!-- SECTION 1 · Hero -->
            <section class="relative overflow-hidden bg-white pt-32 md:pt-40 pb-16 md:pb-24">
                <div class="hero-aurora-strong"></div>

                <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative">
                    <div class="max-w-3xl mx-auto text-center reveal">
                        <!-- Breadcrumb: Home › Exams › TCF IRN ("Exams" has no page: plain text) -->
                        <nav aria-label="Breadcrumb" class="flex justify-center">
                            <ol class="flex flex-wrap items-center gap-2 text-xs font-medium text-slate-400">
                                <li><a href="/en/" class="hover:text-primary-600 transition-colors">Home</a></li>
                                <li aria-hidden="true" class="text-slate-300">›</li>
                                <li>Exams</li>
                                <li aria-hidden="true" class="text-slate-300">›</li>
                                <li aria-current="page" class="text-slate-700 font-semibold">TCF IRN</li>
                            </ol>
                        </nav>

                        <span class="tricolor mt-6" style="height:3.5px;width:48px;"><i></i><i></i><i></i></span>

                        <h1 class="mt-5 text-[2.7rem] leading-[1.06] md:text-6xl font-semibold text-ink tracking-tight">
                            TCF IRN: Prepare for the <span class="swish text-primary-600">Exact Level</span> You Need
                        </h1>

                        <p class="mt-4 text-sm italic text-slate-500">
                            <time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time>
                        </p>

                        <p class="mt-6 text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                            The TCF IRN scores each skill separately, so we train the skills standing between you and the level your application requires.
                        </p>

                        <div class="mt-9 flex flex-col items-center gap-4">
                            <a href="<?php echo e($enrollUrl); ?>" class="btn btn-primary btn-lg">Enroll now <i class="fas fa-arrow-right text-xs"></i></a>
                            <p class="text-sm italic text-slate-500"><?php echo e($underButton); ?></p>
                        </div>

                        <ul class="mt-10 flex flex-wrap justify-center gap-3">
                            <?php $__currentLoopData = $facts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $fact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="inline-flex items-center gap-2 rounded-full bg-white/80 border border-slate-100 shadow-sm px-4 py-2 text-sm text-slate-600">
                                    <i class="fas <?php echo e(['fa-layer-group', 'fa-stopwatch', 'fa-file-lines'][$i]); ?> text-primary-600"></i>
                                    <?php echo e($fact); ?>

                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- SECTION 2 · The TCF IRN at a glance -->
            <section class="py-16 md:py-24 bg-mist">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                        <div class="lg:col-span-5 reveal">
                            <span class="tricolor"><i></i><i></i><i></i></span>
                            <h2 class="mt-4 text-3xl md:text-[2.7rem] leading-tight font-semibold text-ink">The TCF IRN at a glance</h2>
                            <p class="mt-5 text-lg text-slate-600 leading-relaxed">
                                The TCF IRN (Test de connaissance du français – Intégration, Résidence et Nationalité) is a French test accepted for a multi-year residence permit, a 10-year resident card and French citizenship. It takes 1 h 35 and has 4 sections. Your results are valid for 2 years.
                            </p>
                        </div>

                        <div class="lg:col-span-7 reveal" style="transition-delay:.1s">
                            <div class="relative bg-white rounded-4xl border border-slate-100 shadow-card overflow-hidden">
                                <div class="tricolor-bar"></div>
                                <table class="w-full text-left">
                                    <tbody class="divide-y divide-slate-100">
                                        <?php $__currentLoopData = $glance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr class="align-top">
                                                <th scope="row" class="w-[36%] sm:w-[30%] px-5 sm:px-7 py-4 sm:py-5 text-sm font-bold text-ink"><?php echo e($row[0]); ?></th>
                                                <td class="px-5 sm:px-7 py-4 sm:py-5 text-sm sm:text-[15px] text-slate-600 leading-relaxed"><?php echo e($row[1]); ?></td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 3 · The gap -->
            <section class="py-16 md:py-24 bg-white">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid lg:grid-cols-12 gap-10 lg:gap-16 items-start">
                        <div class="lg:col-span-5 reveal">
                            <span class="tricolor"><i></i><i></i><i></i></span>
                            <h2 class="mt-4 text-3xl md:text-[2.7rem] leading-tight font-semibold text-ink">Your gap is never the same in every skill</h2>
                        </div>
                        <div class="lg:col-span-7 space-y-5 reveal" style="transition-delay:.1s">
                            <p class="text-lg text-slate-600 leading-relaxed">
                                Your results show a level for each skill. For citizenship, the attestation must show an overall B2 level, calculated from all 4 skills under the TCF IRN scoring rules.
                            </p>
                            <p class="text-lg text-slate-600 leading-relaxed">
                                And the gap is rarely even. Plenty of people read at B2 and speak at B1. Others understand everything they hear, then freeze in front of a blank page.
                            </p>
                            <div class="rounded-2xl border-l-4 border-primary-600 bg-primary-50/70 p-5 shadow-sm">
                                <p class="text-lg text-slate-700 leading-relaxed">
                                    A retake means paying the fee again and waiting for another session. So we start by measuring your level in each of the 4 sections. Then your hours go where the gap is widest.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 4 · Exam format -->
            <section class="py-16 md:py-24 bg-mist">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto reveal">
                        <span class="tricolor"><i></i><i></i><i></i></span>
                        <h2 class="mt-4 text-3xl md:text-[2.7rem] leading-tight font-semibold text-ink">TCF IRN format: the 4 sections</h2>
                        <p class="mt-5 text-lg text-slate-600 leading-relaxed">
                            The TCF IRN has 4 compulsory sections, all taken on the same day. Listening and reading are multiple choice. Writing and speaking are marked by examiners. This format has applied since 12 May 2025 and tests up to B2.
                        </p>
                    </div>

                    <div class="mt-12 max-w-4xl mx-auto reveal">
                        <div class="bg-white rounded-4xl border border-slate-100 shadow-card overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left min-w-[480px]">
                                    <thead class="bg-[#002654] text-white">
                                        <tr>
                                            <th scope="col" class="px-5 sm:px-7 py-4 text-sm font-bold">Section</th>
                                            <th scope="col" class="px-5 sm:px-7 py-4 text-sm font-bold">Format</th>
                                            <th scope="col" class="px-5 sm:px-7 py-4 text-sm font-bold text-right">Time</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        <?php $__currentLoopData = $format; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <th scope="row" class="px-5 sm:px-7 py-4 text-sm sm:text-[15px] font-bold text-ink"><?php echo e($row[0]); ?></th>
                                                <td class="px-5 sm:px-7 py-4 text-sm sm:text-[15px] text-slate-600"><?php echo e($row[1]); ?></td>
                                                <td class="px-5 sm:px-7 py-4 text-sm sm:text-[15px] text-slate-600 text-right whitespace-nowrap"><?php echo e($row[2]); ?></td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                    <tfoot class="bg-primary-50/70 border-t border-primary-100">
                                        <tr>
                                            <th scope="row" class="px-5 sm:px-7 py-4 text-sm sm:text-[15px] font-bold text-ink">Total</th>
                                            <td class="px-5 sm:px-7 py-4"></td>
                                            <td class="px-5 sm:px-7 py-4 text-sm sm:text-[15px] font-bold text-ink text-right whitespace-nowrap">1 h 35</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 5 · Where points are lost -->
            <section class="py-16 md:py-24 bg-white">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto reveal">
                        <span class="tricolor"><i></i><i></i><i></i></span>
                        <h2 class="mt-4 text-3xl md:text-[2.7rem] leading-tight font-semibold text-ink">Where TCF IRN candidates lose points</h2>
                    </div>

                    <div class="mt-12 grid md:grid-cols-2 gap-5">
                        <?php $__currentLoopData = $traps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <article class="reveal card-glow flex flex-col bg-mist rounded-3xl border border-slate-100 p-7" style="transition-delay:<?php echo e($i * 60); ?>ms">
                                <span class="w-12 h-12 rounded-2xl grid place-content-center text-lg <?php echo e($i % 2 ? 'bg-accent-soft text-[#EF4135]' : 'bg-primary-50 text-primary-600'); ?>"><i class="fas <?php echo e($t['icon']); ?>"></i></span>
                                <h3 class="mt-5 text-xl font-bold text-ink"><?php echo e($t['h3']); ?></h3>
                                <p class="mt-2 text-slate-600 leading-relaxed flex-1"><?php echo e($t['text']); ?></p>
                                <p class="mt-5 rounded-2xl bg-white border border-slate-100 px-5 py-4 text-sm text-slate-700 leading-relaxed">
                                    <strong class="text-ink">What we do:</strong> <?php echo e($t['do']); ?>

                                </p>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </section>

            <!-- SECTION 6 · How we prepare you -->
            <section class="py-16 md:py-24 bg-mist">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto reveal">
                        <span class="tricolor"><i></i><i></i><i></i></span>
                        <h2 class="mt-4 text-3xl md:text-[2.7rem] leading-tight font-semibold text-ink">How we prepare you for the TCF IRN</h2>
                    </div>

                    <ol class="mt-12 grid md:grid-cols-2 gap-4 max-w-5xl mx-auto">
                        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="reveal card-glow flex items-start gap-4 bg-white rounded-2xl border border-slate-100 p-6" style="transition-delay:<?php echo e($i * 50); ?>ms">
                                <span class="w-9 h-9 rounded-full bg-primary-600 text-white grid place-content-center text-sm font-bold shrink-0" aria-hidden="true"><?php echo e($i + 1); ?></span>
                                <p class="text-slate-600 leading-relaxed"><strong class="text-ink"><?php echo e($s[0]); ?></strong> <?php echo e($s[1]); ?></p>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ol>

                    <div class="mt-10 flex flex-col items-center gap-4 reveal">
                        <a href="<?php echo e($enrollUrl); ?>" class="btn btn-primary btn-lg">Enroll now <i class="fas fa-arrow-right text-xs"></i></a>
                        <p class="text-sm italic text-slate-500 text-center"><?php echo e($underButton); ?></p>
                    </div>
                </div>
            </section>

            <!-- SECTION 7 · Which level for which goal -->
            <section class="py-16 md:py-24 bg-white">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto reveal">
                        <span class="tricolor"><i></i><i></i><i></i></span>
                        <h2 class="mt-4 text-3xl md:text-[2.7rem] leading-tight font-semibold text-ink">What TCF IRN level do you need?</h2>
                        <p class="mt-5 text-lg text-slate-600 leading-relaxed">
                            It depends on your application: A2 for a first multi-year residence permit, B1 for the 10-year resident card, B2 for citizenship. These levels have applied since 1 January 2026. Check which one applies to you before you book the test.
                        </p>
                    </div>

                    <div class="mt-12 max-w-4xl mx-auto reveal">
                        <div class="bg-white rounded-4xl border border-slate-100 shadow-card overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left min-w-[520px]">
                                    <thead class="bg-[#002654] text-white">
                                        <tr>
                                            <th scope="col" class="px-5 sm:px-7 py-4 text-sm font-bold">Application</th>
                                            <th scope="col" class="px-5 sm:px-7 py-4 text-sm font-bold">Level required</th>
                                            <th scope="col" class="px-5 sm:px-7 py-4 text-sm font-bold">Read more</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <th scope="row" class="px-5 sm:px-7 py-4 text-sm sm:text-[15px] font-bold text-ink"><?php echo e($row[0]); ?></th>
                                                <td class="px-5 sm:px-7 py-4">
                                                    <span class="inline-flex items-center justify-center min-w-[2.75rem] rounded-full bg-primary-50 text-primary-600 px-3 py-1 text-sm font-bold"><?php echo e($row[1]); ?></span>
                                                </td>
                                                <td class="px-5 sm:px-7 py-4 text-sm sm:text-[15px]"><a href="<?php echo e($row[3]); ?>" <?php echo $link; ?>><?php echo e($row[2]); ?></a></td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <p class="mt-8 text-base sm:text-lg text-slate-600 leading-relaxed text-center">
                            Citizenship by decree and the residence permit applications covered by the 2026 rules also need the <a href="/en/french-civic-exam/" <?php echo $link; ?>>French civic exam</a>. Not sure which test to take? <a href="/en/tcf-vs-tef-vs-delf/" <?php echo $link; ?>>Compare the TCF, TEF and DELF</a>.
                        </p>
                    </div>
                </div>
            </section>

            <!-- SECTION 8 · FAQ (H3 questions) -->
            <section id="faq" class="py-16 md:py-24 bg-mist">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid lg:grid-cols-12 gap-10 lg:gap-16 items-start">
                        <div class="lg:col-span-4 lg:sticky lg:top-28 reveal">
                            <span class="tricolor"><i></i><i></i><i></i></span>
                            <h2 class="mt-4 text-3xl md:text-[2.7rem] leading-tight font-semibold text-ink">TCF IRN FAQ</h2>
                        </div>

                        <div class="lg:col-span-8 space-y-3 reveal" style="transition-delay:.1s">
                            <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
                                    <h3 class="!text-base md:!text-lg">
                                        <button type="button" class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left gap-4 font-bold text-ink hover:text-primary-600"
                                            aria-expanded="false" aria-controls="faq-a-<?php echo e($i); ?>">
                                            <span><?php echo e($f['q']); ?></span>
                                            <i class="fas fa-plus text-primary-600 text-sm transition-transform duration-300 shrink-0" aria-hidden="true"></i>
                                        </button>
                                    </h3>
                                    <div id="faq-a-<?php echo e($i); ?>" class="faq-content hidden px-6 pb-6 text-slate-600 leading-relaxed"><?php echo $f['a']; ?></div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 9 · Final call to action + referral line -->
            <?php echo $__env->make('partials.cta-banner', [
                'sectionClass' => 'pt-16 md:pt-24 pb-10 bg-white',
                'eyebrow' => '',
                'title' => "Your level. The required level.<br class='hidden sm:inline'> We close the gap.",
                'description' => 'Your first class sets your level in each section and the plan to reach the one your application needs. You choose the pace: 2 or 4 hours a week.',
                'primaryButtonText' => 'Enroll now',
                'primaryButtonUrl' => $enrollUrl,
                'showSecondaryButton' => false,
                'helperText' => $underButton,
                'referralNote' => 'Coming with a friend? €50 off per month, for you and for them. <a href="/en/contact/#referral" class="font-semibold text-white underline underline-offset-4 hover:text-blue-100">Contact us</a>',
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <!-- SECTION 10 · Sources line -->
            <section class="pb-16 md:pb-20 bg-white">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl">
                    <p class="text-center text-xs sm:text-[13px] text-slate-500 leading-relaxed">
                        <strong class="text-slate-600">Sources:</strong>
                        <?php $__currentLoopData = $sources; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $src): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($i > 0): ?><span class="mx-1.5 text-slate-300">·</span><?php endif; ?><a href="<?php echo e($src[1]); ?>" target="_blank" rel="noopener" class="underline underline-offset-2 hover:text-primary-600"><?php echo e($src[0]); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </p>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    <script>
        // FAQ accordion (questions are H3 > button)
        document.querySelectorAll('.faq-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                var content = document.getElementById(this.getAttribute('aria-controls'));
                var icon = this.querySelector('i');
                var isOpen = this.getAttribute('aria-expanded') === 'true';
                content.classList.toggle('hidden', isOpen);
                this.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
                if (icon) icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(135deg)';
            });
        });
    </script>
</body>

</html>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/en/tcf-irn.blade.php ENDPATH**/ ?>