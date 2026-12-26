<?php




/**
 * Outputs the given array or variable in a readable format for debugging.
 * @param mixed $arr The variable to be debugged.
 */
function debug($arr) {
    echo '<pre>' . print_r($arr, true) . '</pre>';
}

/**
 * Outputs the given array or variable in a readable format and terminates the script.
 * @param mixed $arr The variable to be dumped.
 */
function dd($arr) {
    echo '<pre>' . print_r($arr, true) . '</pre>';
    die();
}

/**
 * Escapes HTML characters in a string to prevent XSS attacks.
 * @param string $string The string to be escaped.
 */
function h($string) {
    echo htmlspecialchars($string);
}

/**
 * Redirects to the specified URL or to the referring page if no URL is provided.
 * @param string|false $http The URL to redirect to. Uses the HTTP referrer or PATH if false.
 */
function redirect($http = false) {
    if($http) {
        $redirect = $http;
    }else{
        $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : PATH;

    }
    header("Location: $redirect");

    exit;
}

/**
 * @param string $fallback
 * @return never
 */
function redirectBack(string $fallback = '/'): never
{
    $url = $_SERVER['HTTP_REFERER'] ?? $fallback;

    header('Location: ' . $url);
    exit;
}


/**
 * Checks if the user is currently logged in.
 * @return bool True if the user is logged in, false otherwise.
 */
function is_user_logged_in(): bool
{

    $user = new \app\Models\User();

    return $user->isUserLoggedIn();

}

function is_admin(){

    $admin = new \app\Support\Admin;
    
    return $admin->isUserAdmin();

}


/**
 * Flash a message
 *
 * @param string $name
 * @param string $message
 * @param string $type (error, warning, info, success)
 * @return void
 */
function flash(string $name = '', string $message = '', string $type = ''): void
{
    if ($name !== '' && $message !== '' && $type !== '') {
        \pronajem\libs\FlashMessages::create_flash_message($name, $message, $type);
    } elseif ($name !== '' && $message === '' && $type === '') {
        \pronajem\libs\FlashMessages::display_flash_message($name);
    } elseif ($name === '' && $message === '' && $type === '') {
        \pronajem\libs\FlashMessages::display_all_flash_messages();
    }
}


function logErrors($message = '', $file = '', $line = ''){
    error_log("[" . date('Y-m-d H:i:s') . "] Error: {$message} | File: {$file} | Line: {$line}\n============================\n", 3, ROOT . '/tmp/errors.log');
}

/**
 * Get the correct path for Vite assets based on the environment.
 *
 * @param string $path The relative path to the asset (e.g., 'main.js').
 * @return string The full URL or path to the asset.
 */
function vite_asset(string $path): string
{
    if (defined('APP_ENV') && APP_ENV === 'local') {
        return 'http://localhost:5174/' . ltrim($path, '/');
    }

    $manifest = vite_manifest();

    if (!isset($manifest[$path]['file'])) {
        return '/assets/' . ltrim($path, '/');
    }

    return '/assets/' . ltrim($manifest[$path]['file'], '/');
}

/**
 * Returns the URL of a file served directly from public/ (not built by Vite).
 * The version changes with the file, so browsers do not keep using an outdated cached copy.
 */
function public_asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = WWW . '/' . $path;

    return '/' . $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

/**
 * Returns the Vite build manifest.
 *
 * @return array<string, array<string, mixed>>
 */
function vite_manifest(): array
{
    static $manifest;

    if (is_array($manifest)) {
        return $manifest;
    }

    $manifestPath = WWW . '/assets/.vite/manifest.json';

    if (!is_file($manifestPath)) {
        return $manifest = [];
    }

    $decoded = json_decode((string) file_get_contents($manifestPath), true);

    return $manifest = is_array($decoded) ? $decoded : [];
}

/**
 * Renders the development client or production JS and CSS tags for a Vite entry.
 */
function vite_tags(string $entry): string
{
    static $devClientRendered = false;
    $isStylesheet = str_ends_with($entry, '.css');

    if (defined('APP_ENV') && APP_ENV === 'local') {
        $baseUrl = 'http://localhost:5174';

        if ($isStylesheet) {
            $href = $baseUrl . '/' . ltrim($entry, '/') . '?direct';

            return '<link rel="stylesheet" href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">';
        }

        $tags = [];

        if (!$devClientRendered) {
            $tags[] = '<script type="module" src="' . $baseUrl . '/@vite/client"></script>';
            $devClientRendered = true;
        }

        $tags[] = '<script type="module" src="' . $baseUrl . '/' . ltrim($entry, '/') . '"></script>';

        return implode(PHP_EOL, $tags);
    }

    $manifest = vite_manifest();
    $chunk = $manifest[$entry] ?? null;

    if (!is_array($chunk) || empty($chunk['file'])) {
        return '';
    }

    if ($isStylesheet) {
        $href = '/assets/' . ltrim((string) $chunk['file'], '/');

        return '<link rel="stylesheet" href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">';
    }

    $tags = [];

    foreach (($chunk['css'] ?? []) as $css) {
        $href = '/assets/' . ltrim((string) $css, '/');
        $tags[] = '<link rel="stylesheet" href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">';
    }

    $src = '/assets/' . ltrim((string) $chunk['file'], '/');
    $tags[] = '<script type="module" src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '"></script>';

    return implode(PHP_EOL, $tags);
}

/**
 * Render a component by its name with optional data.
 *
 * @param string $name The name of the component to render.
 * @param array $data Optional associative array of data to pass to the component.
 * @return string The rendered component as a string.
 */
function componet(string $name, array $data = []): string
{
    return (new \pronajem\libs\Component())->render($name, $data);
}


/**
 * Sanitize input data by trimming whitespace from string values in the array.
 *
 * @param array $data The input array to be sanitized.
 * @return array The sanitized array with trimmed string values.
 */
function sanitize(array $data): array {
    foreach ($data as $key => $value) {
        if (is_string($value)) {
            $data[$key] = trim($value);
        }
    }
    return $data;
}

function checkCsrfOrRedirect(string $token) : void
{
    if (empty($_POST['token']) || !\pronajem\libs\CSRF::checkCsrfToken($_POST['token'])) {
        flash('error', 'Něco se nepovedlo, zkuste to prosím znovu.', 'error');
        redirect();
    }
}


function config(string $key, mixed $default = null): mixed
{
    static $configs = [];

    $segments = explode('.', $key);
    $file = array_shift($segments);

    if (!isset($configs[$file])) {
        $path = __DIR__ . "/../../../../config/{$file}.php";

        if (!file_exists($path)) {
            return $default;
        }

        $configs[$file] = require $path;
    }

    $value = $configs[$file];

    foreach ($segments as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }

        $value = $value[$segment];
    }

    return $value;
}



