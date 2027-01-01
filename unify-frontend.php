<?php

declare(strict_types=1);

$root = __DIR__;

$welcomePath = $root . '/resources/views/welcome.blade.php';

$routesPath = $root . '/routes/web.php';

$masterPath = $root . '/resources/views/frontend/master.blade.php';

$staticRoutePath = $root . '/routes/frontend-static.php';

if (!is_file($root . '/artisan')) {
    exit("ERROR: Script Laravel project ke root mein rakhein.\n");
}

if (!is_file($masterPath)) {
    exit("ERROR: Pehle frontend/master.blade.php banayein.\n");
}

if (!is_file($staticRoutePath)) {
    exit("ERROR: Pehle routes/frontend-static.php banayein.\n");
}

if (!is_file($welcomePath) || !is_file($routesPath)) {
    exit("ERROR: Required files nahi mili.\n");
}

function readSource(string $path): string
{
    $content = file_get_contents($path);

    if ($content === false) {
        throw new RuntimeException(
            "Cannot read: " . $path
        );
    }

    return $content;
}

function createDirectory(string $path): void
{
    if (!is_dir($path)) {

        if (!mkdir($path, 0755, true)) {

            throw new RuntimeException(
                "Cannot create directory: " . $path
            );
        }
    }
}

function writeSource(string $path, string $content): void
{
    createDirectory(dirname($path));

    if (file_put_contents($path, $content) === false) {

        throw new RuntimeException(
            "Cannot write: " . $path
        );
    }
}

function section(string $name, string $content): string
{
    return
        "@section('" . $name . "')\n"
        . "@verbatim\n"
        . $content
        . "\n@endverbatim\n"
        . "@endsection\n\n";
}

function valueSection(string $name, string $value): string
{
    return
        "@section("
        . var_export($name, true)
        . ", "
        . var_export($value, true)
        . ")\n";
}

function backupSource(
    string $source,
    string $root,
    string $backupRoot
): void {

    $relative = substr(
        $source,
        strlen($root) + 1
    );

    $destination = $backupRoot . '/' . $relative;

    createDirectory(dirname($destination));

    if (!copy($source, $destination)) {

        throw new RuntimeException(
            "Cannot backup: " . $source
        );
    }
}

