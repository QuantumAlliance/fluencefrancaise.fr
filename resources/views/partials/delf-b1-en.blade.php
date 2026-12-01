{{-- Page 08: PDF copy and structure, with the approved shared FAQ and CTA designs. --}}
<main class="delf-b1-page">
    <section class="delf-section delf-hero" aria-labelledby="delf-title">
        <div class="delf-container">
            <nav class="delf-breadcrumb" aria-label="Breadcrumb">
                <a href="/en/">Home</a>
                <span aria-hidden="true">›</span>
                <span>Exams</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">DELF B1</span>
            </nav>
            <h1 id="delf-title">DELF B1: Prove B1 Once and for All</h1>
            <p class="delf-updated"><time datetime="{{ $updatedIso }}">{{ $updatedLabel }}</time></p>
            <p class="delf-subhead">The DELF B1 proves the level for France's 10-year resident card for good, and we prepare you for all 4 sections, live with a tutor.</p>
            <div class="delf-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="delf-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
            <ul class="delf-facts" role="list">
                @foreach($facts as $fact)
                    <li>{{ $fact }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <section id="at-a-glance" class="delf-section" aria-labelledby="delf-overview-title">
        <div class="delf-container">
            <h2 id="delf-overview-title">The DELF B1 at a glance</h2>
            <p>The DELF B1 is a French Ministry of Education diploma, awarded through France Éducation international. It certifies B1 across 4 sections worth 25 points each. You pass with 50 out of 100 and no section below 5 out of 25. It's valid for life.</p>
            <table class="delf-overview" aria-labelledby="delf-overview-title">
                <tbody>
                    @foreach($glanceRows as $row)
                        <tr><th scope="row">{{ $row[0] }}</th><td>{{ $row[1] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section id="citizenship" class="delf-section" aria-labelledby="delf-citizenship-title">
        <div class="delf-container">
            <h2 id="delf-citizenship-title">Is the DELF B1 enough for French citizenship?</h2>
            <p>Not for new applications. Since 1 January 2026, citizenship requires B2. The DELF B1 still counts for applications filed before that date, and for the 10-year resident card, which requires B1.</p>
            <p>If you still see “B1 diploma for French nationality” online, that information is out of date. Preparing B1 for a citizenship application today means aiming below the required level.</p>
            <p>Going for citizenship? Go straight to the <a href="{{ $delfB2Url }}">DELF B2</a> or read about the <a href="{{ $citizenshipUrl }}">French citizenship language test</a>.</p>
        </div>
    </section>

    <section id="sections" class="delf-section" aria-labelledby="delf-format-title">
        <div class="delf-container">
            <h2 id="delf-format-title">The 4 sections of the DELF B1</h2>
            <table class="delf-format" aria-labelledby="delf-format-title">
                <colgroup><col><col><col></colgroup>
                <thead><tr><th scope="col">Section</th><th scope="col">What you do</th><th scope="col">Time</th></tr></thead>
                <tbody>
                    @foreach($sections as $section)
                        <tr><th scope="row">{{ $section[1] }}</th><td>{{ $section[2] }}</td><td>{{ $section[3] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
            <p class="delf-table-note">Each section is marked out of 25. The first 3 are taken together; the oral is separate.</p>
        </div>
    </section>

    <section class="delf-section" aria-labelledby="delf-points-title">
        <div class="delf-container">
            <h2 id="delf-points-title">Where DELF B1 candidates lose points</h2>
            @foreach($traps as $trap)
                <h3>{{ $trap['title'] }}</h3>
                <p>{{ $trap['body'] }}</p>
                <p><strong>What we do:</strong> {{ $trap['fix'] }}</p>
            @endforeach
        </div>
    </section>

    <section id="prepare" class="delf-section" aria-labelledby="delf-prepare-title">
        <div class="delf-container">
            <h2 id="delf-prepare-title">How we prepare you for the DELF B1</h2>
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

    <section id="applications" class="delf-section" aria-labelledby="delf-applications-title">
        <div class="delf-container">
            <h2 id="delf-applications-title">Which applications does the DELF B1 cover?</h2>
            <table class="delf-applications" aria-labelledby="delf-applications-title">
                <colgroup><col><col><col></colgroup>
                <thead><tr><th scope="col">Application</th><th scope="col">Level required</th><th scope="col">Is DELF B1 enough?</th></tr></thead>
                <tbody>
                    @foreach($applicationsEn as $application)
                        <tr><th scope="row"><a href="{{ $application[1] }}">{{ $application[0] }}</a>@if(!empty($application[4])) {{ $application[4] }}@endif</th><td>{{ $application[2] }}</td><td>{{ $application[3] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
            <p class="delf-table-note">In France, most first resident card applications now also need the <a href="{{ $civicUrl }}">civic exam</a>. Weighing it against a test? <a href="{{ $compareUrl }}">Compare the TCF, TEF and DELF</a>.</p>
        </div>
    </section>

    @include('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'DELF B1 FAQ',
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
            'description' => 'Your first class measures your 4 sections against B1 and sets the plan up to your session. You choose the pace: 2 or 4 hours a week.',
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
            <p class="mt-3">Starting from further back? See the <a href="{{ $delfA2Url }}">DELF A2</a>.</p>
            <p class="mt-6">Sources: <a href="{{ $delfSource }}" target="_blank" rel="noopener">France Éducation international – DELF B1</a> · <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/N110" target="_blank" rel="noopener">Service-public.fr – residence cards</a> · <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/F2213" target="_blank" rel="noopener">Service-public.fr – citizenship</a></p>
        </div>
    </section>
</main>
