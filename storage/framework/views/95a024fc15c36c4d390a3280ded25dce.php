
<main class="guide-compare-spec">
    <section class="guide-section guide-hero" aria-labelledby="compare-title">
        <div class="guide-container">
            <nav class="guide-breadcrumb" aria-label="Breadcrumb">
                <a href="/en/">Home</a>
                <span aria-hidden="true">›</span>
                <span>Guides</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">TCF, TEF or DELF</span>
            </nav>
            <h1 id="compare-title">TCF, TEF or DELF: The Right Test in 3 Questions</h1>
            <p class="guide-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="guide-subhead">All 3 are accepted for your application, but they don't serve it equally, so here's how to choose without getting it wrong.</p>
            <div class="guide-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="guide-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
            <ol class="guide-decision">
                <li><a href="#question-1">1. France or Switzerland? →</a></li>
                <li><a href="#question-2">2. How much time? →</a></li>
                <li><a href="#question-3">3. Which skills are weaker? →</a></li>
            </ol>
        </div>
    </section>

    <section id="short-answer" class="guide-section" aria-labelledby="compare-short-title">
        <div class="guide-container">
            <h2 id="compare-short-title">TCF vs TEF vs DELF: the short answer</h2>
            <p>For a quick application, take the TCF IRN or TEF IRN: they're short and equivalent, but valid for 2 years. For an application that could drag on, or several applications in a row, take the <a href="/en/delf/">DELF</a>: it's longer, but valid for life. In French-speaking Switzerland, take the fide test or the DELF.</p>
        </div>
    </section>

    <section id="comparison" class="guide-section" aria-labelledby="compare-table-title">
        <div class="guide-container">
            <h2 id="compare-table-title">The full comparison</h2>
            <div class="guide-table-scroll" tabindex="0" role="region" aria-labelledby="compare-table-title">
                <table class="guide-comparison" aria-labelledby="compare-table-title">
                    <colgroup><col><col><col><col></colgroup>
                    <thead>
                        <tr>
                            <td></td>
                            <th scope="col">TCF IRN</th>
                            <th scope="col">TEF IRN</th>
                            <th scope="col">DELF (A2, B1, B2)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <th scope="row"><?php echo e($row[0]); ?></th>
                                <td><?php echo e($row[1]); ?></td>
                                <td><?php echo e($row[2]); ?></td>
                                <td><?php echo e($row[3]); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <th scope="row">Our page</th>
                            <td><a href="/en/tcf-irn/">TCF IRN</a></td>
                            <td><a href="/en/tef-irn/">TEF IRN</a></td>
                            <td><a href="/en/delf-a2/">DELF A2</a> · <a href="/en/delf-b1/">B1</a> · <a href="/en/delf-b2/">B2</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="questions" class="guide-section" aria-labelledby="compare-questions-title">
        <div class="guide-container">
            <h2 id="compare-questions-title">The right test in 3 questions</h2>

            <h3 id="question-1">1. Do you live in France or Switzerland?</h3>
            <p>In French-speaking Switzerland, look first at the <a href="/en/fide-test/">fide test</a>, built for Swiss applications. The DELF is accepted there too. The TCF IRN and TEF IRN are designed for French applications.</p>

            <h3 id="question-2">2. Is your timeline certain?</h3>
            <p>If you're filing soon and everything's ready, a test valid for 2 years is enough. If processing could drag on, or you're planning another application later (resident card, then citizenship), a lifetime diploma saves you from retaking a test.</p>

            <h3 id="question-3">3. What's your skill profile?</h3>
            <p>The TCF and TEF report each skill separately and also indicate an overall level. The DELF adds up the points, so a strong section can make up for a weaker one, as long as none drops below 5 out of 25. The scoring rules differ between exams.</p>
        </div>
    </section>

    <section id="tcf-vs-tef" class="guide-section" aria-labelledby="compare-easier-title">
        <div class="guide-container">
            <h2 id="compare-easier-title">TCF IRN or TEF IRN: which is easier?</h2>
            <p>Neither. They measure the same levels, with the same validity, for the same applications. The difference is the format, the dates and the centres near you.</p>
            <p>One rule does set them apart: on the TEF IRN, the 4 sections can't be separated. Leave 1, and you get no results at all. Whichever you choose, practise on the exact format you'll sit.</p>
        </div>
    </section>

    <section id="levels" class="guide-section" aria-labelledby="compare-levels-title">
        <div class="guide-container">
            <h2 id="compare-levels-title">What level should you aim for?</h2>
            <div class="guide-table-scroll" tabindex="0" role="region" aria-labelledby="compare-levels-title">
                <table class="guide-levels" aria-labelledby="compare-levels-title">
                    <colgroup><col><col></colgroup>
                    <thead><tr><th scope="col">Application</th><th scope="col">Level required since 2026</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><th scope="row"><a href="<?php echo e($level[1]); ?>"><?php echo e($level[0]); ?></a></th><td><?php echo e($level[2]); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <p class="guide-table-note">Citizenship by decree and the residence permit applications covered by the 2026 rules also need the <a href="/en/french-civic-exam/">civic exam</a> on top of the language test.</p>
        </div>
    </section>

    <section id="prepare" class="guide-section" aria-labelledby="compare-prepare-title">
        <div class="guide-container">
            <h2 id="compare-prepare-title">How we prepare you</h2>
            <p>We prepare all 3 formats. In your first class, your tutor measures your 4 skills, helps you pick the test that suits your application, then trains you on that exact format. Live classes, 2 or 4 hours a week, 1:1 or in a small group.</p>
            <div class="guide-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="guide-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
        </div>
    </section>

    <?php echo $__env->make('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'FAQ',
        'eyebrow' => 'YOUR QUESTIONS, ANSWERED',
        'description' => 'Clear answers before you take your next step.',
        'contactText' => 'Have another question?',
        'contactUrl' => '/en/contact/',
        'faqs' => $faqs,
        'questionHeading' => true,
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section id="enroll" class="py-16 sm:py-20 bg-white">
        <?php echo $__env->make('partials.cta-banner', [
            'sectionClass' => '',
            'eyebrow' => "LET'S GET YOU THERE",
            'title' => "Your level. The required level.<br class='hidden sm:inline'> We close the gap.",
            'description' => 'The right test, the right level, the right plan: it all starts with your first class. You choose the pace: 2 or 4 hours a week.',
            'primaryButtonText' => 'Enroll now',
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Talk to us',
            'secondaryButtonUrl' => '/en/contact/',
            'helperText' => 'Live classes on Google Meet · 1:1 or small group · Student portal included',
            'referralNote' => null,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="guide-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Coming with a friend? €50 off per month, for you and for them. <a href="/en/contact/#referral" class="font-semibold text-[#0055A4]">Contact us</a></p>
            <p class="guide-sources">Sources: <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/F2213" target="_blank" rel="noopener">Service-public.fr – citizenship</a> · <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/N110" target="_blank" rel="noopener">Service-public.fr – residence cards</a> · <a href="https://www.lefrancaisdesaffaires.fr/" target="_blank" rel="noopener">Le français des affaires – TEF IRN</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/tcf-vs-tef-vs-delf-en.blade.php ENDPATH**/ ?>