try {

    $welcome = readSource($welcomePath);

    if (str_contains($welcome, "@extends('frontend.master')")) {

        exit(
            "Homepage already converted hai. "
            . "Migration dobara run na karein.\n"
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Convert original homepage
    |--------------------------------------------------------------------------
    */

    $homePattern =
        '~\A\s*@verbatim\s*'
        . '<!DOCTYPE html>\s*'
        . '<html lang="([^"]+)">\s*'
        . '<head>(.*?)</head>\s*'
        . '<body>(.*?)'
        . '<header>.*?</header>'
        . '(.*?)'
        . '<footer>.*?</footer>'
        . '(.*?)'
        . '</body>\s*</html>\s*'
        . '@endverbatim\s*\z~is';

    if (preg_match($homePattern, $welcome, $home) !== 1) {

        throw new RuntimeException(
            'Homepage ka original format match nahi hua. '
            . 'Koi file change nahi ki gayi.'
        );
    }

    $newWelcome =
        "@extends('frontend.master')\n\n"
        . valueSection('mode', 'home')
        . valueSection('lang', $home[1])
        . "\n"
        . section('head', $home[2])
        . section('before_header', $home[3])
        . section('content', $home[4])
        . section('scripts', $home[5]);

    $generatedFiles = [
        $welcomePath => $newWelcome
    ];

    $staticOriginals = [];

    /*
    |--------------------------------------------------------------------------
    | Convert HTML pages to Blade pages
    |--------------------------------------------------------------------------
    */

    $groups = [
        'blog',
        'tools',
        'billing-software'
    ];

    $staticPattern =
        '~\A\s*<!DOCTYPE html>\s*'
        . '<html lang="([^"]+)">\s*'
        . '<head>(.*?)</head>\s*'
        . '<body([^>]*)>'
        . '(.*?)'
        . '<header\b[^>]*>.*?</header>'
        . '(.*?)'
        . '<footer\b[^>]*>.*?</footer>'
        . '(.*?)'
        . '</body>\s*</html>\s*\z~is';

    foreach ($groups as $group) {

        $directory = $root . '/public/' . $group;

        if (!is_dir($directory)) {

            throw new RuntimeException(
                "Missing directory: " . $directory
            );
        }

        $files = glob($directory . '/*.html');

        if ($files === false || count($files) === 0) {

            throw new RuntimeException(
                "No HTML files found: " . $directory
            );
        }

        foreach ($files as $source) {

            $html = readSource($source);

            if (
                preg_match(
                    $staticPattern,
                    $html,
                    $matches
                ) !== 1
            ) {

                throw new RuntimeException(
                    "HTML format match nahi hua: "
                    . $source
                );
            }

            $slug = pathinfo(
                $source,
                PATHINFO_FILENAME
            );

            if (!preg_match('/^[a-z0-9-]+$/', $slug)) {

                throw new RuntimeException(
                    "Invalid page name: " . $slug
                );
            }

            $destination =
                $root
                . '/resources/views/frontend/static/'
                . $group
                . '/'
                . $slug
                . '.blade.php';

            if (is_file($destination)) {

                throw new RuntimeException(
                    "Destination already exists: "
                    . $destination
                );
            }

            $blade =
                "@extends('frontend.master')\n\n"
                . valueSection('mode', 'static')
                . valueSection('lang', $matches[1])
                . valueSection(
                    'body_attributes',
                    trim($matches[3])
                )
                . "\n"
                . section('head', $matches[2])
                . section('before_header', $matches[4])
                . section('content', $matches[5])
                . section('scripts', $matches[6]);

            $generatedFiles[$destination] = $blade;

            $staticOriginals[] = $source;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Register static frontend routes
    |--------------------------------------------------------------------------
    */

    $routes = readSource($routesPath);

    $require =
        "require __DIR__.'/frontend-static.php';";

    if (!str_contains($routes, $require)) {

        $routes = rtrim($routes)
            . "\n\n"
            . $require
            . "\n";
    }

    $generatedFiles[$routesPath] = $routes;

    /*
    |--------------------------------------------------------------------------
    | Backup originals before changing files
    |--------------------------------------------------------------------------
    */

    $backupRoot =
        $root
        . '/storage/app/frontend-layout-backup-'
        . date('Ymd-His');

    backupSource(
        $welcomePath,
        $root,
        $backupRoot
    );

    backupSource(
        $routesPath,
        $root,
        $backupRoot
    );

    foreach ($staticOriginals as $source) {

        backupSource(
            $source,
            $root,
            $backupRoot
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Write new Blade files
    |--------------------------------------------------------------------------
    */

    foreach ($generatedFiles as $destination => $content) {

        writeSource($destination, $content);

        echo "UPDATED: "
            . substr(
                $destination,
                strlen($root) + 1
            )
            . PHP_EOL;
    }

    /*
    |--------------------------------------------------------------------------
    | Remove original public HTML files
    |--------------------------------------------------------------------------
    |
    | Existing HTML files directly public server se open hote hain.
    | Unko remove karne ke baad Laravel common layout render karega.
    |
    | Original files storage/app backup mein safe hain.
    |
    */

    foreach ($staticOriginals as $source) {

        if (!unlink($source)) {

            throw new RuntimeException(
                "Cannot remove old static HTML: "
                . $source
            );
        }
    }

    echo PHP_EOL;
    echo "FRONTEND MIGRATION SUCCESSFUL" . PHP_EOL;

    echo "Static pages converted: "
        . count($staticOriginals)
        . PHP_EOL;

    echo "Backup folder: "
        . $backupRoot
        . PHP_EOL;

    echo PHP_EOL;

    echo "Ab php artisan optimize:clear run karein."
        . PHP_EOL;

} catch (Throwable $e) {

    echo PHP_EOL;

    echo "ERROR: "
        . $e->getMessage()
        . PHP_EOL;

    echo "Agar writing start ho chuki thi, "
        . "storage/app ka backup check karein."
        . PHP_EOL;

    exit(1);
}