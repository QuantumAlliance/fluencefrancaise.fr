<style>
    .fide-exam-page {
        color: var(--ink);
    }

    .fide-exam-page .fide-section {
        padding-block: 4rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .fide-exam-page .fide-section:nth-of-type(even) {
        background: var(--mist);
    }

    .fide-exam-page .fide-hero {
        padding-top: 9rem;
    }

    .fide-exam-page .fide-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 2rem;
        font-size: .875rem;
        color: #475569;
    }

    .fide-exam-page .fide-section h1 {
        max-width: 52rem;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        color: var(--navy);
    }

    .fide-exam-page .fide-section h2 {
        margin-bottom: 1.25rem;
        font-size: clamp(1.5rem, 3vw, 2.5rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--navy);
    }

    .fide-exam-page .fide-section h3 {
        margin-top: 2rem;
        margin-bottom: .75rem;
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 1.4;
        color: var(--navy);
    }

    .fide-exam-page .fide-section p,
    .fide-exam-page .fide-section li {
        font-size: 1rem;
        line-height: 1.75;
    }

    .fide-exam-page .fide-section p+p {
        margin-top: 1rem;
    }

    .fide-exam-page .fide-section .fide-updated {
        margin-block: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .fide-exam-page .fide-subhead {
        max-width: 48rem;
    }

    .fide-exam-page .fide-section a:not(.btn) {
        color: var(--blue);
        text-decoration: underline;
        text-underline-offset: .2em;
    }

    .fide-exam-page :focus-visible {
        outline: 3px solid var(--blue);
        outline-offset: 4px;
    }

    .fide-exam-page .fide-enrollment {
        margin-top: 2rem;
    }

    .fide-exam-page .fide-section .fide-helper {
        margin-top: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .fide-exam-page .fide-facts {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
        padding-block: 1.25rem;
        border-block: 1px solid #cbd5e1;
        list-style: none;
    }

    .fide-exam-page .fide-facts li {
        font-size: .875rem;
        font-weight: 600;
    }

    .fide-exam-page .fide-table-scroll {
        max-width: 100%;
        overflow-x: auto;
        margin-top: 1.5rem;
    }

    .fide-exam-page table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 1rem;
        line-height: 1.6;
    }

    .fide-exam-page th,
    .fide-exam-page td {
        padding: 1rem;
        border: 1px solid #cbd5e1;
        text-align: left;
        vertical-align: top;
    }

    .fide-exam-page th {
        font-weight: 700;
        color: var(--navy);
    }

    .fide-exam-page thead {
        background: #eaf1f8;
    }

    .fide-exam-page tbody {
        background: #fff;
    }

    .fide-exam-page .fide-overview {
        margin-top: 1.5rem;
    }

    .fide-exam-page .fide-overview th {
        width: 25%;
    }

    .fide-exam-page .fide-levels {
        min-width: 22rem;
    }

    .fide-exam-page .fide-levels col:first-child {
        width: 42%;
    }

    .fide-exam-page .fide-levels col:nth-child(2) {
        width: 26%;
    }

    .fide-exam-page .fide-format {
        min-width: 24rem;
    }

    .fide-exam-page .fide-format col:first-child {
        width: 32%;
    }

    .fide-exam-page .fide-format col:last-child {
        width: 18%;
    }

    .fide-exam-page .fide-vocabulary {
        min-width: 30rem;
    }

    .fide-exam-page .fide-table-note {
        margin-top: 1.5rem;
    }

    .fide-exam-page .fide-steps {
        padding-left: 1.75rem;
        list-style: decimal;
    }

    .fide-exam-page .fide-steps li {
        padding-left: .5rem;
        margin-bottom: 1rem;
    }

    .fide-exam-page .fide-steps li::marker {
        color: var(--blue);
        font-weight: 700;
    }

    @media (max-width: 600px) {
        .fide-exam-page .fide-section {
            padding-block: 2.5rem;
        }

        .fide-exam-page .fide-hero {
            padding-top: 7rem;
        }

        .fide-exam-page .fide-facts {
            grid-template-columns: 1fr;
            gap: .75rem;
        }

        .fide-exam-page th,
        .fide-exam-page td {
            padding: .625rem .5rem;
        }

        .fide-exam-page .fide-overview th {
            width: 32%;
        }
    }
</style><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/fide-test-en-styles.blade.php ENDPATH**/ ?>