{{-- Page 04: PDF copy and structure, with the approved shared FAQ and CTA designs. --}}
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
            <p class="civic-updated"><time datetime="{{ $updatedIso }}">{{ $updatedLabel }}</time></p>
            <p class="civic-subhead">40 questions in French, 45 minutes, 80% to pass: the civic exam tests what you know about France, and how fast you read French.</p>
            <div class="civic-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="civic-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
            <ul class="civic-facts" role="list">
                @foreach($facts as $fact)
                    <li>{{ $fact }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="civic-section" id="at-a-glance" aria-labelledby="civic-overview-title">
        <div class="civic-container">
            <h2 id="civic-overview-title">The French civic exam at a glance</h2>
            <p>Since 1 January 2026, the examen civique is compulsory for citizenship by decree and for most first multi-year residence permits and first 10-year resident cards. It's 40 multiple-choice questions in French, in 45 minutes. You need 32 correct answers, or 80%.</p>
            <table class="civic-overview" aria-labelledby="civic-overview-title">
                <tbody>
                    @foreach($glance as [$label, $value])
                        <tr><th scope="row">{{ $label }}</th><td>{{ $value }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="civic-section" id="who" aria-labelledby="civic-who-title">
        <div class="civic-container">
            <h2 id="civic-who-title">Who has to take the civic exam?</h2>
            <p>You need it if you're applying for:</p>
            <ul class="civic-list">
                @foreach($who as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
            <p>Exemptions: people over 65 don't take it. For a first multi-year permit, excluded categories include permits outside the republican integration contract, subsidiary protection and stateless status. For resident cards, exemptions depend on the card category. A health condition or disability can lead to adapted conditions or an exemption, with a medical certificate.</p>
            <p>It comes on top of the language test, not instead of it. Depending on your application, you also need <a href="{{ $permitUrl }}">A2 or B1 for a residence card</a> or <a href="{{ $langUrl }}">B2 for citizenship</a>. Citizenship by declaration, after marriage for example, follows different rules.</p>
        </div>
    </section>

    <section class="civic-section" id="themes" aria-labelledby="civic-themes-title">
        <div class="civic-container">
            <h2 id="civic-themes-title">The 5 themes of the civic exam</h2>
            <p>The questions cover 5 themes. 28 test what you know. The other 12 describe an everyday situation and ask for the right response. The ministry has published the knowledge questions; the situation questions aren't public.</p>
            <ol class="civic-list">
                @foreach($themes as $theme)
                    <li><strong>{{ $theme[1] }}:</strong> {{ $theme[2] }}</li>
                @endforeach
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
                @foreach($plan as $step)
                    <li>
                        <strong>{{ $step[1] }}.</strong>
                        @if($loop->last)
                            The civic exam is part of your classes at no extra cost, alongside your <a href="{{ $tcfUrl }}">TCF IRN</a>, <a href="{{ $tefUrl }}">TEF IRN</a> or <a href="{{ $delfUrl }}">DELF</a> prep.
                        @else
                            {{ $step[2] }}
                        @endif
                    </li>
                @endforeach
            </ol>
            <div class="civic-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">Enroll now</a>
                <p class="civic-helper">Live classes on Google Meet · 1:1 or small group · Student portal included</p>
            </div>
        </div>
    </section>

    @include('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'French civic exam FAQ',
        'eyebrow' => 'YOUR QUESTIONS, ANSWERED',
        'description' => 'Clear answers before you take your next step.',
        'contactText' => 'Have another question?',
        'contactUrl' => $contactUrl,
        'faqs' => $faqs,
        'questionHeading' => true,
    ])

    <section class="py-16 sm:py-20 bg-white" id="civic-enroll">
        @include('partials.cta-banner', [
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
        ])
        <div class="civic-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Coming with a friend? €50 off per month, for you and for them. <a href="{{ $referralUrl }}" class="font-semibold text-[#0055A4]">Contact us</a></p>
            <p class="mt-3">Applying for citizenship? <a href="{{ $guideUrl }}">Read our French citizenship guide</a>.</p>
            <p class="mt-6">Sources: <a href="{{ $spCards }}" target="_blank" rel="noopener">Service-public.fr – residence cards</a> · <a href="{{ $spCitizenship }}" target="_blank" rel="noopener">Service-public.fr – citizenship</a></p>
        </div>
    </section>
</main>
