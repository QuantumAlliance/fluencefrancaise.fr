{{-- Page 14: PDF copy and structure, with the approved shared FAQ and CTA designs. --}}
<main class="delf-a2-page">
    <section class="delf-section delf-hero" aria-labelledby="delf-title">
        <div class="delf-container">
            <nav class="delf-breadcrumb" aria-label="Breadcrumb">
                <a href="/en/">Home</a>
                <span aria-hidden="true">›</span>
                <span>Exams</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">DELF A2</span>
            </nav>
            <h1 id="delf-title">DELF A2: Prove A2 for Your Residence Permit</h1>
            <p class="delf-updated"><time datetime="{{ $updatedIso }}">{{ $updatedLabel }}</time></p>
            <p class="delf-subhead">Since 2026, France's multi-year permit requires A2, and the DELF A2 proves it for life. We prepare you for it, live.</p>
            <div class="delf-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="delf-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
            <ul class="delf-facts" role="list">
                @foreach($facts as $fact)
                    <li>{{ $fact[1] }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <section id="at-a-glance" class="delf-section" aria-labelledby="delf-overview-title">
        <div class="delf-container">
            <h2 id="delf-overview-title">The DELF A2 at a glance</h2>
            <p>The DELF A2 is an official French Ministry of Education diploma. It certifies solid elementary French: you can handle simple everyday situations. It has 4 sections marked out of 25. You pass with 50 out of 100 and no section below 5 out of 25, and it's valid for life.</p>
            <table class="delf-overview" aria-labelledby="delf-overview-title">
                <tbody>
                    @foreach($glanceRows as $row)
                        <tr><th scope="row">{{ $row[0] }}</th><td>{{ $row[1] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section id="sections" class="delf-section" aria-labelledby="delf-format-title">
        <div class="delf-container">
            <h2 id="delf-format-title">The 4 sections of the DELF A2</h2>
            <table class="delf-format" aria-labelledby="delf-format-title">
                <colgroup><col><col><col></colgroup>
                <thead><tr><th scope="col">Section</th><th scope="col">What you do</th><th scope="col">Marks</th></tr></thead>
                <tbody>
                    @foreach($sections as $section)
                        <tr><th scope="row">{{ $section[0] }}</th><td>{{ $section[1] }}</td><td>{{ $section[2] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
            <p class="delf-table-note">The first 3 sections are taken together, in about 1 h 40. The oral lasts 6 to 8 minutes, after 10 minutes of prep.</p>
        </div>
    </section>

    <section id="why" class="delf-section" aria-labelledby="delf-why-title">
        <div class="delf-container">
            <h2 id="delf-why-title">Why the DELF A2 for France's multi-year permit?</h2>
            <p>Since 1 January 2026, a first <a href="{{ $permitUrl }}">multi-year residence permit</a> requires A2. The <a href="{{ $tcfUrl }}">TCF IRN</a> and <a href="{{ $tefUrl }}">TEF IRN</a> prove it too, but only for 2 years. The DELF A2 counts forever.</p>
            <p>A2 is often just a step. If you're aiming for the <a href="{{ $residentUrl }}">10-year resident card</a> (B1) next, the <a href="{{ $delfB1Url }}">DELF B1</a> is the following one.</p>
        </div>
    </section>

    <section class="delf-section" aria-labelledby="delf-points-title">
        <div class="delf-container">
            <h2 id="delf-points-title">Where DELF A2 candidates lose points</h2>
            @foreach($traps as $trap)
                <h3>{{ $trap['title'] }}</h3>
                <p>{{ $trap['body'] }}</p>
                <p><strong>What we do:</strong> {{ lcfirst($trap['fix']) }}</p>
            @endforeach
        </div>
    </section>

    <section id="prepare" class="delf-section" aria-labelledby="delf-prepare-title">
        <div class="delf-container">
            <h2 id="delf-prepare-title">How we prepare you for the DELF A2</h2>
            <ol class="delf-steps">
                @foreach($plan as $step)
                    <li><strong>{{ $step[1] }}.</strong> {{ $step[2] }}</li>
                @endforeach
            </ol>
            <div class="delf-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="delf-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
        </div>
    </section>

    @include('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'DELF A2 FAQ',
        'eyebrow' => 'YOUR QUESTIONS, ANSWERED',
        'description' => 'Clear answers before you take your next step.',
        'contactText' => 'Have another question?',
        'contactUrl' => $contactUrl,
        'faqs' => $faqs,
        'questionHeading' => true,
    ])

    <section id="enroll" class="py-16 sm:py-20 bg-white">
        @include('partials.cta-banner', [
            'sectionClass' => '',
            'eyebrow' => "LET'S GET YOU THERE",
            'title' => "Your level. The required level.<br class='hidden sm:inline'> We close the gap.",
            'description' => 'Your first class measures your 4 sections against A2 and sets the plan up to your session. You choose the pace: 2 or 4 hours a week.',
            'primaryButtonText' => 'Enroll now',
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Talk to us',
            'secondaryButtonUrl' => $contactUrl,
            'helperText' => 'Live classes on Google Meet · 1:1 or small group · Student portal included',
            'referralNote' => null,
        ])
        <div class="delf-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Coming with a friend? €50 off per month, for you and for them. <a href="{{ $referralUrl }}" class="font-semibold text-[#0055A4]">Contact us</a></p>
            <p class="mt-3">All levels: <a href="{{ $delfLevelsUrl }}">the DELF, A1 to B2</a>.</p>
            <p class="mt-6">Sources: <a href="{{ $delfSource }}" target="_blank" rel="noopener">France Éducation international – DELF A2</a> · <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/N110" target="_blank" rel="noopener">Service-public.fr – residence cards</a></p>
        </div>
    </section>
</main>
