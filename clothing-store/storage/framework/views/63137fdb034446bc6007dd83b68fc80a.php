<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo $__env->yieldContent('code'); ?> — <?php echo $__env->yieldContent('title'); ?> | R &amp; M Fashion House</title>
    <link rel="icon" type="image/png" href="/storage/branding/store-favicon.png">
    <style>
        :root {
            --primary: #1a1a2e;
            --primary-soft: #262642;
            --accent: #e8a838;
            --accent-hover: #d49425;
            --surface: #ffffff;
            --bg: #f7f7fa;
            --border: #e5e7eb;
            --text: #111827;
            --muted: #6b7280;
        }
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: radial-gradient(circle at top right, rgba(232, 168, 56, 0.08), transparent 45%), var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }
        @keyframes errorCardIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .error-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .error-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }
        .error-brand img {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid var(--border);
            background: #fff;
        }
        .error-brand span {
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: -0.01em;
        }
        .error-card {
            width: 100%;
            max-width: 34rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1.25rem;
            padding: 2.25rem 2rem;
            text-align: center;
            box-shadow: 0 20px 45px -24px rgba(26, 26, 46, 0.22);
            animation: errorCardIn 320ms cubic-bezier(0.23, 1, 0.32, 1) both;
        }
        .error-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.85rem;
            border-radius: 9999px;
            background: rgba(232, 168, 56, 0.14);
            color: #9a650c;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }
        .error-code {
            font-size: clamp(3rem, 8vw, 4.5rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.04em;
            color: var(--primary);
            margin: 0 0 0.75rem;
        }
        .error-title {
            font-size: 1.45rem;
            font-weight: 700;
            line-height: 1.25;
            color: var(--primary);
            margin: 0 0 0.75rem;
        }
        .error-message {
            font-size: 0.96rem;
            line-height: 1.6;
            color: var(--muted);
            margin: 0 0 1.75rem;
        }
        .error-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.72rem 1.25rem;
            border-radius: 0.75rem;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: transform 150ms cubic-bezier(0.23, 1, 0.32, 1), background-color 150ms ease, border-color 150ms ease;
        }
        .btn:active { transform: scale(0.97); }
        .btn-primary {
            background: var(--primary);
            color: #ffffff;
        }
        .btn-primary:hover { background: var(--primary-soft); }
        .btn-accent {
            background: var(--accent);
            color: #111827;
        }
        .btn-accent:hover { background: var(--accent-hover); }
        .btn-outline {
            background: #ffffff;
            color: var(--primary);
            border-color: var(--border);
        }
        .btn-outline:hover { background: #f9fafb; border-color: #d1d5db; }
        .error-links {
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--border);
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
            font-size: 0.85rem;
        }
        .error-links a {
            color: var(--muted);
            text-decoration: none;
            font-weight: 500;
        }
        .error-links a:hover { color: var(--primary); text-decoration: underline; }
        .error-footer {
            margin-top: 1.5rem;
            font-size: 0.8rem;
            color: var(--muted);
        }
        @media (prefers-reduced-motion: reduce) {
            .error-card { animation: none; }
            .btn { transition: none; }
            .btn:active { transform: none; }
        }
    </style>
</head>
<body>
    <main class="error-shell">
        <a href="/" class="error-brand">
            <img src="/storage/branding/store-logo.png" alt="R &amp; M Fashion House" onerror="this.style.display='none'">
            <span>R &amp; M Fashion House</span>
        </a>

        <section class="error-card" aria-labelledby="error-heading">
            <div class="error-badge"><?php echo $__env->yieldContent('badge', 'Notice'); ?></div>
            <p class="error-code"><?php echo $__env->yieldContent('code'); ?></p>
            <h1 id="error-heading" class="error-title"><?php echo $__env->yieldContent('title'); ?></h1>
            <p class="error-message"><?php echo $__env->yieldContent('message'); ?></p>

            <div class="error-actions">
                <?php echo $__env->yieldContent('actions'); ?>
            </div>

            <?php if (! empty(trim($__env->yieldContent('links')))): ?>
                <nav class="error-links" aria-label="Helpful storefront links">
                    <?php echo $__env->yieldContent('links'); ?>
                </nav>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>

        <p class="error-footer">&copy; <?php echo e(date('Y')); ?> R &amp; M Fashion House</p>
    </main>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/errors/layout.blade.php ENDPATH**/ ?>