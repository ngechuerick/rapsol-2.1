<?php

/**
 * Builds the PHP 8.1 edition of the website.
 *
 *   php deploy/php81/sync.php
 *
 * WHY THIS EXISTS
 * The main project runs on Laravel 12, which needs PHP 8.2 or newer. The
 * live host is locked to PHP 8.1, so the same site is also assembled on top
 * of Laravel 10 (the last version that runs on 8.1) in deploy/php81/site.
 *
 * HOW IT WORKS
 * deploy/php81/site is a stock Laravel 10 project. This script copies the
 * website's own code into it (pages, controllers, emails, models, routes,
 * styles, images, tests) and then applies the handful of settings where
 * Laravel 10 is laid out differently. Nothing is edited by hand in there:
 * change the main project, run this again, and the PHP 8.1 edition follows.
 *
 * It is safe to run as often as you like.
 */

$root = dirname(__DIR__, 2);
$site = __DIR__ . '/site';

if (!is_file("$site/vendor/autoload.php")) {
    exit("deploy/php81/site has no vendor folder yet. Install its packages first.\n");
}

// ── helpers ─────────────────────────────────────────────────────────────

function files(string $base): Generator
{
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::LEAVES_ONLY
    );
    foreach ($it as $file) {
        if ($file->isFile()) {
            yield str_replace('\\', '/', substr($file->getPathname(), strlen($base) + 1)) => $file->getPathname();
        }
    }
}

function removeDir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($it as $item) {
        $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    rmdir($dir);
}

/** Replace $to with an exact copy of $from, skipping names in $skip. */
function mirror(string $from, string $to, array $skip = []): int
{
    removeDir($to);
    $n = 0;
    foreach (files($from) as $rel => $path) {
        if (in_array($rel, $skip, true) || in_array(explode('/', $rel)[0], $skip, true)) {
            continue;
        }
        $dest = "$to/$rel";
        if (!is_dir(dirname($dest))) {
            mkdir(dirname($dest), 0777, true);
        }
        copy($path, $dest);
        $n++;
    }

    return $n;
}

function copyFile(string $from, string $to): void
{
    if (!is_dir(dirname($to))) {
        mkdir(dirname($to), 0777, true);
    }
    copy($from, $to);
}

/**
 * Make one change to a stock Laravel 10 file. $marker is text that only
 * exists once the change is in, so running the script twice changes nothing.
 */
function patch(string $file, string $marker, string $find, string $replace): void
{
    $s = file_get_contents($file);
    if (str_contains($s, $marker)) {
        return;
    }
    if (substr_count($s, $find) !== 1) {
        exit("Cannot patch " . basename($file) . ": expected to find exactly once:\n  $find\n");
    }
    file_put_contents($file, str_replace($find, $replace, $s));
}

// ── 1. The website's own code ───────────────────────────────────────────

$copied = 0;

// Controllers. Laravel 10's base Controller.php is kept as it ships.
foreach (glob("$root/app/Http/Controllers/*.php") as $f) {
    if (basename($f) !== 'Controller.php') {
        copyFile($f, "$site/app/Http/Controllers/" . basename($f));
        $copied++;
    }
}

copyFile("$root/app/Http/Middleware/SecurityHeaders.php", "$site/app/Http/Middleware/SecurityHeaders.php");
copyFile("$root/app/Providers/AppServiceProvider.php", "$site/app/Providers/AppServiceProvider.php");
copyFile("$root/app/Models/Inquiry.php", "$site/app/Models/Inquiry.php");
copyFile("$root/app/Models/Subscriber.php", "$site/app/Models/Subscriber.php");
copyFile("$root/config/site.php", "$site/config/site.php");
copyFile("$root/routes/web.php", "$site/routes/web.php");

$copied += mirror("$root/app/Mail", "$site/app/Mail");
$copied += mirror("$root/app/Support", "$site/app/Support");
$copied += mirror("$root/resources/views", "$site/resources/views");
$copied += mirror("$root/resources/css", "$site/resources/css");
$copied += mirror("$root/resources/js", "$site/resources/js");

// Public files: everything except the front controller (Laravel 10 has its
// own) and the dev-server marker.
$keepIndex = file_get_contents("$site/public/index.php");
$copied += mirror("$root/public", "$site/public", ['index.php', 'hot', 'storage']);
file_put_contents("$site/public/index.php", $keepIndex);

// The two tables this site adds. Laravel 10's own migrations stay.
foreach (glob("$root/database/migrations/2026_*.php") as $f) {
    copyFile($f, "$site/database/migrations/" . basename($f));
    $copied++;
}

// Tests. Laravel 10's TestCase.php is kept as it ships.
foreach (glob("$site/tests/{Feature,Unit}/*Test.php", GLOB_BRACE) as $f) {
    unlink($f);
}
foreach (glob("$root/tests/Feature/*Test.php") as $f) {
    copyFile($f, "$site/tests/Feature/" . basename($f));
    $copied++;
}

