<?php
declare(strict_types=1);

use App\Core\{Config, Csrf};

function e(mixed $v): string { return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8'); }

function url(string $path = ''): string
{
    $base = Config::get('app.url');
    $parts = parse_url($base);
    if (isset($parts['host']) && strtolower($parts['host']) === 'www.papermuglab.com') {
        $base = ($parts['scheme'] ?? 'https') . '://papermuglab.com'
            . (isset($parts['port']) ? ':' . $parts['port'] : '')
            . ($parts['path'] ?? '');
    }
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function canonical_url(string $path = '/'): string
{
    $path = parse_url($path, PHP_URL_PATH) ?: '/';
    $path = '/' . trim(str_replace('\\', '/', $path), '/');
    $path = preg_replace('#/+#', '/', $path) ?? $path;
    if (preg_match('#/index\.php$#i', $path)) {
        $path = preg_replace('#/index\.php$#i', '', $path) ?: '/';
    }
    return $path === '' ? url('/') : url($path);
}
function asset(string $path): string { return url('assets/' . ltrim($path, '/')); }

function redirect(string $path): never
{
    $target = preg_match('#^https?://#i', $path) ? $path : url($path);
    header('Location: ' . $target);
    exit;
}

/** Only allow redirects back into this site. */
function safe_path(?string $p, string $fallback = '/'): string
{
    return ($p !== null && preg_match('#^/[A-Za-z0-9/_\-.?=&%]*$#', $p) && !str_starts_with($p, '//')) ? $p : $fallback;
}

function flash(string $type, string $message): void { $_SESSION['_flash'][] = ['type' => $type, 'message' => $message]; }
function flashes(): array { $f = $_SESSION['_flash'] ?? []; unset($_SESSION['_flash']); return $f; }

function errors(?string $field = null): array|string|null
{
    static $errs = null;
    if ($errs === null) { $errs = $_SESSION['_errors'] ?? []; unset($_SESSION['_errors']); }
    return $field === null ? $errs : ($errs[$field] ?? null);
}
function set_errors(array $errs): void { $_SESSION['_errors'] = $errs; }

function old_all(): array
{
    static $old = null;
    if ($old === null) { $old = $_SESSION['_old'] ?? []; unset($_SESSION['_old']); }
    return $old;
}

function old(string $key, mixed $default = ''): string
{
    $v = old_all()[$key] ?? $default;
    return is_scalar($v) || $v === null ? (string) $v : '';
}

/** Checkbox state: use the re-submitted value after a validation error, otherwise the stored default. */
function old_checked(string $key, bool $default): bool
{
    return old_all() ? isset(old_all()[$key]) : $default;
}

function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(Csrf::token()) . '">'; }

function money(float|string|null $v): string { return '₹' . number_format((float) $v, 2); }

function fdate(?string $d, string $fmt = 'd M Y'): string
{
    return ($d === null || $d === '' || str_starts_with($d, '0000')) ? '—' : (new DateTimeImmutable($d))->format($fmt);
}

function abort(int $code, string $message = ''): never
{
    http_response_code($code);
    $titles = [403 => 'Access denied', 404 => 'Page not found', 405 => 'Method not allowed', 419 => 'Session expired', 500 => 'Something went wrong'];
    $defaults = [403 => 'You do not have permission to view this page.', 404 => 'The page you are looking for does not exist.', 405 => 'That action is not allowed here.', 500 => 'An unexpected error occurred. Please try again later.'];
    App\Core\View::render('errors/error', [
        'code' => $code, 'title' => $titles[$code] ?? 'Error', 'message' => $message ?: ($defaults[$code] ?? ''),
    ]);
    exit;
}

function setting(string $key, ?string $default = null): ?string { return App\Services\SettingsService::get($key, $default); }

function status_badge(string $status): string
{
    $map = ['active' => 'success', 'paid' => 'success', 'success' => 'success', 'grace' => 'warning', 'pending' => 'secondary',
            'expired' => 'danger', 'failed' => 'danger', 'cancelled' => 'dark', 'refunded' => 'info', 'blocked' => 'danger', 'inactive' => 'secondary'];
    return '<span class="badge text-bg-' . ($map[$status] ?? 'secondary') . '">' . e(ucfirst($status)) . '</span>';
}

function duration_label(int|string $value, string $unit): string
{
    $value = (int) $value;
    return $value . ' ' . $unit . ($value === 1 ? '' : 's');
}

/** Bootstrap text-like input with label and server-side error. */
function input_field(string $name, string $label, array $o = []): string
{
    $type = $o['type'] ?? 'text';
    $val = $type === 'password' ? '' : old($name, (string) ($o['value'] ?? ''));
    $err = errors($name);
    $attrs = '';
    foreach (['maxlength', 'placeholder', 'autocomplete', 'inputmode', 'pattern', 'min', 'step'] as $a) { if (isset($o[$a])) { $attrs .= ' ' . $a . '="' . e($o[$a]) . '"'; } }
    if (!empty($o['required'])) { $attrs .= ' required'; }
    if (!empty($o['readonly'])) { $attrs .= ' readonly'; }
    $h = '<div class="mb-3"><label for="f_' . e($name) . '" class="form-label">' . e($label) . (!empty($o['required']) ? ' <span class="text-danger">*</span>' : '') . '</label>';
    if ($type === 'textarea') {
        $h .= '<textarea class="form-control' . ($err ? ' is-invalid' : '') . '" id="f_' . e($name) . '" name="' . e($name) . '" rows="' . (int) ($o['rows'] ?? 3) . '"' . $attrs . '>' . e($val) . '</textarea>';
    } else {
        $h .= '<input type="' . e($type) . '" class="form-control' . ($err ? ' is-invalid' : '') . '" id="f_' . e($name) . '" name="' . e($name) . '" value="' . e($val) . '"' . $attrs . '>';
    }
    if ($err) { $h .= '<div class="invalid-feedback d-block">' . e($err) . '</div>'; }
    if (!empty($o['help'])) { $h .= '<div class="form-text">' . e($o['help']) . '</div>'; }
    return $h . '</div>';
}

/** Bootstrap select. $options = [value => label]. */
function select_field(string $name, string $label, array $options, array $o = []): string
{
    $sel = old($name, (string) ($o['value'] ?? ''));
    $err = errors($name);
    $h = '<div class="mb-3"><label for="f_' . e($name) . '" class="form-label">' . e($label) . (!empty($o['required']) ? ' <span class="text-danger">*</span>' : '') . '</label>';
    $h .= '<select class="form-select' . ($err ? ' is-invalid' : '') . '" id="f_' . e($name) . '" name="' . e($name) . '"' . (!empty($o['required']) ? ' required' : '') . '>';
    if (isset($o['placeholder'])) { $h .= '<option value="">' . e($o['placeholder']) . '</option>'; }
    foreach ($options as $v => $l) { $h .= '<option value="' . e($v) . '"' . ((string) $v === $sel ? ' selected' : '') . '>' . e($l) . '</option>'; }
    $h .= '</select>';
    if ($err) { $h .= '<div class="invalid-feedback d-block">' . e($err) . '</div>'; }
    if (!empty($o['help'])) { $h .= '<div class="form-text">' . e($o['help']) . '</div>'; }
    return $h . '</div>';
}

function state_options(array $states): array
{
    $o = [];
    foreach ($states as $s) { $o[$s['state_code']] = $s['name'] . ' (' . $s['state_code'] . ')'; }
    return $o;
}

/** Keep the current query string but change page. */
function page_url(int $page): string
{
    $q = $_GET; $q['page'] = $page;
    return '?' . http_build_query($q);
}

