
<main class="swiss-citizenship-spec">
    <section class="goal-section goal-hero" aria-labelledby="swiss-citizenship-title">
        <div class="goal-container">
            <nav class="goal-breadcrumb" aria-label="Breadcrumb">
                <a href="/en/">Home</a>
                <span aria-hidden="true">›</span>
                <span>Switzerland</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">Citizenship</span>
            </nav>
            <h1 id="swiss-citizenship-title">Swiss Citizenship: Reach the Language Level Required</h1>
            <p class="goal-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="goal-subhead">Becoming Swiss takes at least B1 spoken and A2 written French, and we prepare you for that level and for the interview.</p>
            <div class="goal-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="goal-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
            <ul class="goal-facts" role="list">
                <li>fide test and DELF prep</li>
                <li>Focused B1 speaking</li>
                <li>Online, anywhere in French-speaking Switzerland</li>
            </ul>
        </div>
    </section>

    <section id="requirements" class="goal-section" aria-labelledby="swiss-requirements-title">
        <div class="goal-container">
            <h2 id="swiss-requirements-title">Swiss citizenship requirements</h2>
            <p>For ordinary naturalisation, you need a C permit, at least 10 years of residence in Switzerland including 3 of the last 5, and successful integration. The minimum language level is B1 spoken and A2 written. Your canton and commune add their own conditions.</p>
            <div class="goal-table-scroll" tabindex="0" role="region" aria-labelledby="swiss-requirements-title">
                <table class="goal-requirements" aria-labelledby="swiss-requirements-title">
                    <colgroup><col><col></colgroup>
                    <thead><tr><th scope="col">Requirement</th><th scope="col">What's asked</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $requirements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <th scope="row"><?php echo e($row[0]); ?></th>
                                <td>
                                    <?php if($row[1] === 'cpermit'): ?>
                                        A <a href="/en/c-permit-switzerland/">C permit</a><?php echo e($row[3]); ?>

                                    <?php else: ?>
                                        <?php echo e($row[2]); ?>

                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="language" class="goal-section" aria-labelledby="swiss-language-title">
        <div class="goal-container">
            <h2 id="swiss-language-title">Swiss citizenship language requirements</h2>
            <p>The federal minimum is B1 spoken (speaking and listening) and A2 written. Some cantons ask for more; Geneva applies the federal minimum. Check your canton's rule before you book a test.</p>
            <p>Your level is measured in your canton's official language, which is French in Romandie. You prove it with the <a href="/en/fide-test/">fide test</a>, a <a href="/en/delf-b1/">DELF B1</a> diploma or higher, your mother tongue or your schooling.</p>
            <p>The key gap is speaking. B1 means telling a story, explaining, and giving and defending your opinion. It's also what you'll need on interview day.</p>
        </div>
    </section>

    <section id="interview" class="goal-section" aria-labelledby="swiss-interview-title">
        <div class="goal-container">
            <h2 id="swiss-interview-title">Language counts twice: test and interview</h2>
            <p>Cantons also check what you know about Switzerland and your canton: geography, history, politics, social life. Depending on the canton, that means an interview, a test, or both.</p>
            <p>It all happens in French. A candidate who knows the answers but struggles to express them starts at a disadvantage. So your speaking does 2 jobs: proving your level, then showing your integration.</p>
        </div>
    </section>

    <section id="marriage" class="goal-section" aria-labelledby="swiss-marriage-title">
        <div class="goal-container">
            <h2 id="swiss-marriage-title">Swiss citizenship by marriage</h2>
            <p>If you're married to a Swiss citizen, a facilitated procedure exists. For applicants living in Switzerland, it requires, among other things, 3 years of marriage and 5 years of residence in Switzerland, including the year before you apply. Spouses of Swiss citizens living abroad may qualify after 6 years of marriage if they have close ties with Switzerland. Your integration, language included, is still assessed, so check what applies to your case.</p>
        </div>
    </section>

    <section id="prepare" class="goal-section" aria-labelledby="swiss-prepare-title">
        <div class="goal-container">
            <h2 id="swiss-prepare-title">How we prepare you</h2>
            <ol class="goal-steps">
                <li><strong>Your canton's target.</strong> We check the spoken and written level required where you live.</li>
                <li><strong>Your speaking, measured in your first class.</strong> Your tutor places your speaking and listening against B1.</li>
                <li><strong>The test, then the interview.</strong> We prepare you for the <a href="/en/fide-test/">fide test</a> or <a href="/en/delf/">DELF</a>, then for the interview in French: your background, your commune, Switzerland.</li>
                <li><strong>Live classes, 2 or 4 hours a week.</strong> 1:1 or in a group of 2–5, with notes and practice in your student portal.</li>
            </ol>
            <div class="goal-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="goal-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
        </div>
    </section>

    <?php echo $__env->make('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'Swiss citizenship FAQ',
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
            'description' => 'Your first class measures your speaking and writing against your canton\'s level. You choose the pace: 2 or 4 hours a week.',
            'primaryButtonText' => 'Enroll now',
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Talk to us',
            'secondaryButtonUrl' => '/en/contact/',
            'helperText' => 'Live classes on Google Meet · 1:1 or small group · Student portal included',
            'referralNote' => null,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="goal-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Coming with a friend? €50 off per month, for you and for them. <a href="/en/contact/#referral" class="font-semibold text-[#0055A4]">Contact us</a></p>
            <p class="goal-sources">Sources: <a href="<?php echo e($genevaSource); ?>" target="_blank" rel="noopener">Republic and Canton of Geneva – Becoming Swiss</a> · <a href="<?php echo e($richmondSource); ?>" target="_blank" rel="noopener">Richmond Chambers – ordinary naturalisation</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/swiss-citizenship-en.blade.php ENDPATH**/ ?>