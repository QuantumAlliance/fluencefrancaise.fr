<style>
    .guide-compare-spec {
        flex: 1;
        color: var(--ink);
    }

    .guide-compare-spec .guide-container {
        width: min(100% - 3rem, 60rem);
        margin-inline: auto;
    }

    .guide-compare-spec section[id],
    .guide-compare-spec h3[id] {
        scroll-margin-top: 7rem;
    }

    .guide-compare-spec .guide-section {
        padding-block: 4rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .guide-compare-spec .guide-section:nth-of-type(even) {
        background: var(--mist);
    }

    .guide-compare-spec .guide-hero {
        padding-top: 9rem;
    }

    .guide-compare-spec .guide-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 2rem;
        font-size: .875rem;
        color: #475569;
    }

    .guide-compare-spec .guide-section h1 {
        max-width: 52rem;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        color: var(--navy);
    }

    .guide-compare-spec .guide-section h2 {
        margin-bottom: 1.25rem;
        font-size: clamp(1.5rem, 3vw, 2.5rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--navy);
    }

    .guide-compare-spec .guide-section h3 {
        margin-top: 2rem;
        margin-bottom: .75rem;
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 1.4;
        color: var(--navy);
    }

    .guide-compare-spec .guide-section p,
    .guide-compare-spec .guide-section li {
        font-size: 1rem;
        line-height: 1.75;
    }

    .guide-compare-spec .guide-section p + p {
        margin-top: 1rem;
    }

    .guide-compare-spec .guide-updated {
        margin-block: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .guide-compare-spec .guide-subhead {
        max-width: 48rem;
    }

    .guide-compare-spec .guide-section a:not(.btn) {
        color: var(--blue);
        text-decoration: underline;
        text-underline-offset: .2em;
    }

    .guide-compare-spec a:focus-visible,
    .guide-compare-spec .guide-table-scroll:focus-visible {
        outline: 3px solid var(--blue);
        outline-offset: 4px;
    }

    .guide-compare-spec .guide-enrollment {
        margin-top: 2rem;
    }

    .guide-compare-spec .guide-helper {
        margin-top: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .guide-compare-spec .guide-decision {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
        padding-block: 1.25rem;
        border-block: 1px solid #cbd5e1;
        list-style: none;
    }

    .guide-compare-spec .guide-decision li {
        font-size: .875rem;
        font-weight: 600;
    }

    .guide-compare-spec .guide-decision a {
        text-decoration: none;
        color: var(--navy);
    }

    .guide-compare-spec .guide-decision a:hover {
        color: var(--blue);
        text-decoration: underline;
    }

    .guide-compare-spec .guide-table-scroll {
        max-width: 100%;
        overflow-x: auto;
        margin-top: 1.5rem;
    }

    .guide-compare-spec table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 1rem;
        line-height: 1.6;
    }

    .guide-compare-spec th,
    .guide-compare-spec td {
        padding: 1rem;
        border: 1px solid #cbd5e1;
        text-align: left;
        vertical-align: top;
        overflow-wrap: break-word;
    }

    .guide-compare-spec th {
        font-weight: 700;
        color: var(--navy);
    }

    .guide-compare-spec thead {
        background: #eaf1f8;
    }

    .guide-compare-spec tbody {
        background: #fff;
    }

    .guide-compare-spec .guide-comparison {
        min-width: 44rem;
    }

    .guide-compare-spec .guide-comparison col:first-child {
        width: 16%;
    }

    .guide-compare-spec .guide-levels {
        min-width: 24rem;
    }

    .guide-compare-spec .guide-levels col:first-child {
        width: 65%;
    }

    .guide-compare-spec .guide-table-note {
        margin-top: 1.5rem;
    }

    .guide-compare-spec .guide-sources {
        margin-top: 1.5rem;
        font-size: .875rem;
    }

    @media (max-width: 600px) {
        .guide-compare-spec .guide-container {
            width: calc(100% - 2rem);
        }

        .guide-compare-spec .guide-section {
            padding-block: 2.5rem;
        }

        .guide-compare-spec .guide-hero {
            padding-top: 7rem;
        }

        .guide-compare-spec .guide-decision {
            grid-template-columns: 1fr;
            gap: .75rem;
        }

        .guide-compare-spec th,
        .guide-compare-spec td {
            padding: .625rem .5rem;
        }
    }
</style>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/tcf-vs-tef-vs-delf-en-styles.blade.php ENDPATH**/ ?>