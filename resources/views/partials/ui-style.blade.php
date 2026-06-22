<style>
    :root {
        color-scheme: dark;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: Inter, Arial, Helvetica, sans-serif;
        background:
            radial-gradient(circle at top left, rgba(34, 211, 238, 0.14), transparent 32%),
            radial-gradient(circle at top right, rgba(59, 130, 246, 0.12), transparent 28%),
            linear-gradient(180deg, #020617 0%, #0f172a 55%, #111827 100%);
        color: #e5eef8;
    }

    main {
        width: min(1200px, calc(100% - 32px));
        margin: 0 auto;
        padding: 32px 0 48px;
    }

    h1 {
        margin: 0 0 24px;
        font-size: clamp(2rem, 4vw, 3rem);
        letter-spacing: -0.03em;
        color: #fff;
    }

    section {
        padding: 24px;
        border: 1px solid rgba(148, 163, 184, 0.18);
        border-radius: 24px;
        background: rgba(15, 23, 42, 0.72);
        box-shadow: 0 20px 60px rgba(2, 6, 23, 0.35);
        backdrop-filter: blur(10px);
    }

    .grid {
        display: grid;
        gap: 24px;
    }

    .panel {
        margin-top: 24px;
        padding: 20px;
        border: 1px solid rgba(148, 163, 184, 0.14);
        border-radius: 20px;
        background: rgba(2, 6, 23, 0.58);
    }

    .panel-title {
        margin: 0;
        font-size: 1.05rem;
        color: #fff;
    }

    .stats {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 999px;
        border: 1px solid rgba(34, 211, 238, 0.35);
        background: rgba(34, 211, 238, 0.12);
        color: #a5f3fc;
        font-size: 0.8rem;
        font-weight: 700;
    }

    form {
        padding: 18px;
        border: 1px solid rgba(148, 163, 184, 0.14);
        border-radius: 18px;
        background: rgba(15, 23, 42, 0.82);
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-size: 0.95rem;
        font-weight: 700;
        color: #d7e1ee;
    }

    input[type="file"] {
        width: 100%;
        padding: 12px;
        border: 1px solid rgba(148, 163, 184, 0.3);
        border-radius: 14px;
        background: #020617;
        color: #e5eef8;
    }

    button,
    a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 11px 16px;
        border-radius: 14px;
        font-size: 0.95rem;
        font-weight: 700;
        text-decoration: none;
        transition: transform 140ms ease, background-color 140ms ease, border-color 140ms ease;
    }

    button:hover,
    a:hover {
        transform: translateY(-1px);
    }

    button {
        border: 0;
        background: linear-gradient(135deg, #22d3ee, #38bdf8);
        color: #082f49;
        box-shadow: 0 10px 20px rgba(34, 211, 238, 0.2);
    }

    a {
        border: 1px solid rgba(148, 163, 184, 0.18);
        background: rgba(255, 255, 255, 0.04);
        color: #f8fafc;
    }

    .flex {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 16px;
    }

    .flash-message {
        margin-bottom: 1rem;
        padding: 0.95rem 1rem;
        border-radius: 16px;
        border: 1px solid transparent;
        font-size: 0.95rem;
        line-height: 1.5;
        font-weight: 700;
        box-shadow: 0 10px 24px rgba(2, 6, 23, 0.12);
    }

    .flash-message-success {
        border-color: #16a34a;
        background: #ecfdf5;
        color: #166534;
    }

    .flash-message-error {
        border-color: #dc2626;
        background: #fef2f2;
        color: #991b1b;
    }

    .flash-message-warning {
        border-color: #f59e0b;
        background: #fffbeb;
        color: #92400e;
    }

    .flash-message ul {
        margin: 0.5rem 0 0;
        padding-left: 1.25rem;
        font-weight: 600;
    }

    .table-shell {
        overflow-x: auto;
        margin-top: 16px;
        border: 1px solid rgba(148, 163, 184, 0.14);
        border-radius: 18px;
        background: rgba(2, 6, 23, 0.55);
    }

    table {
        width: 100%;
        min-width: 640px;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 12px 16px;
        text-align: left;
        border-bottom: 1px solid rgba(148, 163, 184, 0.14);
    }

    th {
        background: rgba(255, 255, 255, 0.05);
        color: #d7e1ee;
        font-weight: 800;
    }

    tbody tr:hover {
        background: rgba(255, 255, 255, 0.04);
    }

    p {
        color: #cbd5e1;
    }

    @media (min-width: 1024px) {
        .grid.two-col {
            grid-template-columns: 1fr 1.2fr;
        }

        .grid.two-col.users {
            grid-template-columns: 1.1fr 0.9fr;
        }
    }
</style>