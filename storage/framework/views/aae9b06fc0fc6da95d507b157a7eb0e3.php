<style>
    .swiss-citizenship-spec {
        flex: 1;
        color: var(--ink);
    }

    .swiss-citizenship-spec .goal-container {
        width: min(100% - 3rem, 60rem);
        margin-inline: auto;
    }

    .swiss-citizenship-spec section[id] {
        scroll-margin-top: 7rem;
    }

    .swiss-citizenship-spec .goal-section {
        padding-block: 4rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .swiss-citizenship-spec .goal-section:nth-of-type(even) {
        background: var(--mist);
    }

    .swiss-citizenship-spec .goal-hero {
        padding-top: 9rem;
    }

    .swiss-citizenship-spec .goal-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 2rem;
        font-size: .875rem;
        color: #475569;
    }

    .swiss-citizenship-spec .goal-section h1 {
        max-width: 52rem;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        color: var(--navy);
    }

    .swiss-citizenship-spec .goal-section h2 {
        margin-bottom: 1.25rem;
        font-size: clamp(1.5rem, 3vw, 2.5rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--navy);
    }

    .swiss-citizenship-spec .goal-section p,
    .swiss-citizenship-spec .goal-section li {
        font-size: 1rem;
        line-height: 1.75;
    }

    .swiss-citizenship-spec .goal-section p + p {
        margin-top: 1rem;
    }

    .swiss-citizenship-spec .goal-updated {
        margin-block: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .swiss-citizenship-spec .goal-subhead {
        max-width: 48rem;
    }

    .swiss-citizenship-spec .goal-section a:not(.btn) {
        color: var(--blue);
        text-decoration: underline;
        text-underline-offset: .2em;
    }

    .swiss-citizenship-spec a:focus-visible,
    .swiss-citizenship-spec .goal-table-scroll:focus-visible {
        outline: 3px solid var(--blue);
        outline-offset: 4px;
    }

    .swiss-citizenship-spec .goal-enrollment {
        margin-top: 2rem;
    }

    .swiss-citizenship-spec .goal-helper {
        margin-top: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .swiss-citizenship-spec .goal-facts {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
        padding-block: 1.25rem;
        border-block: 1px solid #cbd5e1;
        list-style: none;
    }

    .swiss-citizenship-spec .goal-facts li {
        font-size: .875rem;
        font-weight: 600;
    }

    .swiss-citizenship-spec .goal-table-scroll {
        max-width: 100%;
        overflow-x: auto;
        margin-top: 1.5rem;
    }

    .swiss-citizenship-spec table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 1rem;
        line-height: 1.6;
    }

    .swiss-citizenship-spec th,
    .swiss-citizenship-spec td {
        padding: 1rem;
        border: 1px solid #cbd5e1;
        text-align: left;
        vertical-align: top;
        overflow-wrap: break-word;
    }

    .swiss-citizenship-spec th {
        font-weight: 700;
        color: var(--navy);
    }

    .swiss-citizenship-spec thead {
        background: #eaf1f8;
    }

    .swiss-citizenship-spec tbody {
        background: #fff;
    }

    .swiss-citizenship-spec .goal-requirements {
        min-width: 26rem;
    }

    .swiss-citizenship-spec .goal-requirements col:first-child {
        width: 30%;
    }

    .swiss-citizenship-spec .goal-steps {
        padding-left: 1.75rem;
        list-style: decimal;
    }

    .swiss-citizenship-spec .goal-steps li {
        padding-left: .5rem;
        margin-bottom: 1rem;
    }

    .swiss-citizenship-spec .goal-steps li::marker {
        color: var(--blue);
        font-weight: 700;
    }

    .swiss-citizenship-spec .goal-sources {
        margin-top: 1.5rem;
        font-size: .875rem;
    }

    @media (max-width: 600px) {
        .swiss-citizenship-spec .goal-container {
            width: calc(100% - 2rem);
        }

        .swiss-citizenship-spec .goal-section {
            padding-block: 2.5rem;
        }

        .swiss-citizenship-spec .goal-hero {
            padding-top: 7rem;
        }

        .swiss-citizenship-spec .goal-facts {
            grid-template-columns: 1fr;
            gap: .75rem;
        }

        .swiss-citizenship-spec th,
        .swiss-citizenship-spec td {
            padding: .625rem .5rem;
        }
    }
</style>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/swiss-citizenship-en-styles.blade.php ENDPATH**/ ?>