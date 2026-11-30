<style>
    .tef-irn-page {
        flex: 1;
        color: var(--ink);
    }

    .tef-irn-page .tef-section {
        padding-block: 4rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .tef-irn-page .tef-section:nth-of-type(even) {
        background: var(--mist);
    }

    .tef-irn-page .tef-hero {
        padding-top: 9rem;
    }

    .tef-irn-page .tef-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 2rem;
        font-size: .875rem;
        color: #475569;
    }

    .tef-irn-page .tef-section h1 {
        max-width: 52rem;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        color: var(--navy);
    }

    .tef-irn-page .tef-section h2 {
        margin-bottom: 1.25rem;
        font-size: clamp(1.5rem, 3vw, 2.5rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--navy);
    }

    .tef-irn-page .tef-section h3 {
        margin-top: 2rem;
        margin-bottom: .75rem;
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 1.4;
        color: var(--navy);
    }

    .tef-irn-page .tef-section p,
    .tef-irn-page .tef-section li {
        font-size: 1rem;
        line-height: 1.75;
    }

    .tef-irn-page .tef-section p+p {
        margin-top: 1rem;
    }

    .tef-irn-page .tef-section .tef-updated {
        margin-block: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .tef-irn-page .tef-subhead {
        max-width: 48rem;
    }

    .tef-irn-page .tef-section a:not(.btn) {
        color: var(--blue);
        text-decoration: underline;
        text-underline-offset: .2em;
    }

    .tef-irn-page a:focus-visible {
        outline: 3px solid var(--blue);
        outline-offset: 4px;
    }

    .tef-irn-page .tef-enrollment {
        margin-top: 2rem;
    }

    .tef-irn-page .tef-section .tef-helper {
        margin-top: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .tef-irn-page .tef-facts {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
        padding-block: 1.25rem;
        border-block: 1px solid #cbd5e1;
        list-style: none;
    }

    .tef-irn-page .tef-facts li {
        font-size: .875rem;
        font-weight: 600;
    }

    .tef-irn-page table {
        width: 100%;
        margin-top: 1.5rem;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 1rem;
        line-height: 1.6;
    }

    .tef-irn-page th,
    .tef-irn-page td {
        padding: 1rem;
        border: 1px solid #cbd5e1;
        text-align: left;
        vertical-align: top;
        overflow-wrap: break-word;
    }

    .tef-irn-page th {
        font-weight: 700;
        color: var(--navy);
    }

    .tef-irn-page thead {
        background: #eaf1f8;
    }

    .tef-irn-page tbody {
        background: #fff;
    }

    .tef-irn-page .tef-overview th,
    .tef-irn-page .tef-format col:first-child {
        width: 25%;
    }

    .tef-irn-page .tef-levels col:first-child {
        width: 34%;
    }

    .tef-irn-page .tef-levels col:nth-child(2) {
        width: 22%;
    }

    .tef-irn-page .tef-table-note {
        margin-top: 1.5rem;
    }

    .tef-irn-page .tef-steps {
        padding-left: 1.75rem;
        list-style: decimal;
    }

    .tef-irn-page .tef-steps li {
        padding-left: .5rem;
        margin-bottom: 1rem;
    }

    .tef-irn-page .tef-steps li::marker {
        color: var(--blue);
        font-weight: 700;
    }

    @media (max-width: 600px) {
        .tef-irn-page .tef-section {
            padding-block: 2.5rem;
        }

        .tef-irn-page .tef-hero {
            padding-top: 7rem;
        }

        .tef-irn-page .tef-facts {
            grid-template-columns: 1fr;
            gap: .75rem;
        }

        .tef-irn-page th,
        .tef-irn-page td {
            padding: .625rem .5rem;
        }

        .tef-irn-page .tef-overview th,
        .tef-irn-page .tef-format col:first-child {
            width: 32%;
        }

        .tef-irn-page .tef-levels col:first-child {
            width: 32%;
        }

        .tef-irn-page .tef-levels col:nth-child(2) {
            width: 30%;
        }
    }
</style><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/tef-irn-en-styles.blade.php ENDPATH**/ ?>