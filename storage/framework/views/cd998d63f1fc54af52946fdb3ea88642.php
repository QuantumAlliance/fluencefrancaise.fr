<style>
    .service-page-spec {
        flex: 1;
        color: var(--ink);
    }

    .service-page-spec .service-container {
        width: min(100% - 3rem, 60rem);
        margin-inline: auto;
    }

    .service-page-spec section[id] {
        scroll-margin-top: 7rem;
    }

    .service-page-spec .service-section {
        padding-block: 4rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .service-page-spec .service-section:nth-of-type(even) {
        background: var(--mist);
    }

    .service-page-spec .service-hero {
        padding-top: 9rem;
    }

    .service-page-spec .service-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 2rem;
        font-size: .875rem;
        color: #475569;
    }

    .service-page-spec .service-section h1 {
        max-width: 52rem;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        color: var(--navy);
    }

    .service-page-spec .service-section h2 {
        margin-bottom: 1.25rem;
        font-size: clamp(1.5rem, 3vw, 2.5rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--navy);
    }

    .service-page-spec .service-section p,
    .service-page-spec .service-section li {
        font-size: 1rem;
        line-height: 1.75;
    }

    .service-page-spec .service-section p + p {
        margin-top: 1rem;
    }

    .service-page-spec .service-updated {
        margin-block: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .service-page-spec .service-subhead {
        max-width: 48rem;
    }

    .service-page-spec .service-section a:not(.btn) {
        color: var(--blue);
        text-decoration: underline;
        text-underline-offset: .2em;
    }

    .service-page-spec a:focus-visible,
    .service-page-spec .service-table-scroll:focus-visible {
        outline: 3px solid var(--blue);
        outline-offset: 4px;
    }

    .service-page-spec .service-enrollment {
        margin-top: 2rem;
    }

    .service-page-spec .service-helper {
        margin-top: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .service-page-spec .service-facts {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.25rem;
        margin-top: 2rem;
        padding-block: 1.25rem;
        border-block: 1px solid #cbd5e1;
        list-style: none;
    }

    .service-page-spec .service-facts li {
        font-size: .875rem;
        font-weight: 600;
    }

    .service-page-spec .service-table-scroll {
        max-width: 100%;
        overflow-x: auto;
        margin-top: 1.5rem;
    }

    .service-page-spec table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 1rem;
        line-height: 1.6;
    }

    .service-page-spec th,
    .service-page-spec td {
        padding: 1rem;
        border: 1px solid #cbd5e1;
        text-align: left;
        vertical-align: top;
        overflow-wrap: break-word;
    }

    .service-page-spec th {
        font-weight: 700;
        color: var(--navy);
    }

    .service-page-spec thead {
        background: #eaf1f8;
    }

    .service-page-spec tbody {
        background: #fff;
    }

    .service-page-spec .service-goals {
        min-width: 34rem;
    }

    .service-page-spec .service-goals col:first-child {
        width: 36%;
    }

    .service-page-spec .service-goals col:nth-child(2) {
        width: 24%;
    }

    .service-page-spec .service-formats {
        min-width: 34rem;
    }

    .service-page-spec .service-formats col:first-child {
        width: 26%;
    }

    .service-page-spec .service-formats col:nth-child(2) {
        width: 28%;
    }

    .service-page-spec .service-table-note {
        margin-top: 1.5rem;
    }

    .service-page-spec .service-bullets {
        margin-top: 1rem;
        padding-left: 1.5rem;
        list-style: disc;
    }

    .service-page-spec .service-bullets li {
        margin-bottom: .5rem;
    }

    .service-page-spec .service-bullets li::marker {
        color: var(--blue);
    }

    .service-page-spec .service-steps {
        padding-left: 1.75rem;
        list-style: decimal;
    }

    .service-page-spec .service-steps li {
        padding-left: .5rem;
        margin-bottom: 1rem;
    }

    .service-page-spec .service-steps li::marker {
        color: var(--blue);
        font-weight: 700;
    }

    @media (max-width: 820px) {
        .service-page-spec .service-facts {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .service-page-spec .service-container {
            width: calc(100% - 2rem);
        }

        .service-page-spec .service-section {
            padding-block: 2.5rem;
        }

        .service-page-spec .service-hero {
            padding-top: 7rem;
        }

        .service-page-spec .service-facts {
            grid-template-columns: 1fr;
            gap: .75rem;
        }

        .service-page-spec th,
        .service-page-spec td {
            padding: .625rem .5rem;
        }
    }
</style>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/online-french-classes-en-styles.blade.php ENDPATH**/ ?>