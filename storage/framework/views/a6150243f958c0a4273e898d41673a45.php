<style>
    .residence-permit-spec {
        flex: 1;
        color: var(--ink);
    }

    .residence-permit-spec .goal-container {
        width: min(100% - 3rem, 60rem);
        margin-inline: auto;
    }

    .residence-permit-spec section[id] {
        scroll-margin-top: 7rem;
    }

    .residence-permit-spec .goal-section {
        padding-block: 4rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .residence-permit-spec .goal-section:nth-of-type(even) {
        background: var(--mist);
    }

    .residence-permit-spec .goal-hero {
        padding-top: 9rem;
    }

    .residence-permit-spec .goal-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 2rem;
        font-size: .875rem;
        color: #475569;
    }

    .residence-permit-spec .goal-section h1 {
        max-width: 52rem;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        color: var(--navy);
    }

    .residence-permit-spec .goal-section h2 {
        margin-bottom: 1.25rem;
        font-size: clamp(1.5rem, 3vw, 2.5rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--navy);
    }

    .residence-permit-spec .goal-section p,
    .residence-permit-spec .goal-section li {
        font-size: 1rem;
        line-height: 1.75;
    }

    .residence-permit-spec .goal-section p + p {
        margin-top: 1rem;
    }

    .residence-permit-spec .goal-updated {
        margin-block: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .residence-permit-spec .goal-subhead {
        max-width: 48rem;
    }

    .residence-permit-spec .goal-section a:not(.btn) {
        color: var(--blue);
        text-decoration: underline;
        text-underline-offset: .2em;
    }

    .residence-permit-spec a:focus-visible,
    .residence-permit-spec .goal-table-scroll:focus-visible {
        outline: 3px solid var(--blue);
        outline-offset: 4px;
    }

    .residence-permit-spec .goal-enrollment {
        margin-top: 2rem;
    }

    .residence-permit-spec .goal-helper {
        margin-top: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .residence-permit-spec .goal-facts {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
        padding-block: 1.25rem;
        border-block: 1px solid #cbd5e1;
        list-style: none;
    }

    .residence-permit-spec .goal-facts li {
        font-size: .875rem;
        font-weight: 600;
    }

    .residence-permit-spec .goal-table-scroll {
        max-width: 100%;
        overflow-x: auto;
        margin-top: 1.5rem;
    }

    .residence-permit-spec table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 1rem;
        line-height: 1.6;
    }

    .residence-permit-spec th,
    .residence-permit-spec td {
        padding: 1rem;
        border: 1px solid #cbd5e1;
        text-align: left;
        vertical-align: top;
        overflow-wrap: break-word;
    }

    .residence-permit-spec th {
        font-weight: 700;
        color: var(--navy);
    }

    .residence-permit-spec thead {
        background: #eaf1f8;
    }

    .residence-permit-spec tbody {
        background: #fff;
    }

    .residence-permit-spec .goal-levels {
        min-width: 30rem;
    }

    .residence-permit-spec .goal-levels col:first-child {
        width: 50%;
    }

    .residence-permit-spec .goal-levels col:nth-child(2) {
        width: 22%;
    }

    .residence-permit-spec .goal-situations {
        min-width: 34rem;
    }

    .residence-permit-spec .goal-situations col:first-child {
        width: 24%;
    }

    .residence-permit-spec .goal-situations col:nth-child(2) {
        width: 38%;
    }

    .residence-permit-spec .goal-proof {
        min-width: 24rem;
    }

    .residence-permit-spec .goal-proof col:first-child {
        width: 68%;
    }

    .residence-permit-spec .goal-steps {
        padding-left: 1.75rem;
        list-style: decimal;
    }

    .residence-permit-spec .goal-steps li {
        padding-left: .5rem;
        margin-bottom: 1rem;
    }

    .residence-permit-spec .goal-steps li::marker {
        color: var(--blue);
        font-weight: 700;
    }

    .residence-permit-spec .goal-table-note {
        margin-top: 1.5rem;
    }

    .residence-permit-spec .goal-sources {
        margin-top: 1.5rem;
        font-size: .875rem;
    }

    @media (max-width: 600px) {
        .residence-permit-spec .goal-container {
            width: calc(100% - 2rem);
        }

        .residence-permit-spec .goal-section {
            padding-block: 2.5rem;
        }

        .residence-permit-spec .goal-hero {
            padding-top: 7rem;
        }

        .residence-permit-spec .goal-facts {
            grid-template-columns: 1fr;
            gap: .75rem;
        }

        .residence-permit-spec th,
        .residence-permit-spec td {
            padding: .625rem .5rem;
        }
    }
</style>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/french-residence-permit-language-en-styles.blade.php ENDPATH**/ ?>