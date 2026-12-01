
<main class="civic-exam-page">
    <section class="civic-section civic-hero" aria-labelledby="civic-title">
        <div class="civic-container">
            <nav class="civic-breadcrumb" aria-label="Breadcrumb">
                <a href="/en/">Home</a>
                <span aria-hidden="true">›</span>
                <span>France</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">Civic exam</span>
            </nav>
            <h1 id="civic-title">French Civic Exam: <span class="text-[#0055A4]">Get Your 32 Out of 40</span></h1>
            <p class="civic-updated"><time datetime="<?php echo e($updatedIso); ?>"><?php echo e($updatedLabel); ?></time></p>
            <p class="civic-subhead">40 questions in French, 45 minutes, 80% to pass: the civic exam tests what you know about France, and how fast you read French.</p>
            <div class="civic-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="civic-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
            <ul class="civic-facts" role="list">
                <?php $__currentLoopData = $facts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($fact); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </section>

    <section class="civic-section" id="at-a-glance" aria-labelledby="civic-overview-title">
        <div class="civic-container">
            <h2 id="civic-overview-title">The French civic exam at a glance</h2>
            <p>Since 1 January 2026, the examen civique is compulsory for citizenship by decree and for most first multi-year residence permits and first 10-year resident cards. It's 40 multiple-choice questions in French, in 45 minutes. You need 32 correct answers, or 80%.</p>
            <table class="civic-overview" aria-labelledby="civic-overview-title">
                <tbody>
                    <?php $__currentLoopData = $glance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><th scope="row"><?php echo e($label); ?></th><td><?php echo e($value); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="civic-section" id="who" aria-labelledby="civic-who-title">
        <div class="civic-container">
            <h2 id="civic-who-title">Who has to take the civic exam?</h2>
            <p>You need it if you're applying for:</p>
            <ul class="civic-list">
                <?php $__currentLoopData = $who; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($item); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <p>Exemptions: people over 65 don't take it. For a first multi-year permit, excluded categories include permits outside the republican integration contract, subsidiary protection and stateless status. For resident cards, exemptions depend on the card category. A health condition or disability can lead to adapted conditions or an exemption, with a medical certificate.</p>
            <p>It comes on top of the language test, not instead of it. Depending on your application, you also need <a href="<?php echo e($permitUrl); ?>">A2 or B1 for a residence card</a> or <a href="<?php echo e($langUrl); ?>">B2 for citizenship</a>. Citizenship by declaration, after marriage for example, follows different rules.</p>
        </div>
    </section>

    <section class="civic-section" id="themes" aria-labelledby="civic-themes-title">
        <div class="civic-container">
            <h2 id="civic-themes-title">The 5 themes of the civic exam</h2>
            <p>The questions cover 5 themes. 28 test what you know. The other 12 describe an everyday situation and ask for the right response. The ministry has published the knowledge questions; the situation questions aren't public.</p>
            <ol class="civic-list">
                <?php $__currentLoopData = $themes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $theme): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><strong><?php echo e($theme[1]); ?>:</strong> <?php echo e($theme[2]); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
            <p>Memorising a list won't get you through the 12 situations. You need to understand the principles to spot the right answer in a case you've never seen.</p>
        </div>
    </section>

    <section class="civic-section" aria-labelledby="civic-reading-title">
        <div class="civic-container">
            <h2 id="civic-reading-title">Why the civic exam is also a French test</h2>
            <p>45 minutes for 40 questions is 67.5 seconds a question. Every question is in French, with no translation. The situation questions in particular are short texts you have to read and understand fast.</p>
            <p>Knowing the answer is no use if the question loses you. Misread 1 word like suffrage, collectivité or laïcité, and the point is gone.</p>
            <p><strong>You can afford 8 mistakes. Not 9.</strong> That's why we train the knowledge and the reading together.</p>
        </div>
    </section>

    <section class="civic-section" id="prepare" aria-labelledby="civic-prepare-title">
        <div class="civic-container">
            <h2 id="civic-prepare-title">How we prepare you for the civic exam</h2>
            <ol class="civic-list">
                <?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>
                        <strong><?php echo e($step[1]); ?>.</strong>
                        <?php if($loop->last): ?>
                            The civic exam is part of your classes at no extra cost, alongside your <a href="<?php echo e($tcfUrl); ?>">TCF IRN</a>, <a href="<?php echo e($tefUrl); ?>">TEF IRN</a> or <a href="<?php echo e($delfUrl); ?>">DELF</a> prep.
                        <?php else: ?>
                            <?php echo e($step[2]); ?>

                        <?php endif; ?>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
            <div class="civic-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="civic-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
        </div>
    </section>

    <?php echo $__env->make('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'French civic exam FAQ',
        'eyebrow' => 'YOUR QUESTIONS, ANSWERED',
        'description' => 'Clear answers before you take your next step.',
        'contactText' => 'Have another question?',
        'contactUrl' => $contactUrl,
        'faqs' => $faqs,
        'questionHeading' => true,
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section class="py-16 sm:py-20 bg-white" id="civic-enroll">
        <?php echo $__env->make('partials.cta-banner', [
            'sectionClass' => '',
            'eyebrow' => "LET'S GET YOU THERE",
            'title' => "Your level. The required level.<br class='hidden sm:inline'> We close the gap.",
            'description' => 'The civic exam and the language test are best prepared together. Same tutor, same classes, 2 or 4 hours a week, with civic-exam prep included at no extra cost.',
            'primaryButtonText' => 'Enroll now',
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Talk to us',
            'secondaryButtonUrl' => $contactUrl,
            'helperText' => 'Live classes on Google Meet · 1:1 or small group · Student portal included',
            'referralNote' => null,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="civic-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Coming with a friend? €50 off per month, for you and for them. <a href="<?php echo e($referralUrl); ?>" class="font-semibold text-[#0055A4]">Contact us</a></p>
            <p class="mt-3">Applying for citizenship? <a href="<?php echo e($guideUrl); ?>">Read our French citizenship guide</a>.</p>
            <p class="mt-6">Sources: <a href="<?php echo e($spCards); ?>" target="_blank" rel="noopener">Service-public.fr – residence cards</a> · <a href="<?php echo e($spCitizenship); ?>" target="_blank" rel="noopener">Service-public.fr – citizenship</a></p>
        </div>
    </section>
</main>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/french-civic-exam-en.blade.php ENDPATH**/ ?>