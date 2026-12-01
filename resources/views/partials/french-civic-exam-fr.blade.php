{{-- Page 04: French PDF copy and structure, matching the English UI design. --}}
<main class="civic-exam-page">
    <section class="civic-section civic-hero" aria-labelledby="civic-title">
        <div class="civic-container">
            <nav class="civic-breadcrumb" aria-label="Fil d'Ariane">
                <a href="/fr/">Accueil</a>
                <span aria-hidden="true">›</span>
                <span>France</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">Examen civique</span>
            </nav>
            <h1 id="civic-title">Examen civique : <span class="text-[#0055A4]">obtenez vos 32 bonnes réponses sur 40</span></h1>
            <p class="civic-updated"><time datetime="{{ $updatedIso }}">{{ $updatedLabel }}</time></p>
            <p class="civic-subhead">40 questions en français, 45 minutes, 80 % de bonnes réponses : l'examen civique teste vos connaissances, et aussi votre lecture.</p>
            <div class="civic-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="civic-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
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
            <h2 id="civic-overview-title">L'examen civique en bref</h2>
            <p>Depuis le 1er janvier 2026, l'examen civique est obligatoire pour la naturalisation par décret et pour la plupart des premières cartes de séjour pluriannuelles et premières cartes de résident. C'est un QCM de 40 questions en français, à faire en 45 minutes. Il faut 32 bonnes réponses, soit 80 %.</p>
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
            <h2 id="civic-who-title">Qui doit passer l'examen civique ?</h2>
            <p>Vous êtes concerné si vous déposez :</p>
            <ul class="civic-list">
                @foreach($who as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
            <p>Dispenses : les personnes de plus de 65 ans ne le passent pas. Pour une première carte pluriannuelle, les catégories exclues comprennent les titres hors contrat d'intégration républicaine, la protection subsidiaire et le statut d'apatride. Pour une carte de résident, les dispenses dépendent de la catégorie de carte. Un problème de santé ou un handicap peut ouvrir droit à des aménagements ou à une dispense, sur certificat médical.</p>
            <p>L'examen ne remplace pas le test de langue : il s'y ajoute. Selon votre démarche, il vous faut aussi le niveau <a href="{{ $permitUrl }}">A2 ou B1 pour un titre de séjour</a>, ou le <a href="{{ $langUrl }}">B2 pour la naturalisation</a>. La nationalité par déclaration, après un mariage par exemple, suit d'autres règles.</p>
        </div>
    </section>

    <section class="civic-section" id="themes" aria-labelledby="civic-themes-title">
        <div class="civic-container">
            <h2 id="civic-themes-title">Les 5 thèmes de l'examen civique</h2>
            <p>Les questions couvrent 5 thèmes. 28 questions testent vos connaissances. Les 12 autres décrivent une situation de la vie courante et vous demandent la bonne réaction. Le ministère a publié les questions de connaissances ; les mises en situation, elles, ne sont pas publiques.</p>
            <ol class="civic-list">
                <li><strong>Principes et valeurs de la République :</strong> devise, symboles, laïcité.</li>
                <li><strong>Droits et devoirs :</strong> égalité femmes-hommes, non-discrimination, impôts, école.</li>
                <li><strong>Histoire, géographie et culture :</strong> grandes dates, territoires, patrimoine.</li>
                <li><strong>Système institutionnel et politique :</strong> président, Parlement, élections, collectivités.</li>
                <li><strong>Vivre dans la société française :</strong> santé, emploi, logement, numéros d'urgence.</li>
            </ol>
            <p>Apprendre une liste par cœur ne suffit pas pour les 12 mises en situation. Il faut comprendre les principes pour reconnaître la bonne réponse dans un cas que vous n'avez jamais vu.</p>
        </div>
    </section>

    <section class="civic-section" aria-labelledby="civic-reading-title">
        <div class="civic-container">
            <h2 id="civic-reading-title">Pourquoi l'examen civique est aussi un test de français</h2>
            <p>45 minutes pour 40 questions, cela fait 67,5 secondes par question. Chaque question est rédigée en français, sans traduction possible. Les mises en situation, surtout, sont de courts textes à lire et à comprendre vite.</p>
            <p>Connaître la réponse ne sert à rien si la question vous échappe. Un mot comme <em>suffrage</em>, <em>collectivité</em> ou <em>laïcité</em> mal compris, et le point est perdu.</p>
            <p>Vous avez droit à 8 erreurs. Pas une de plus. C'est pourquoi nous préparons les connaissances et la lecture ensemble.</p>
        </div>
    </section>

    <section class="civic-section" id="prepare" aria-labelledby="civic-prepare-title">
        <div class="civic-container">
            <h2 id="civic-prepare-title">Notre préparation à l'examen civique</h2>
            <ol class="civic-list">
                @foreach($plan as $step)
                    <li>
                        <strong>{{ $step[1] }}.</strong>
                        @if($loop->last)
                            L'examen civique fait partie de vos cours, sans supplément, en même temps que votre préparation au <a href="{{ $tcfUrl }}">TCF IRN</a>, au <a href="{{ $tefUrl }}">TEF IRN</a> ou au <a href="{{ $delfUrl }}">DELF</a>.
                        @else
                            {{ $step[2] }}
                        @endif
                    </li>
                @endforeach
            </ol>
            <div class="civic-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="civic-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
            </div>
        </div>
    </section>

    @include('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => "Questions fréquentes sur l'examen civique",
        'eyebrow' => 'VOS QUESTIONS, NOS RÉPONSES',
        'description' => 'Des réponses claires avant de passer à l’étape suivante.',
        'contactText' => 'Une autre question ?',
        'contactUrl' => $contactUrl,
        'faqs' => $faqs,
        'questionHeading' => true,
    ])

    <section class="py-16 sm:py-20 bg-white" id="civic-enroll">
        @include('partials.cta-banner', [
            'sectionClass' => '',
            'eyebrow' => 'NOUS VOUS ACCOMPAGNONS',
            'title' => "Votre niveau. Le niveau exigé.<br class='hidden sm:inline'> Nous comblons l'écart.",
            'description' => "L'examen civique et le test de langue se préparent mieux ensemble. Même tuteur, mêmes cours, 2 ou 4 heures par semaine, et l'examen civique est inclus sans supplément.",
            'primaryButtonText' => "S'inscrire",
            'primaryButtonUrl' => '/register',
            'showSecondaryButton' => true,
            'secondaryButtonText' => 'Contactez-nous',
            'secondaryButtonUrl' => $contactUrl,
            'helperText' => 'Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus',
            'referralNote' => null,
        ])
        <div class="civic-container mt-8 text-center text-sm text-slate-500 leading-relaxed [&_a]:underline [&_a]:underline-offset-4">
            <p>Vous venez à deux ? 50 € de remise par mois, pour vous et pour votre ami. <a href="{{ $referralUrl }}" class="font-semibold text-[#0055A4]">Contactez-nous</a></p>
            <p class="mt-3">Vous préparez la nationalité ? Lisez notre <a href="{{ $guideUrl }}">guide de la naturalisation française</a>.</p>
            <p class="mt-6">Sources : <a href="{{ $spCards }}" target="_blank" rel="noopener">Service-public.fr – cartes de séjour</a> · <a href="{{ $spCitizenship }}" target="_blank" rel="noopener">Service-public.fr – naturalisation</a></p>
        </div>
    </section>
</main>
