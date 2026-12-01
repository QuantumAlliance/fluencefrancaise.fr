<style>
    .brand-about-spec {
        flex: 1;
        color: var(--ink);
    }

    .brand-about-spec .brand-container {
        width: min(100% - 3rem, 60rem);
        margin-inline: auto;
    }

    .brand-about-spec section[id] {
        scroll-margin-top: 7rem;
    }

    .brand-about-spec .brand-section {
        padding-block: 4rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .brand-about-spec .brand-section:nth-of-type(even) {
        background: var(--mist);
    }

    .brand-about-spec .brand-section:last-of-type {
        border-bottom: 0;
    }

    .brand-about-spec .brand-hero {
        padding-top: 9rem;
    }

    .brand-about-spec .brand-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 2rem;
        font-size: .875rem;
        color: #475569;
    }

    .brand-about-spec .brand-section h1 {
        max-width: 52rem;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        color: var(--navy);
    }

    .brand-about-spec .brand-section h2 {
        margin-bottom: 1.25rem;
        font-size: clamp(1.5rem, 3vw, 2.5rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--navy);
    }

    .brand-about-spec .brand-section p,
    .brand-about-spec .brand-section li {
        font-size: 1rem;
        line-height: 1.75;
    }

    .brand-about-spec .brand-section p + p {
        margin-top: 1rem;
    }

    .brand-about-spec .brand-subhead {
        margin-top: 1.5rem;
        max-width: 48rem;
    }

    .brand-about-spec .brand-lead {
        font-weight: 700;
        color: var(--navy);
    }

    .brand-about-spec .brand-section a:not(.btn) {
        color: var(--blue);
        text-decoration: underline;
        text-underline-offset: .2em;
    }

    .brand-about-spec a:focus-visible {
        outline: 3px solid var(--blue);
        outline-offset: 4px;
    }

    .brand-about-spec .brand-steps {
        padding-left: 1.75rem;
        list-style: decimal;
    }

    .brand-about-spec .brand-steps li {
        padding-left: .5rem;
        margin-bottom: 1rem;
    }

    .brand-about-spec .brand-steps li::marker {
        color: var(--blue);
        font-weight: 700;
    }

    .brand-about-spec .brand-steps + p {
        margin-top: 1.5rem;
    }

    .brand-about-spec .brand-enrollment {
        margin-top: 2rem;
    }

    .brand-about-spec .brand-helper {
        margin-top: 1rem;
        font-size: .875rem;
        color: #475569;
    }

    @media (max-width: 600px) {
        .brand-about-spec .brand-container {
            width: calc(100% - 2rem);
        }

        .brand-about-spec .brand-section {
            padding-block: 2.5rem;
        }

        .brand-about-spec .brand-hero {
            padding-top: 7rem;
        }
    }
</style>
<?php /**PATH C:\Sushil Hemrom\fluencefrancaise\fluencefrancaise\resources\views/partials/about-en-styles.blade.php ENDPATH**/ ?>