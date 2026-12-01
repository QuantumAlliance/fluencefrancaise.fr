
<main class="guide-delf-spec">
    <section class="guide-section guide-hero" aria-labelledby="delf-guide-title">
        <div class="guide-container">
            <nav class="guide-breadcrumb" aria-label="Breadcrumb">
                <a href="/en/">Home</a>
                <span aria-hidden="true">›</span>
                <span>Exams</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">DELF</span>
            </nav>
            <h1 id="delf-guide-title">DELF: Choose the Level Your Application Requires</h1>
            <p class="guide-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="guide-subhead">4 levels, A1 to B2, valid for life: we help you aim for the one your application needs, then prepare you for it.</p>
            <div class="guide-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="guide-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
        </div>
    </section>

    <section id="glance" class="guide-section" aria-labelledby="delf-glance-title">
        <div class="guide-container">
            <h2 id="delf-glance-title">The DELF at a glance</h2>
            <p>The DELF (Diplôme d'études en langue française) is an official French Ministry of Education diploma. It comes in 4 levels, A1 to B2, each standing alone and valid for life. It's one of the accepted proofs for residence permits and citizenship, in France and in Switzerland.</p>
            <div class="guide-table-scroll" tabindex="0" role="region" aria-labelledby="delf-glance-title">
                <table class="guide-levels" aria-labelledby="delf-glance-title">
                    <colgroup><col><col><col><col></colgroup>
                    <thead>
                        <tr>
                            <th scope="col">Diploma</th>
                            <th scope="col">Level</th>
                            <th scope="col">Most common use</th>
                            <th scope="col">Our page</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <th scope="row"><?php echo e($row[0]); ?></th>
                                <td><?php echo e($row[1]); ?></td>
                                <td><?php echo e($row[2]); ?></td>
                                <td>
                                    <?php if($row[3]): ?>
                                        <a href="<?php echo e($row[3]); ?>"><?php echo e($row[4]); ?></a>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="rules" class="guide-section" aria-labelledby="delf-rules-title">
        <div class="guide-container">
            <h2 id="delf-rules-title">3 rules to know before you choose</h2>
            <p><strong>1. You go straight to the level you need.</strong> You don't need the DELF A2 to sit the B1. Aim for the level your application requires, no more, no less.</p>
            <p><strong>2. Passing is decided out of 100.</strong> 4 sections, each marked out of 25. You need 50 out of 100 overall, with no section below 5 out of 25.</p>
            <p><strong>3. The diploma never expires.</strong> That's the big difference from the <a href="/en/tcf-irn/">TCF IRN</a> and <a href="/en/tef-irn/">TEF IRN</a>, whose results last 2 years.</p>
        </div>
    </section>

    <section id="applications" class="guide-section" aria-labelledby="delf-applications-title">
        <div class="guide-container">
            <h2 id="delf-applications-title">Which DELF for which application?</h2>
            <p>Start from your goal. The right diploma matches the required level.</p>
            <div class="guide-table-scroll" tabindex="0" role="region" aria-labelledby="delf-applications-title">
                <table class="guide-applications" aria-labelledby="delf-applications-title">
                    <colgroup><col><col><col></colgroup>
                    <thead>
                        <tr>
                            <th scope="col">Your goal</th>
                            <th scope="col">Level required</th>
                            <th scope="col">Recommended diploma</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row"><a href="/en/french-residence-permit-language/#multi-year-permit">Multi-year permit</a></th>
                            <td>A2</td>
                            <td>DELF A2</td>
                        </tr>
                        <tr>
                            <th scope="row"><a href="/en/french-residence-permit-language/#resident-card">10-year resident card</a></th>
                            <td>B1</td>
                            <td>DELF B1</td>
                        </tr>
                        <tr>
                            <th scope="row"><a href="/en/french-citizenship-language-test/">French citizenship</a></th>
                            <td>B2</td>
                            <td>DELF B2</td>
                        </tr>
                        <tr>
                            <th scope="row"><a href="/en/c-permit-switzerland/">Swiss C permit</a></th>
                            <td>A2 or B1 spoken</td>
                            <td>DELF A2 or B1, or the <a href="/en/fide-test/">fide test</a></td>
                        </tr>
                        <tr>
                            <th scope="row"><a href="/en/swiss-citizenship/">Swiss citizenship</a></th>
                            <td>At least B1 spoken, A2 written</td>
                            <td>DELF B1</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="guide-table-note">Torn between a diploma and a test? <a href="/en/tcf-vs-tef-vs-delf/">Compare the TCF, TEF and DELF</a>.</p>
        </div>
    </section>

    <section id="dalf" class="guide-section" aria-labelledby="delf-dalf-title">
        <div class="guide-container">
            <h2 id="delf-dalf-title">What about the DALF?</h2>
            <p>The DALF certifies the advanced levels, C1 and C2. No residence or citizenship application requires them: the DELF B2 covers the highest level asked for, the one for French citizenship.</p>
        </div>
    </section>

    <section id="prepare" class="guide-section" aria-labelledby="delf-prepare-title">
        <div class="guide-container">
            <h2 id="delf-prepare-title">How we prepare you for the DELF</h2>
            <ol class="guide-steps">
                <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><strong><?php echo e($step[1]); ?>.</strong> <?php echo e($step[2]); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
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
            'description' => 'Your first class sets your level and the diploma to aim for. You choose the pace: 2 or 4 hours a week.',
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
            <p class="guide-sources">Sources: <a href="<?php echo e($feiSource); ?>" target="_blank" rel="noopener">France Éducation international – DELF tout public</a> · <a href="<?php echo e($digiSource); ?>" target="_blank" rel="noopener">Digischool – how the DELF works</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/delf-en.blade.php ENDPATH**/ ?>