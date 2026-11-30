
<main class="delf-b2-page">
    <section class="delf-section delf-hero" aria-labelledby="delf-title">
        <div class="delf-container">
            <nav class="delf-breadcrumb" aria-label="Breadcrumb">
                <a href="/en/">Home</a>
                <span aria-hidden="true">›</span>
                <span>Exams</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">DELF B2</span>
            </nav>
            <h1 id="delf-title">DELF B2: The B2 Diploma That Never Expires</h1>
            <p class="delf-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="delf-subhead">The DELF B2 proves your level for French citizenship for life, and we prepare you for all 4 sections with detailed corrections.</p>
            <div class="delf-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="delf-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
            <ul class="delf-facts" role="list">
                <?php $__currentLoopData = $facts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($fact); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>

    <section id="at-a-glance" class="delf-section" aria-labelledby="delf-overview-title">
        <div class="delf-container">
            <h2 id="delf-overview-title">The DELF B2 at a glance</h2>
            <p>The DELF B2 (Diplôme d'études en langue française) is a diploma awarded by the French Ministry of Education through France Éducation international. It certifies B2 across 4 sections, each marked out of 25. You pass with 50 out of 100 and no section below 5 out of 25. It's valid for life.</p>
            <table class="delf-overview" aria-labelledby="delf-overview-title">
                <tbody>
                    <?php $__currentLoopData = $glanceRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><th scope="row"><?php echo e($row[0]); ?></th><td><?php echo e($row[1]); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </section>

    <section id="why" class="delf-section" aria-labelledby="delf-why-title">
        <div class="delf-container">
            <h2 id="delf-why-title">Why choose the DELF B2 over a test?</h2>
            <p>The TCF IRN and TEF IRN give you results valid for 2 years. The DELF B2 is a diploma: once you have it, it counts forever. If your citizenship application could take a while, that difference matters.</p>
            <p>The scoring differs too. The TCF and TEF give a level for each skill and an overall level. The DELF B2 is passed on an overall score, so a strong section can make up for a weaker one, as long as none drops below 5 out of 25.</p>
            <p>The trade-off: the DELF is longer, and each centre runs it on fixed session dates. You prepare it with a calendar in mind.</p>
        </div>
    </section>

    <section id="sections" class="delf-section" aria-labelledby="delf-format-title">
        <div class="delf-container">
            <h2 id="delf-format-title">The 4 sections of the DELF B2</h2>
            <table class="delf-format" aria-labelledby="delf-format-title">
                <colgroup><col><col><col></colgroup>
                <thead><tr><th scope="col">Section</th><th scope="col">What you do</th><th scope="col">Marks</th></tr></thead>
                <tbody>
                    <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><th scope="row"><?php echo e($section[1]); ?></th><td><?php echo e($section[2]); ?></td><td><?php echo e($section[3]); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            <p class="delf-table-note">The first 3 sections are taken together, in 2 h 30. The speaking test lasts 20 minutes, after 30 minutes of prep.</p>
        </div>
    </section>

    <section class="delf-section" aria-labelledby="delf-points-title">
        <div class="delf-container">
            <h2 id="delf-points-title">Where DELF B2 candidates lose points</h2>
            <h3>The elimination mark</h3>
            <p>Score 70 out of 100 overall but 4 out of 25 in writing, and you don't get the diploma. 1 neglected section is enough.</p>
            <p>What we do: we identify your most fragile section in your first class and secure it first.</p>
            <h3>An essay that doesn't take a side</h3>
            <p>At B2, the examiner expects a clear opinion, backed by arguments and examples. A text that lists pros and cons without concluding risks staying at B1.</p>
            <p>What we do: a 10-minute plan — thesis, 2 arguments, 1 objection, 1 proposal — then the writing.</p>
            <h3>Reading your speaking notes aloud</h3>
            <p>With 30 minutes of prep, it's tempting to write a script and read it. But the examiner is assessing how you speak and react.</p>
            <p>What we do: keyword-only notes, and simulations where your tutor pushes back, as the examiner will.</p>
            <h3>The debate after your presentation</h3>
            <p>After you present, the examiner discusses your ideas and may challenge them to see if you can defend your position. It isn't a trap: it's the test.</p>
            <p>What we do: phrases to concede, nuance and hold your view without losing the thread.</p>
        </div>
    </section>

    <section id="prepare" class="delf-section" aria-labelledby="delf-prepare-title">
        <div class="delf-container">
            <h2 id="delf-prepare-title">How we prepare you for the DELF B2</h2>
            <ol class="delf-steps">
                <?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><strong><?php echo e($step[1]); ?>.</strong> <?php echo e($step[2]); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
            <div class="delf-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="delf-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
        </div>
    </section>

    <section id="applications" class="delf-section" aria-labelledby="delf-applications-title">
        <div class="delf-container">
            <h2 id="delf-applications-title">Which applications does the DELF B2 cover?</h2>
            <table class="delf-applications" aria-labelledby="delf-applications-title">
                <colgroup><col><col><col></colgroup>
                <thead><tr><th scope="col">Application</th><th scope="col">Level required</th><th scope="col">Is DELF B2 enough?</th></tr></thead>
                <tbody>
                    <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><th scope="row"><a href="<?php echo e($application[1]); ?>"><?php echo e($application[0]); ?></a></th><td><?php echo e($application[2]); ?></td><td><?php echo $application[3]; ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            <p class="delf-table-note">In France, citizenship by decree and most first residence permits now also need the <a href="<?php echo e($civicUrl); ?>">civic exam</a>. Weighing it against a test? <a href="<?php echo e($compareUrl); ?>">Compare the TCF, TEF and DELF</a>.</p>
        </div>
    </section>

    <?php echo $__env->make('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'DELF B2 FAQ',
        'eyebrow' => 'YOUR QUESTIONS, ANSWERED',
        'description' => 'Clear answers before you take your next step.',
        'contactText' => 'Have another question?',
        'contactUrl' => $contactUrl,
        'faqs' => $faqs,
        'questionHeading' => true,
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section id="enroll" class="py-16 sm:py-20 bg-white">
        <?php echo $__env->make('partials.cta-banner', [
            'sectionClass' => '',
            'eyebrow' => "LET'S GET YOU THERE",
            'title' => "Your level. The required level.<br class='hidden sm:inline'> We close the gap.",
            'description' => 'Your first class measures your 4 sections against B2 and sets the plan up to your session. You choose the pace: 2 or 4 hours a week.',
            'primaryButtonText' => 'Enroll now',
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Talk to us',
            'secondaryButtonUrl' => $contactUrl,
            'helperText' => 'Live classes on Google Meet · 1:1 or small group · Student portal included',
            'referralNote' => null,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="delf-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Coming with a friend? €50 off per month, for you and for them. <a href="<?php echo e($referralUrl); ?>" class="font-semibold text-[#0055A4]">Contact us</a></p>
            <p class="mt-3">All levels: <a href="<?php echo e($delfUrl); ?>">the DELF, A1 to B2</a>.</p>
            <p class="mt-6">Sources: <a href="<?php echo e($delfSource); ?>" target="_blank" rel="noopener">France Éducation international – DELF B2</a> · <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/F2213" target="_blank" rel="noopener">Service-public.fr – citizenship</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/delf-b2-en.blade.php ENDPATH**/ ?>