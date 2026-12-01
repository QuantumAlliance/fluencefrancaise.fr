{{-- Page 14: French PDF copy and structure, matching the English UI design. --}}
<main class="delf-a2-page">
    <section class="delf-section delf-hero" aria-labelledby="delf-title">
        <div class="delf-container">
            <nav class="delf-breadcrumb" aria-label="Fil d'Ariane">
                <a href="/fr/">Accueil</a>
                <span aria-hidden="true">›</span>
                <span>Examens</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">DELF A2</span>
            </nav>
            <h1 id="delf-title">DELF A2 : validez l'A2 pour votre carte de séjour</h1>
            <p class="delf-updated"><time datetime="{{ $updatedIso }}">{{ $updatedLabel }}</time></p>
            <p class="delf-subhead">Depuis 2026, la carte pluriannuelle exige l'A2 : le DELF A2 le prouve à vie, et nous vous y préparons en direct.</p>
            <div class="delf-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="delf-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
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
            <h2 id="delf-overview-title">Le DELF A2 en bref</h2>
            <p>Le DELF A2 est un diplôme officiel du ministère de l'Éducation nationale. Il certifie un français élémentaire solide : vous vous débrouillez dans les situations simples du quotidien. Il compte 4 épreuves notées sur 25. Il s'obtient avec 50 sur 100, sans épreuve sous 5 sur 25, et il est valable à vie.</p>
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
            <h2 id="delf-format-title">Les 4 épreuves du DELF A2</h2>
            <table class="delf-format" aria-labelledby="delf-format-title">
                <colgroup><col><col><col></colgroup>
                <thead><tr><th scope="col">Épreuve</th><th scope="col">Ce que vous faites</th><th scope="col">Note</th></tr></thead>
                <tbody>
                    @foreach($sections as $section)
                        <tr><th scope="row">{{ $section[0] }}</th><td>{{ $section[1] }}</td><td>{{ $section[2] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
            <p class="delf-table-note">Les 3 premières épreuves se passent ensemble, en 1 h 40 environ. L'oral dure 6 à 8 minutes, après 10 minutes de préparation.</p>
        </div>
    </section>

    <section id="why" class="delf-section" aria-labelledby="delf-why-title">
        <div class="delf-container">
            <h2 id="delf-why-title">Pourquoi le DELF A2 pour votre carte pluriannuelle ?</h2>
            <p>Depuis le 1er janvier 2026, une première <a href="{{ $permitUrl }}">carte de séjour pluriannuelle</a> exige l'A2. Le <a href="{{ $tcfUrl }}">TCF IRN</a> et le <a href="{{ $tefUrl }}">TEF IRN</a> le prouvent aussi, mais pour 2 ans seulement. Le DELF A2, lui, ne s'arrête jamais de compter.</p>
            <p>Et l'A2 n'est souvent qu'une étape. Si vous visez ensuite la <a href="{{ $residentUrl }}">carte de résident</a> (B1), le <a href="{{ $delfB1Url }}">DELF B1</a> sera la marche suivante.</p>
        </div>
    </section>

    <section class="delf-section" aria-labelledby="delf-points-title">
        <div class="delf-container">
            <h2 id="delf-points-title">Où les candidats perdent des points au DELF A2</h2>
            @foreach($traps as $trap)
                <h3>{{ $trap['title'] }}</h3>
                <p>{{ $trap['body'] }}</p>
                <p><strong>Ce que nous faisons :</strong> {{ lcfirst($trap['fix']) }}</p>
            @endforeach
        </div>
    </section>

    <section id="prepare" class="delf-section" aria-labelledby="delf-prepare-title">
        <div class="delf-container">
            <h2 id="delf-prepare-title">Notre préparation au DELF A2</h2>
            <ol class="delf-steps">
                @foreach($plan as $step)
                    <li><strong>{{ $step[1] }}.</strong> {{ $step[2] }}</li>
                @endforeach
            </ol>
            <div class="delf-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="delf-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
            </div>
        </div>
    </section>

    @include('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'Questions fréquentes sur le DELF A2',
        'eyebrow' => 'VOS QUESTIONS, NOS RÉPONSES',
        'description' => "Des réponses claires avant de passer à l'étape suivante.",
        'contactText' => 'Une autre question ?',
        'contactUrl' => $contactUrl,
        'faqs' => $faqs,
        'questionHeading' => true,
    ])

    <section id="enroll" class="py-16 sm:py-20 bg-white">
        @include('partials.cta-banner', [
            'sectionClass' => '',
            'eyebrow' => 'NOUS VOUS ACCOMPAGNONS',
            'title' => "Votre niveau. Le niveau exigé.<br class='hidden sm:inline'> Nous comblons l'écart.",
            'description' => "Votre premier cours mesure vos 4 épreuves face à l'A2 et fixe le plan jusqu'à la session. Vous choisissez le rythme : 2 ou 4 heures par semaine.",
            'primaryButtonText' => "S'inscrire",
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Contactez-nous',
            'secondaryButtonUrl' => $contactUrl,
            'helperText' => 'Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus',
            'referralNote' => null,
        ])
        <div class="delf-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Vous venez à deux ? 50 € de remise par mois, pour vous et pour votre ami. <a href="{{ $referralUrl }}" class="font-semibold text-[#0055A4]">Contactez-nous</a></p>
            <p class="mt-3">Tous les niveaux : <a href="{{ $delfLevelsUrl }}">le DELF, de A1 à B2</a>.</p>
            <p class="mt-6">Sources : <a href="{{ $delfSource }}" target="_blank" rel="noopener">France Éducation international – DELF A2</a> · <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/N110" target="_blank" rel="noopener">Service-public.fr – cartes de séjour</a></p>
        </div>
    </section>
</main>
