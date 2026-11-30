<style>
    .civic-exam-page {
        flex: 1;
        color: var(--ink);
    }

    .civic-exam-page .civic-section {
        padding-block: 4rem;
        border-bottom: 1px solid #e2e8f0;
        scroll-margin-top: 7rem;
    }

    .civic-exam-page .civic-section:nth-of-type(even) {
        background: var(--mist);
    }

    .civic-exam-page .civic-hero {
        padding-top: 9rem;
    }

    .civic-exam-page .civic-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 2rem;
        font-size: .875rem;
        color: #475569;
    }

    .civic-exam-page .civic-section h1 {
        max-width: 52rem;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        color: var(--navy);
    }

    .civic-exam-page .civic-section h2 {
        margin-bottom: 1.25rem;
        font-size: clamp(1.5rem, 3vw, 2.5rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--navy);
    }

    .civic-exam-page .civic-section p,
    .civic-exam-page .civic-section li {
        font-size: 1rem;
        line-height: 1.75;
    }

    .civic-exam-page .civic-section p+p {
        margin-top: 1rem;
    }

    .civic-exam-page .civic-updated {
        margin-block: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .civic-exam-page .civic-subhead {
        max-width: 48rem;
    }

    .civic-exam-page .civic-section a:not(.btn) {
        color: var(--blue);
        text-decoration: underline;
        text-underline-offset: .2em;
    }

    .civic-exam-page a:focus-visible {
        outline: 3px solid var(--blue);
        outline-offset: 4px;
    }

    .civic-exam-page .civic-enrollment {
        margin-top: 2rem;
    }

    .civic-exam-page .civic-helper {
        margin-top: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .civic-exam-page .civic-facts {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
        padding-block: 1.25rem;
        border-block: 1px solid #cbd5e1;
        list-style: none;
    }

    .civic-exam-page .civic-facts li {
        font-size: .875rem;
        font-weight: 600;
    }

    .civic-exam-page .civic-overview {
        width: 100%;
        margin-top: 1.5rem;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 1rem;
        line-height: 1.6;
        background: #fff;
    }

    .civic-exam-page .civic-overview th,
    .civic-exam-page .civic-overview td {
        padding: 1rem;
        border: 1px solid #cbd5e1;
        text-align: left;
        vertical-align: top;
    }

    .civic-exam-page .civic-overview th {
        width: 25%;
        font-weight: 700;
        color: var(--navy);
    }

    .civic-exam-page .civic-list {
        padding-left: 1.75rem;
        margin-block: 1.5rem;
    }

    .civic-exam-page ul.civic-list {
        list-style: disc;
    }

    .civic-exam-page ol.civic-list {
        list-style: decimal;
    }

    .civic-exam-page .civic-list li {
        padding-left: .5rem;
        margin-bottom: 1rem;
    }

    .civic-exam-page .civic-list li::marker {
        color: var(--blue);
        font-weight: 700;
    }

    .civic-exam-page .civic-list strong {
        color: var(--navy);
    }

    @media (max-width: 600px) {
        .civic-exam-page .civic-section {
            padding-block: 2.5rem;
        }

        .civic-exam-page .civic-hero {
            padding-top: 7rem;
        }

        .civic-exam-page .civic-facts {
            grid-template-columns: 1fr;
            gap: .75rem;
        }

        .civic-exam-page .civic-overview th,
        .civic-exam-page .civic-overview td {
            padding: .625rem .5rem;
        }

        .civic-exam-page .civic-overview th {
            width: 32%;
        }
    }
</style><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/french-civic-exam-en-styles.blade.php ENDPATH**/ ?>