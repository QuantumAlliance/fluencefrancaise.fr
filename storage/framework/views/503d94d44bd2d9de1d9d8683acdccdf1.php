<style>
    .citizenship-spec {
        color: var(--ink);
    }

    .citizenship-spec .goal-section {
        padding-block: 4rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .citizenship-spec .goal-section:nth-of-type(even) {
        background: var(--mist);
    }

    .citizenship-spec .goal-hero {
        padding-top: 9rem;
    }

    .citizenship-spec .goal-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 2rem;
        font-size: .875rem;
        color: #475569;
    }

    .citizenship-spec .goal-section h1 {
        max-width: 52rem;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        color: var(--navy);
    }

    .citizenship-spec .goal-section h2 {
        margin-bottom: 1.25rem;
        font-size: clamp(1.5rem, 3vw, 2.5rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--navy);
    }

    .citizenship-spec .goal-section h3 {
        margin-top: 2rem;
        margin-bottom: .75rem;
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 1.4;
        color: var(--navy);
    }

    .citizenship-spec .goal-section p,
    .citizenship-spec .goal-section li {
        font-size: 1rem;
        line-height: 1.75;
    }

    .citizenship-spec .goal-section p+p {
        margin-top: 1rem;
    }

    .citizenship-spec .goal-updated {
        margin-block: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .citizenship-spec .goal-subhead {
        max-width: 48rem;
    }

    .citizenship-spec .goal-section a:not(.btn) {
        color: var(--blue);
        text-decoration: underline;
        text-underline-offset: .2em;
    }

    .citizenship-spec :focus-visible {
        outline: 3px solid var(--blue);
        outline-offset: 4px;
    }

    .citizenship-spec .goal-enrollment {
        margin-top: 2rem;
    }

    .citizenship-spec .goal-helper {
        margin-top: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .citizenship-spec .goal-facts {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
        padding-block: 1.25rem;
        border-block: 1px solid #cbd5e1;
        list-style: none;
    }

    .citizenship-spec .goal-facts li {
        font-size: .875rem;
        font-weight: 600;
    }

    .citizenship-spec .goal-table-scroll {
        max-width: 100%;
        overflow-x: auto;
        margin-top: 1.5rem;
    }

    .citizenship-spec table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 1rem;
        line-height: 1.6;
    }

    .citizenship-spec th,
    .citizenship-spec td {
        padding: 1rem;
        border: 1px solid #cbd5e1;
        text-align: left;
        vertical-align: top;
    }

    .citizenship-spec th {
        font-weight: 700;
        color: var(--navy);
    }

    .citizenship-spec thead {
        background: #eaf1f8;
    }

    .citizenship-spec tbody {
        background: #fff;
    }

    .citizenship-spec .goal-proof {
        min-width: 22rem;
    }

    .citizenship-spec .goal-proof col:first-child {
        width: 45%;
    }

    .citizenship-spec .goal-proof col:nth-child(2) {
        width: 20%;
    }

    .citizenship-spec .goal-comparison {
        min-width: 44rem;
    }

    .citizenship-spec .goal-comparison col:first-child {
        width: 15%;
    }

    .citizenship-spec .goal-steps {
        padding-left: 1.75rem;
        list-style: decimal;
    }

    .citizenship-spec .goal-steps li {
        padding-left: .5rem;
        margin-bottom: 1rem;
    }

    .citizenship-spec .goal-comparison-link {
        margin-top: 1.5rem;
    }

    .citizenship-spec .goal-sources {
        margin-top: 1.5rem;
        font-size: .875rem;
    }

    @media (max-width: 600px) {
        .citizenship-spec .goal-section {
            padding-block: 2.5rem;
        }

        .citizenship-spec .goal-hero {
            padding-top: 7rem;
        }

        .citizenship-spec .goal-facts {
            grid-template-columns: 1fr;
            gap: .75rem;
        }

        .citizenship-spec th,
        .citizenship-spec td {
            padding: .625rem .5rem;
        }
    }
</style><?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/citizenship-language-test-en-styles.blade.php ENDPATH**/ ?>