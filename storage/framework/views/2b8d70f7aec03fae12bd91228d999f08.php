
<main class="fide-exam-page">
    <section class="fide-section fide-hero" aria-labelledby="fide-title">
        <div class="fide-container">
            <nav class="fide-breadcrumb" aria-label="Breadcrumb">
                <a href="/en/">Home</a>
                <span aria-hidden="true">›</span>
                <span>Switzerland</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">fide test</span>
            </nav>
            <h1 id="fide-title">fide Test: Reach the Level Your Permit Requires</h1>
            <p class="fide-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="fide-subhead">The fide test checks the French you use every day in Switzerland, and we prepare you for the exact level your permit needs.</p>
            <div class="fide-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="fide-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
            <ul class="fide-facts" role="list">
                <?php $__currentLoopData = $facts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($fact); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>

    <section class="fide-section" aria-labelledby="fide-overview-title">
        <div class="fide-container">
            <h2 id="fide-overview-title">The fide test at a glance</h2>
            <p>The fide test is the language test built for Swiss immigration procedures: residence permits and citizenship. It has a 40-minute spoken part and a 60-minute written part. It tests levels A1, A2 and B1, using situations from everyday life in Switzerland.</p>
            <table class="fide-overview" aria-labelledby="fide-overview-title">
                <tbody>
                    <?php $__currentLoopData = $glance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><th scope="row"><?php echo e($label); ?></th><td><?php echo e($value); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="fide-section" aria-labelledby="fide-levels-title">
        <div class="fide-container">
            <h2 id="fide-levels-title">What fide level does your permit need?</h2>
            <p>It depends on your application. Your level is measured in the national language where you live. In Romandie (Geneva, Vaud, Neuchâtel, Jura and the French-speaking parts of Bern, Fribourg and Valais), that's French. For citizenship, the federal minimum is B1 spoken and A2 written, and some cantons ask for more.</p>
            <div class="fide-table-scroll" tabindex="0" role="region" aria-labelledby="fide-levels-title">
                <table class="fide-levels" aria-labelledby="fide-levels-title">
                    <colgroup><col><col><col></colgroup>
                    <thead><tr><th scope="col">Application</th><th scope="col">Spoken</th><th scope="col">Written</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">B permit (some cases)</th><td>A1</td><td>—</td></tr>
                        <tr><th scope="row"><a href="<?php echo e($cPermitUrl); ?>">Ordinary C permit</a></th><td>A2</td><td>A1</td></tr>
                        <tr><th scope="row"><a href="<?php echo e($cPermitUrl); ?>">Early C permit</a> (after 5 years)</th><td>B1</td><td>A1</td></tr>
                        <tr><th scope="row"><a href="<?php echo e($citizenshipUrl); ?>">Swiss citizenship</a></th><td>B1</td><td>A2 (federal minimum)</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="fide-table-note">Notice the gap between the 2 columns. For a C permit, the spoken level is higher than the written one, so that's usually where your prep should start.</p>
        </div>
    </section>

    <section class="fide-section" aria-labelledby="fide-format-title">
        <div class="fide-container">
            <h2 id="fide-format-title">fide test format</h2>
            <div class="fide-table-scroll" tabindex="0" role="region" aria-labelledby="fide-format-title">
                <table class="fide-format" aria-labelledby="fide-format-title">
                    <colgroup><col><col><col></colgroup>
                    <thead><tr><th scope="col">Part</th><th scope="col">What you do</th><th scope="col">Time</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Spoken, “Parler et comprendre”</th><td>Talk with an examiner and follow everyday situations</td><td>40 min</td></tr>
                        <tr><th scope="row">Written, “Lire et écrire”</th><td>Read documents and write short texts about life in Switzerland</td><td>60 min</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="fide-table-note">The situations come from real life: work, the doctor's surgery, the commune (local council). You can take both parts together or separately. If your application only needs a spoken level, the spoken part alone may be enough.</p>
        </div>
    </section>

    <section class="fide-section" aria-labelledby="fide-points-title">
        <div class="fide-container">
            <h2 id="fide-points-title">Where fide candidates lose points</h2>
            <h3 id="fide-vocabulary-title">Textbook French isn't Swiss French</h3>
            <p>The test is set in Switzerland, but most courses teach the French of France. 7 differences that catch candidates out:</p>
            <div class="fide-table-scroll" tabindex="0" role="region" aria-labelledby="fide-vocabulary-title">
                <table class="fide-vocabulary" aria-labelledby="fide-vocabulary-title">
                    <thead><tr><th scope="col">Swiss French</th><th scope="col">French in France</th><th scope="col">Meaning</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $vocab; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$swiss, $france, $meaning]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><th scope="row"><?php echo e($swiss); ?></th><td><?php echo e($france); ?></td><td><?php echo e($meaning); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <p class="fide-table-note">An appointment “pour le dîner” isn't in the evening. A detail like that costs you an answer.</p>
            <p>What we do: Swiss scenarios, with the vocabulary of the region you live in.</p>
            <h3>Being afraid to ask for a repeat</h3>
            <p>In the spoken part, many candidates go quiet rather than admit they didn't understand. But asking for clarification is part of communicating. “Pardon, vous pouvez répéter ?” beats silence.</p>
            <p>What we do: we drill the phrases that keep a conversation going until they come out without thinking.</p>
            <h3>Writing too ambitiously</h3>
            <p>At A1 or A2, a simple message that covers the whole task scores better than an ambitious sentence full of mistakes. The task first, style second.</p>
            <p>What we do: message templates for everyday situations — excusing an absence, moving an appointment, replying to your letting agency.</p>
            <h3>Preparing for the wrong level</h3>
            <p>Preparing for B1 when your permit needs A2 costs you months. Aiming for A2 when your canton requires B1 gets you a refusal.</p>
            <p>What we do: we check the level your application requires first, then build the plan.</p>
        </div>
    </section>

    <section class="fide-section" aria-labelledby="fide-locations-title">
        <div class="fide-container">
            <h2 id="fide-locations-title">Preparing for the fide test in Geneva, Lausanne, Fribourg, Neuchâtel or Sion</h2>
            <p>Our classes are live and online. You prepare from home, wherever you live in Romandie, at times that suit you. You take the test itself at a fide test centre: the list of centres and dates is on <a href="<?php echo e($fideSource); ?>" target="_blank" rel="noopener">fide-service.ch</a>.</p>
        </div>
    </section>

    <section class="fide-section" aria-labelledby="fide-prepare-title">
        <div class="fide-container">
            <h2 id="fide-prepare-title">How we prepare you for the fide test</h2>
            <ol class="fide-steps">
                <?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><strong><?php echo e($step[1]); ?>.</strong> <?php echo e($step[2]); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
            <div class="fide-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="fide-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
        </div>
    </section>

    <?php echo $__env->make('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'fide test FAQ',
        'eyebrow' => 'YOUR QUESTIONS, ANSWERED',
        'description' => 'Clear answers before you take your next step.',
        'contactText' => 'Have another question?',
        'contactUrl' => $contactUrl,
        'faqs' => $faqs,
        'questionHeading' => true,
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section class="py-16 sm:py-20 bg-white" id="fide-enroll">
        <?php echo $__env->make('partials.cta-banner', [
            'sectionClass' => '',
            'eyebrow' => "LET'S GET YOU THERE",
            'title' => "Your level. The required level.<br class='hidden sm:inline'> We close the gap.",
            'description' => 'Your first class measures your speaking and writing against the level your permit needs. You choose the pace: 2 or 4 hours a week.',
            'primaryButtonText' => 'Enroll now',
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Talk to us',
            'secondaryButtonUrl' => $contactUrl,
            'helperText' => 'Live classes on Google Meet · 1:1 or small group · Student portal included',
            'referralNote' => null,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="fide-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Coming with a friend? €50 off per month, for you and for them. <a href="<?php echo e($referralUrl); ?>" class="font-semibold text-[#0055A4]">Contact us</a></p>
            <p class="mt-6">Sources: <a href="<?php echo e($fideSource); ?>" target="_blank" rel="noopener">fide – the fide test</a> · <a href="<?php echo e($richmondSource); ?>" target="_blank" rel="noopener">Richmond Chambers – C permit language levels</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/fide-test-en.blade.php ENDPATH**/ ?>