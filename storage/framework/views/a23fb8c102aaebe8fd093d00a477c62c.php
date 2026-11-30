<style>
    .guide-citizenship-spec {
        flex: 1;
        color: var(--ink);
    }

    .guide-citizenship-spec .guide-container {
        width: min(100% - 3rem, 60rem);
        margin-inline: auto;
    }

    .guide-citizenship-spec section[id] {
        scroll-margin-top: 7rem;
    }

    .guide-citizenship-spec .guide-section {
        padding-block: 4rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .guide-citizenship-spec .guide-section:nth-of-type(even) {
        background: var(--mist);
    }

    .guide-citizenship-spec .guide-hero {
        padding-top: 9rem;
    }

    .guide-citizenship-spec .guide-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 2rem;
        font-size: .875rem;
        color: #475569;
    }

    .guide-citizenship-spec .guide-section h1 {
        max-width: 52rem;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        color: var(--navy);
    }

    .guide-citizenship-spec .guide-section h2 {
        margin-bottom: 1.25rem;
        font-size: clamp(1.5rem, 3vw, 2.5rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--navy);
    }

    .guide-citizenship-spec .guide-section p,
    .guide-citizenship-spec .guide-section li {
        font-size: 1rem;
        line-height: 1.75;
    }

    .guide-citizenship-spec .guide-section p + p {
        margin-top: 1rem;
    }

    .guide-citizenship-spec .guide-updated {
        margin-block: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .guide-citizenship-spec .guide-subhead {
        max-width: 48rem;
    }

    .guide-citizenship-spec .guide-section a:not(.btn) {
        color: var(--blue);
        text-decoration: underline;
        text-underline-offset: .2em;
    }

    .guide-citizenship-spec a:focus-visible,
    .guide-citizenship-spec .guide-table-scroll:focus-visible {
        outline: 3px solid var(--blue);
        outline-offset: 4px;
    }

    .guide-citizenship-spec .guide-enrollment {
        margin-top: 2rem;
    }

    .guide-citizenship-spec .guide-helper {
        margin-top: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .guide-citizenship-spec .guide-table-scroll {
        max-width: 100%;
        overflow-x: auto;
        margin-top: 1.5rem;
    }

    .guide-citizenship-spec table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 1rem;
        line-height: 1.6;
    }

    .guide-citizenship-spec th,
    .guide-citizenship-spec td {
        padding: 1rem;
        border: 1px solid #cbd5e1;
        text-align: left;
        vertical-align: top;
        overflow-wrap: break-word;
    }

    .guide-citizenship-spec th {
        font-weight: 700;
        color: var(--navy);
    }

    .guide-citizenship-spec thead {
        background: #eaf1f8;
    }

    .guide-citizenship-spec tbody {
        background: #fff;
    }

    .guide-citizenship-spec .guide-routes {
        min-width: 36rem;
    }

    .guide-citizenship-spec .guide-routes col:first-child {
        width: 24%;
    }

    .guide-citizenship-spec .guide-routes col:nth-child(2) {
        width: 30%;
    }

    .guide-citizenship-spec .guide-routes col:nth-child(3) {
        width: 18%;
    }

    .guide-citizenship-spec .guide-requirements {
        min-width: 26rem;
    }

    .guide-citizenship-spec .guide-requirements col:first-child {
        width: 26%;
    }

    .guide-citizenship-spec .guide-table-note {
        margin-top: 1.5rem;
    }

    .guide-citizenship-spec .guide-steps {
        padding-left: 1.75rem;
        list-style: decimal;
    }

    .guide-citizenship-spec .guide-steps li {
        padding-left: .5rem;
        margin-bottom: 1rem;
    }

    .guide-citizenship-spec .guide-steps li::marker {
        color: var(--blue);
        font-weight: 700;
    }

    .guide-citizenship-spec .guide-disclaimer {
        margin-top: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    .guide-citizenship-spec .guide-sources {
        margin-top: 1.25rem;
        font-size: .875rem;
    }

    @media (max-width: 600px) {
        .guide-citizenship-spec .guide-container {
            width: calc(100% - 2rem);
        }

        .guide-citizenship-spec .guide-section {
            padding-block: 2.5rem;
        }

        .guide-citizenship-spec .guide-hero {
            padding-top: 7rem;
        }

        .guide-citizenship-spec th,
        .guide-citizenship-spec td {
            padding: .625rem .5rem;
        }
    }
</style>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/french-citizenship-en-styles.blade.php ENDPATH**/ ?>