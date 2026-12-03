<?php

/**
 * Builds the cPanel upload files for the PHP 8.1 edition of the website.
 *
 *   npm run build
 *   php deploy/php81/sync.php
 *   php deploy/php81/build-package.php
 *
 * Output lands in deploy/out-php81/, with the same three files and the same
 * meaning as the main package in deploy/out/:
 *
 *   1-rapsoltech-app.zip   Extract in your cPanel HOME folder, next to
 *                          public_html. It unpacks into "rapsoltech".
 *   2-public_html.zip      Extract INSIDE public_html.
 *   3-database.sql         Import in phpMyAdmin (only needed once).
 *
 * The production .env is made exactly as for the main package: from the
 * project's .env.example, plus the app key and, when your local .env is set
 * up for SMTP, the mail settings.
 */

$root = dirname(__DIR__, 2);          // the main project
$site = __DIR__ . '/site';            // the Laravel 10 edition
$out  = $root . '/deploy/out-php81';
$appFolder = 'rapsoltech';

if (!is_file("$site/public/build/manifest.json")) {
    exit("The PHP 8.1 edition has no built assets. Run `npm run build`, then `php deploy/php81/sync.php`.\n");
}
if (!is_file("$site/app/Support/Site.php")) {
    exit("The PHP 8.1 edition is not synced. Run `php deploy/php81/sync.php` first.\n");
}

if (!is_dir($out)) {
    mkdir($out, 0777, true);
}

// ── Production .env (same recipe as deploy/build-package.php) ───────────
$local = [];
foreach (file("$root/.env", FILE_IGNORE_NEW_LINES) as $line) {
    if (preg_match('/^([A-Z0-9_]+)=(.*)$/', $line, $m)) {
        $local[$m[1]] = $m[2];
    }
}
if (empty($local['APP_KEY'])) {
    exit("Your local .env has no APP_KEY.\n");
}

$carry = ['APP_KEY', 'GOOGLE_ANALYTICS_ID'];
$localHasSmtp = ($local['MAIL_MAILER'] ?? '') === 'smtp';
if ($localHasSmtp) {
    array_push($carry, 'MAIL_SCHEME', 'MAIL_HOST', 'MAIL_PORT', 'MAIL_USERNAME', 'MAIL_PASSWORD', 'MAIL_FROM_ADDRESS');
}

$env = [];
foreach (file("$root/.env.example", FILE_IGNORE_NEW_LINES) as $line) {
    if (preg_match('/^([A-Z0-9_]+)=/', $line, $m) && in_array($m[1], $carry, true) && isset($local[$m[1]])) {
        $line = $m[1] . '=' . $local[$m[1]];
    }
    $env[] = $line;
}
$envContents = implode("\n", $env) . "\n";

// ── What stays off the server ───────────────────────────────────────────
$skipTop = ['node_modules', 'public', 'tests', '.git', '.vscode', '.idea', '.env', 'phpunit.xml',
    '.phpunit.result.cache', '.phpunit.cache', 'package.json', 'vite.config.js'];

$skip = function (string $rel) use ($skipTop): bool {
    if (in_array(explode('/', $rel)[0], $skipTop, true)) {
        return true;
    }
    foreach ([
        '#(^|/)\.git/#',
        '#^vendor/laravel/pint/builds/#',
        '#^vendor/mockery/mockery/tools/#',
        '#^storage/logs/.+\.log$#',
        '#^storage/framework/(sessions|views|testing|cache/data)/(?!\.gitignore$).+#',
        '#^storage/app/(?!\.gitignore$|public/\.gitignore$).+#',
        '#^bootstrap/cache/.+\.php$#',
        '#^database/.+\.sqlite(-journal)?$#',
    ] as $pattern) {
        if (preg_match($pattern, $rel)) {
            return true;
        }
    }

    return false;
};

$files = function (string $base) {
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::LEAVES_ONLY
    );
    foreach ($it as $file) {
        if ($file->isFile()) {
            yield str_replace('\\', '/', substr($file->getPathname(), strlen($base) + 1)) => $file->getPathname();
        }
    }
};

// ── 1. The application ──────────────────────────────────────────────────
$appZip = "$out/1-rapsoltech-app.zip";
@unlink($appZip);
$zip = new ZipArchive();
$zip->open($appZip, ZipArchive::CREATE) === true or exit("Cannot write $appZip\n");

$count = 0;
foreach ($files($site) as $rel => $path) {
    if ($skip($rel)) {
        continue;
    }
    $zip->addFile($path, "$appFolder/$rel");
    $count++;
}
foreach (['storage/logs', 'storage/framework/sessions', 'storage/framework/views', 'storage/framework/cache/data',
    'storage/app', 'storage/app/public', 'bootstrap/cache'] as $dir) {
    $zip->addEmptyDir("$appFolder/$dir");
}
$zip->addFromString("$appFolder/.env", $envContents);
$zip->close();
echo "1-rapsoltech-app.zip   $count files, " . round(filesize($appZip) / 1048576, 1) . " MB\n";

// ── 2. public_html ──────────────────────────────────────────────────────
// Laravel 10's front controller, pointed at the application folder beside
// public_html and told that THIS folder is the public one.
$index = <<<PHP
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// The application lives outside the web root, next to this folder.
\$appRoot = __DIR__ . '/../$appFolder';

if (file_exists(\$maintenance = \$appRoot . '/storage/framework/maintenance.php')) {
    require \$maintenance;
}

require \$appRoot . '/vendor/autoload.php';

\$app = require_once \$appRoot . '/bootstrap/app.php';

\$app->usePublicPath(__DIR__);

\$kernel = \$app->make(Kernel::class);

\$response = \$kernel->handle(
    \$request = Request::capture()
)->send();

\$kernel->terminate(\$request, \$response);

PHP;

$pubZip = "$out/2-public_html.zip";
@unlink($pubZip);
$zip = new ZipArchive();
$zip->open($pubZip, ZipArchive::CREATE) === true or exit("Cannot write $pubZip\n");

$count = 0;
foreach ($files("$site/public") as $rel => $path) {
    if ($rel === 'hot' || $rel === 'index.php' || str_starts_with($rel, 'storage/') || $rel === 'images/logos/westkate.svg') {
        continue;
    }
    $zip->addFile($path, $rel);
    $count++;
}
$zip->addFromString('index.php', $index);
$zip->close();
echo "2-public_html.zip      " . ($count + 1) . " files, " . round(filesize($pubZip) / 1048576, 1) . " MB\n";

copy("$root/deploy/database.sql", "$out/3-database.sql");
echo "3-database.sql         copied\n";

echo $localHasSmtp
    ? "Mail settings were copied from your local .env.\n"
    : "Your local .env is not set to SMTP, so MAIL_PASSWORD is blank in the packaged .env.\n";
