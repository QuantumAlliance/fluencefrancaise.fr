{{-- Page 08: French PDF copy and structure, matching the English UI design. --}}
<main class="delf-b1-page">
    <section class="delf-section delf-hero" aria-labelledby="delf-title">
        <div class="delf-container">
            <nav class="delf-breadcrumb" aria-label="Fil d'Ariane">
                <a href="/fr/">Accueil</a>
                <span aria-hidden="true">›</span>
                <span>Examens</span>
                <span aria-hidden="true">›</span>
                <span aria-current="page">DELF B1</span>
            </nav>
            <h1 id="delf-title">DELF B1 : validez le B1 une fois pour toutes</h1>
            <p class="delf-updated"><time datetime="{{ $updatedIso }}">{{ $updatedLabel }}</time></p>
            <p class="delf-subhead">Le DELF B1 prouve le niveau de la carte de résident pour toujours : nous vous préparons aux 4 épreuves, en direct avec un tuteur.</p>
            <div class="delf-enrollment">
                <a href="/register" class="btn btn-primary btn-lg">S'inscrire</a>
                <p class="delf-helper">Cours en direct sur Google Meet · Particulier ou mini-groupe · Espace élève inclus</p>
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
            <h2 id="delf-overview-title">Le DELF B1 en bref</h2>
            <p>Le DELF B1 est un diplôme du ministère de l'Éducation nationale, délivré via France Éducation international. Il valide le niveau B1 sur 4 épreuves de 25 points chacune. Il s'obtient avec 50 sur 100, sans aucune épreuve sous 5 sur 25. Il est valable à vie.</p>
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
            <h2 id="delf-citizenship-title">Le DELF B1 suffit-il pour la nationalité française ?</h2>
            <p>Plus pour les nouvelles demandes. Depuis le 1er janvier 2026, la naturalisation exige le B2. Le DELF B1 reste valable pour les dossiers déposés avant cette date, et pour la carte de résident, qui demande le B1.</p>
            <p>Si vous lisez encore « diplôme B1 pour la nationalité », l'information est ancienne. Préparer le B1 pour une naturalisation aujourd'hui, c'est viser un niveau en dessous de celui exigé.</p>
            <p>Vous visez la nationalité ? Passez directement au <a href="{{ $delfB2Url }}">DELF B2</a> ou lisez le <a href="{{ $citizenshipUrl }}">test de français pour la naturalisation</a>.</p>
        </div>
    </section>

    <section id="sections" class="delf-section" aria-labelledby="delf-format-title">
        <div class="delf-container">
            <h2 id="delf-format-title">Les 4 épreuves du DELF B1</h2>
            <table class="delf-format" aria-labelledby="delf-format-title">
                <colgroup><col><col><col></colgroup>
                <thead><tr><th scope="col">Épreuve</th><th scope="col">Ce que vous faites</th><th scope="col">Durée</th></tr></thead>
                <tbody>
                    @foreach($sections as $section)
                        <tr><th scope="row">{{ $section[1] }}</th><td>{{ $section[2] }}</td><td>{{ $section[3] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
            <p class="delf-table-note">Chaque épreuve est notée sur 25. Les 3 premières se passent ensemble, l'oral se passe à part.</p>
        </div>
    </section>

    <section class="delf-section" aria-labelledby="delf-points-title">
        <div class="delf-container">
            <h2 id="delf-points-title">Où les candidats perdent des points au DELF B1</h2>
            <h3>L'entretien qui semble facile</h3>
            <p>L'oral commence par des questions sur vous : votre vie, votre travail, vos projets. Beaucoup répondent en 1 phrase. L'examinateur n'a alors rien à évaluer.</p>
            <p><strong>Ce que nous faisons :</strong> des réponses développées sur 10 sujets personnels, avec des détails et des exemples.</p>
            <h3>Le jeu de rôle subi</h3>
            <p>Dans l'exercice d'interaction, vous devez obtenir quelque chose : convaincre, négocier, régler un problème. Se contenter de répondre à l'examinateur ne suffit pas.</p>
            <p><strong>Ce que nous faisons :</strong> des jeux de rôle où votre tuteur résiste, pour que vous appreniez à mener l'échange.</p>
            <h3>Un texte trop court ou au présent</h3>
            <p>La production écrite demande 160 mots minimum. Le correcteur évalue votre respect de la consigne, votre capacité à décrire des faits ou des expériences et à exprimer vos idées. Utilisez les temps du passé quand la consigne les demande.</p>
            <p><strong>Ce que nous faisons :</strong> un modèle en 3 temps — raconter, réagir, conclure — et un travail ciblé sur le passé composé et l'imparfait.</p>
            <h3>La compréhension écrite au chrono</h3>
            <p>La compréhension écrite dure 45 minutes, et il y a beaucoup à lire. Le temps reste serré pour qui lit mot à mot.</p>
            <p><strong>Ce que nous faisons :</strong> des stratégies de lecture rapide : repérer la question, chercher l'information, avancer.</p>
        </div>
    </section>

    <section id="prepare" class="delf-section" aria-labelledby="delf-prepare-title">
        <div class="delf-container">
            <h2 id="delf-prepare-title">Notre préparation au DELF B1</h2>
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

    <section id="applications" class="delf-section" aria-labelledby="delf-applications-title">
        <div class="delf-container">
            <h2 id="delf-applications-title">Le DELF B1 pour quelle démarche ?</h2>
            <table class="delf-applications" aria-labelledby="delf-applications-title">
                <colgroup><col><col><col></colgroup>
                <thead><tr><th scope="col">Démarche</th><th scope="col">Niveau exigé</th><th scope="col">Le DELF B1 suffit ?</th></tr></thead>
                <tbody>
                    <tr><th scope="row"><a href="{{ $residentUrl }}">Carte de résident</a> (France)</th><td>B1</td><td>Oui</td></tr>
                    <tr><th scope="row"><a href="{{ $citizenshipUrl }}">Naturalisation française</a></th><td>B2 depuis 2026</td><td>Non, sauf dossier déposé avant 2026</td></tr>
                    <tr><th scope="row"><a href="{{ $cPermitUrl }}">Permis C anticipé</a> (Suisse)</th><td>B1 oral, A1 écrit</td><td>Oui</td></tr>
                    <tr><th scope="row"><a href="{{ $swissUrl }}">Naturalisation suisse</a></th><td>B1 oral, A2 écrit (minimum fédéral)</td><td>Oui, selon votre canton</td></tr>
                </tbody>
            </table>
            <p class="delf-table-note">En France, la plupart des premières cartes de résident demandent aussi l'<a href="{{ $civicUrl }}">examen civique</a> depuis 2026. Vous hésitez avec un test ? <a href="{{ $compareUrl }}">Comparez le TCF, le TEF et le DELF</a>.</p>
        </div>
    </section>

    @include('partials.faq-section', [
        'sectionId' => 'faq',
        'title' => 'Questions fréquentes sur le DELF B1',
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
            'description' => "Votre premier cours mesure vos 4 épreuves face au B1 et fixe le plan jusqu'à la session. Vous choisissez le rythme : 2 ou 4 heures par semaine.",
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
            <p class="mt-3">Vous partez de plus bas ? <a href="{{ $delfA2Url }}">Voir le DELF A2</a>.</p>
            <p class="mt-6">Sources : <a href="{{ $delfSource }}" target="_blank" rel="noopener">France Éducation international – DELF B1</a> · <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/N110" target="_blank" rel="noopener">Service-public.fr – cartes de séjour</a> · <a href="https://www.service-public.gouv.fr/particuliers/vosdroits/F2213" target="_blank" rel="noopener">Service-public.fr – naturalisation</a></p>
        </div>
    </section>
</main>