@unlink("$site/resources/views/welcome.blade.php");

// ── 2. Where Laravel 10 differs ─────────────────────────────────────────

// Security headers on every response. (Laravel 12 registers this in
// bootstrap/app.php; Laravel 10 lists global middleware in the Kernel.)
patch(
    "$site/app/Http/Kernel.php",
    'SecurityHeaders::class',
    "        \\App\\Http\\Middleware\\TrustProxies::class,\n",
    "        \\App\\Http\\Middleware\\TrustProxies::class,\n        \\App\\Http\\Middleware\\SecurityHeaders::class,\n"
);

// Site name and time zone.
patch("$site/config/app.php", 'Rapsoltech', "'name' => env('APP_NAME', 'Laravel'),", "'name' => env('APP_NAME', 'Rapsoltech Integrated Solutions Limited'),");
patch("$site/config/app.php", 'APP_TIMEZONE', "'timezone' => 'UTC',", "'timezone' => env('APP_TIMEZONE', 'Africa/Nairobi'),");

// Mail: the site inbox, the sender, and the same MAIL_SCHEME setting the
// main project uses, so one .env works for both editions.
patch(
    "$site/config/mail.php",
    'contact_address',
    "    'default' => env('MAIL_MAILER', 'smtp'),",
    "    'contact_address' => env('CONTACT_EMAIL', 'inquiries@rapsoltechconsulting.co.ke'),\n\n    'default' => env('MAIL_MAILER', 'log'),"
);
patch(
    "$site/config/mail.php",
    "'scheme' => env('MAIL_SCHEME')",
    "            'encryption' => env('MAIL_ENCRYPTION', 'tls'),",
    "            'encryption' => env('MAIL_ENCRYPTION', 'tls'),\n            'scheme' => env('MAIL_SCHEME'),"
);
patch(
    "$site/config/mail.php",
    'info@rapsoltechconsulting.co.ke',
    "'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),",
    "'address' => env('MAIL_FROM_ADDRESS', 'info@rapsoltechconsulting.co.ke'),"
);
patch(
    "$site/config/mail.php",
    "env('APP_NAME', 'Rapsoltech",
    "'name' => env('MAIL_FROM_NAME', 'Example'),",
    "'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'Rapsoltech Integrated Solutions Limited')),"
);

// Cache: Laravel 12 calls the setting CACHE_STORE, Laravel 10 CACHE_DRIVER.
// Accept either.
patch(
    "$site/config/cache.php",
    'CACHE_STORE',
    "'default' => env('CACHE_DRIVER', 'file'),",
    "'default' => env('CACHE_STORE', env('CACHE_DRIVER', 'file')),"
);

// Tests run against an in-memory database and never send real mail.
patch(
    "$site/phpunit.xml",
    '<env name="CACHE_STORE"',
    "        <!-- <env name=\"DB_CONNECTION\" value=\"sqlite\"/> -->\n        <!-- <env name=\"DB_DATABASE\" value=\":memory:\"/> -->",
    "        <env name=\"DB_CONNECTION\" value=\"sqlite\"/>\n        <env name=\"DB_DATABASE\" value=\":memory:\"/>\n        <env name=\"CACHE_STORE\" value=\"array\"/>"
);

// A local .env so the edition can be run and tested on this computer. It
// borrows the app key from the main project and sends no real email.
if (!is_file("$site/.env")) {
    preg_match('/^APP_KEY=(.*)$/m', file_get_contents("$root/.env"), $m);
    file_put_contents("$site/.env", implode("\n", [
        'APP_NAME="Rapsoltech Integrated Solutions Limited"',
        'APP_ENV=local',
        'APP_KEY=' . trim($m[1] ?? ''),
        'APP_DEBUG=true',
        'APP_URL=http://localhost',
        'LOG_CHANNEL=stack',
        'DB_CONNECTION=sqlite',
        'SESSION_DRIVER=file',
        'CACHE_STORE=file',
        'QUEUE_CONNECTION=sync',
        'MAIL_MAILER=log',
        'CONTACT_EMAIL=inquiries@rapsoltechconsulting.co.ke',
        '',
    ]));
}

// The company name was once misspelled ("Intergrated ... ltd"). An edition
// built back then has the old spelling baked into these files, so correct it
// wherever it survives.
foreach (["$site/config/app.php", "$site/config/mail.php", "$site/.env"] as $file) {
    if (is_file($file)) {
        $s = file_get_contents($file);
        $fixed = str_replace(
            ['Rapsoltech Intergrated Solutions ltd', 'Intergrated'],
            ['Rapsoltech Integrated Solutions Limited', 'Integrated'],
            $s
        );
        if ($fixed !== $s) {
            file_put_contents($file, $fixed);
        }
    }
}

echo "PHP 8.1 edition updated: $copied files copied into deploy/php81/site\n";
