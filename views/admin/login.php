<?php
/**
 * Admin sign-in.
 *
 * @var array<string,mixed> $clinic
 * @var array<string,string> $old
 * @var array<string,string> $errors
 * @var bool $locked
 * @var int $attempts
 */
$old    = is_array($old ?? null) ? $old : [];
$errors = is_array($errors ?? null) ? $errors : [];
?>

<div class="auth-card">
    <div class="auth-card__head">
        <img class="auth-card__logo" src="/assets/images/icons/logo.png" width="130" height="36" alt="Swasti Homoeo Clinic">
        <h1 class="auth-card__title">Clinic admin sign in</h1>
        <p class="auth-card__sub"><?= e((string) ($clinic['name'] ?? '')) ?> · Sri Vijaya Puram</p>
    </div>

    <?php if (!empty($flashSuccess)): ?>
        <div class="flash flash--success" role="status">
            <span class="flash__icon"><?= icon('check-circle', 'icon icon--sm', 20) ?></span>
            <p class="flash__text"><?= e($flashSuccess) ?></p>
        </div>
    <?php endif; ?>

    <?php if (!empty($flashError)): ?>
        <div class="flash flash--error" role="alert">
            <span class="flash__icon"><?= icon('alert', 'icon icon--sm', 20) ?></span>
            <p class="flash__text"><?= e($flashError) ?></p>
        </div>
    <?php endif; ?>

    <?php if ($locked): ?>
        <div class="flash flash--error" role="alert">
            <span class="flash__icon"><?= icon('lock', 'icon icon--sm', 20) ?></span>
            <p class="flash__text">
                Too many failed attempts (<?= e((string) $attempts) ?>). Sign-in is locked for 15 minutes.
            </p>
        </div>
    <?php endif; ?>

    <form class="form form--auth" method="post" action="<?= e(url('/admin/login')) ?>" novalidate>
        <?= csrf_field() ?>

        <div class="field<?= isset($errors['email']) ? ' field--error' : '' ?>">
            <label class="field__label" for="email">Email address</label>
            <input class="field__input" type="email" id="email" name="email" required
                   autocomplete="username" maxlength="190" inputmode="email"
                   value="<?= e($old['email'] ?? '') ?>"
                   <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>>
            <?php if (isset($errors['email'])): ?>
                <p class="field__error"><?= e($errors['email']) ?></p>
            <?php endif; ?>
        </div>

        <div class="field<?= isset($errors['password']) ? ' field--error' : '' ?>">
            <label class="field__label" for="password">Password</label>
            <div class="password-field">
                <input class="field__input" type="password" id="password" name="password" required
                       autocomplete="current-password" maxlength="200"
                       aria-describedby="password-toggle-hint"
                       <?= isset($errors['password']) ? 'aria-invalid="true"' : '' ?>>
                <button class="password-toggle" type="button" data-password-toggle aria-controls="password"
                        aria-label="Show password" aria-pressed="false" hidden>
                    <svg class="password-toggle__show" viewBox="0 0 24 24" width="20" height="20" fill="none"
                         stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true" focusable="false">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg class="password-toggle__hide" viewBox="0 0 24 24" width="20" height="20" fill="none"
                         stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true" focusable="false" hidden>
                        <path d="m3 3 18 18" />
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                        <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a16.7 16.7 0 0 1-3.1 3.9" />
                        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.4 0 2.7-.3 3.8-.8" />
                    </svg>
                </button>
                <span class="visually-hidden" id="password-toggle-hint">Use the button to show or hide your password.</span>
            </div>
            <?php if (isset($errors['password'])): ?>
                <p class="field__error"><?= e($errors['password']) ?></p>
            <?php endif; ?>
        </div>

        <button class="btn btn--primary btn--lg btn--block" type="submit"<?= $locked ? ' disabled' : '' ?>>
            <?= icon('lock', 'icon icon--xs', 16) ?> Sign in
        </button>

    </form>
</div>
