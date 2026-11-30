<style>
    .delf-b1-page {
        flex: 1;
        color: var(--ink);
    }

    .delf-b1-page .delf-container {
        width: min(100% - 3rem, 60rem);
        margin-inline: auto;
    }

    .delf-b1-page section[id] {
        scroll-margin-top: 7rem;
    }

    .delf-b1-page .delf-section {
        padding-block: 4rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .delf-b1-page .delf-section:nth-of-type(even) {
        background: var(--mist);
    }

    .delf-b1-page .delf-hero {
        padding-top: 9rem;
    }

    .delf-b1-page .delf-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 2rem;
        font-size: .875rem;
        color: #475569;
    }

    .delf-b1-page .delf-section h1 {
        max-width: 52rem;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        color: var(--navy);
    }

    .delf-b1-page .delf-section h2 {
        margin-bottom: 1.25rem;
        font-size: clamp(1.5rem, 3vw, 2.5rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--navy);
    }

    .delf-b1-page .delf-section h3 {
        margin-top: 2rem;
        margin-bottom: .75rem;
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 1.4;
        color: var(--navy);
    }

    .delf-b1-page .delf-section p,
    .delf-b1-page .delf-section li {
        font-size: 1rem;
        line-height: 1.75;
    }

    .delf-b1-page .delf-section p+p {
        margin-top: 1rem;
    }

    .delf-b1-page .delf-section .delf-updated {
        margin-block: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .delf-b1-page .delf-subhead {
        max-width: 48rem;
    }

    .delf-b1-page .delf-section a:not(.btn) {
        color: var(--blue);
        text-decoration: underline;
        text-underline-offset: .2em;
    }

    .delf-b1-page a:focus-visible {
        outline: 3px solid var(--blue);
        outline-offset: 4px;
    }

    .delf-b1-page .delf-enrollment {
        margin-top: 2rem;
    }

    .delf-b1-page .delf-section .delf-helper {
        margin-top: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .delf-b1-page .delf-facts {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
        padding-block: 1.25rem;
        border-block: 1px solid #cbd5e1;
        list-style: none;
    }

    .delf-b1-page .delf-facts li {
        font-size: .875rem;
        font-weight: 600;
    }

    .delf-b1-page table {
        width: 100%;
        margin-top: 1.5rem;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 1rem;
        line-height: 1.6;
    }

    .delf-b1-page th,
    .delf-b1-page td {
        padding: 1rem;
        border: 1px solid #cbd5e1;
        text-align: left;
        vertical-align: top;
        overflow-wrap: break-word;
    }

    .delf-b1-page th {
        font-weight: 700;
        color: var(--navy);
    }

    .delf-b1-page thead {
        background: #eaf1f8;
    }

    .delf-b1-page tbody {
        background: #fff;
    }

    .delf-b1-page .delf-overview th,
    .delf-b1-page .delf-format col:first-child {
        width: 22%;
    }

    .delf-b1-page .delf-format col:last-child {
        width: 24%;
    }

    .delf-b1-page .delf-applications col:first-child {
        width: 34%;
    }

    .delf-b1-page .delf-applications col:nth-child(2) {
        width: 34%;
    }

    .delf-b1-page .delf-table-note {
        margin-top: 1.5rem;
    }

    .delf-b1-page .delf-steps {
        padding-left: 1.75rem;
        list-style: decimal;
    }

    .delf-b1-page .delf-steps li {
        padding-left: .5rem;
        margin-bottom: 1rem;
    }

    .delf-b1-page .delf-steps li::marker {
        color: var(--blue);
        font-weight: 700;
    }

    @media (max-width: 600px) {
        .delf-b1-page .delf-container {
            width: calc(100% - 2rem);
        }

        .delf-b1-page .delf-section {
            padding-block: 2.5rem;
        }

        .delf-b1-page .delf-hero {
            padding-top: 7rem;
        }

        .delf-b1-page .delf-facts {
            grid-template-columns: 1fr;
            gap: .75rem;
        }

        .delf-b1-page th,
        .delf-b1-page td {
            padding: .625rem .5rem;
        }

        .delf-b1-page .delf-overview th {
            width: 32%;
        }

        .delf-b1-page .delf-format col:first-child {
            width: 26%;
        }

        .delf-b1-page .delf-format col:last-child {
            width: 28%;
        }
    }
</style>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/delf-b1-en-styles.blade.php ENDPATH**/ ?>