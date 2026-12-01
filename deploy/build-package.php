<?php

/**
 * Builds the two zip files that go onto cPanel.
 *
 *   php deploy/build-package.php
 *
 * Run `npm run build` first. Output lands in deploy/out/:
 *
 *   1-rapsoltech-app.zip   The application. Extract in your cPanel HOME
 *                          folder (next to public_html, NOT inside it). It
 *                          unpacks into a folder called "rapsoltech".
 *   2-public_html.zip      The public files. Extract INSIDE public_html.
 *
 * Keeping the application outside public_html is what stops visitors from
 * being able to download .env, the logs or uploaded CVs.
 *
 * The app zip carries a production ".env" made from .env.example plus the
 * APP_KEY of your local .env. Mail settings are copied from your local .env
 * only when it is set up for SMTP; otherwise fill them in on the server.
 */

$root = dirname(__DIR__);
$out  = __DIR__ . '/out';
$appFolder = 'rapsoltech';

if (!is_file("$root/public/build/manifest.json")) {
    exit("public/build is missing. Run `npm run build` first.\n");
}

if (!is_dir($out)) {
    mkdir($out, 0777, true);
}

// ── Production .env ─────────────────────────────────────────────────────
$local = [];
foreach (file("$root/.env", FILE_IGNORE_NEW_LINES) as $line) {
    if (preg_match('/^([A-Z0-9_]+)=(.*)$/', $line, $m)) {
        $local[$m[1]] = $m[2];
    }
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

if (empty($local['APP_KEY'])) {
    exit("Your local .env has no APP_KEY. Run `php artisan key:generate` first.\n");
}

// ── What stays off the server ───────────────────────────────────────────
$skipTop = ['node_modules', 'public', 'tests', 'deploy', '.git', '.vscode', '.idea', '.env', 'phpunit.xml',
    '.phpunit.result.cache', 'package-lock.json', 'pnpm-lock.yaml', 'pnpm-workspace.yaml'];

$skip = function (string $rel) use ($skipTop): bool {
    $top = explode('/', $rel)[0];
    if (in_array($top, $skipTop, true)) {
        return true;
    }

    // Runtime leftovers: logs, sessions, compiled views, cached config,
    // local database, CVs uploaded while testing.
    foreach ([
        // Packages here were installed from source, so each carries its
        // whole git history (hundreds of MB). None of it is needed to run.
        '#(^|/)\.git/#',
        '#^vendor/laravel/pint/builds/#',
        '#^vendor/mockery/mockery/tools/#',
        '#^storage/logs/.+\.log$#',
        '#^storage/framework/(sessions|views|testing|cache/data)/(?!\.gitignore$).+#',
        '#^storage/app/private/(?!\.gitignore$).+#',
        '#^storage/app/public/(?!\.gitignore$).+#',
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
foreach ($files($root) as $rel => $path) {
    if ($skip($rel)) {
        continue;
    }
    $zip->addFile($path, "$appFolder/$rel");
    $count++;
}

// Folders Laravel writes to must exist even though their contents were skipped.
foreach (['storage/logs', 'storage/framework/sessions', 'storage/framework/views', 'storage/framework/cache/data',
    'storage/app/private', 'storage/app/public', 'bootstrap/cache'] as $dir) {
    $zip->addEmptyDir("$appFolder/$dir");
}

$zip->addFromString("$appFolder/.env", $envContents);
$zip->close();
echo "1-rapsoltech-app.zip   $count files, " . round(filesize($appZip) / 1048576, 1) . " MB\n";

// ── 2. public_html ──────────────────────────────────────────────────────
// Same as public/, except index.php, which has to find the application in
// its folder next to public_html and tell Laravel that THIS folder is the
// public one (so it can find build/manifest.json).
$index = <<<PHP
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// The application lives outside the web root, next to this folder.
\$appRoot = __DIR__ . '/../$appFolder';

if (file_exists(\$maintenance = \$appRoot . '/storage/framework/maintenance.php')) {
    require \$maintenance;
}

require \$appRoot . '/vendor/autoload.php';

/** @var Application \$app */
\$app = require_once \$appRoot . '/bootstrap/app.php';

\$app->usePublicPath(__DIR__);

\$app->handleRequest(Request::capture());

PHP;

$pubZip = "$out/2-public_html.zip";
@unlink($pubZip);
$zip = new ZipArchive();
$zip->open($pubZip, ZipArchive::CREATE) === true or exit("Cannot write $pubZip\n");

$count = 0;
foreach ($files("$root/public") as $rel => $path) {
    // "hot" only exists while `npm run dev` is running and would point the
    // live site at your computer. "storage" is a local symlink.
    if ($rel === 'hot' || $rel === 'index.php' || str_starts_with($rel, 'storage/') || $rel === 'images/logos/westkate.svg') {
        continue;
    }
    $zip->addFile($path, $rel);
    $count++;
}
$zip->addFromString('index.php', $index);
$zip->close();
echo "2-public_html.zip      " . ($count + 1) . " files, " . round(filesize($pubZip) / 1048576, 1) . " MB\n";

echo $localHasSmtp
    ? "Mail settings were copied from your local .env.\n"
    : "Your local .env is not set to SMTP, so MAIL_PASSWORD is blank in the packaged .env. Fill it in on the server.\n";
