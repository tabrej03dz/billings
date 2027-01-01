<?php

$root = __DIR__;

$source = $root
    . '/resources/views/ad-register.blade.php';

$destination = $root
    . '/resources/views/frontend/partials/ad-registration-popup.blade.php';

if (!is_file($source)) {
    exit("Original ad-register.blade.php not found.\n");
}

if (is_file($destination)) {
    exit("Registration popup already extracted.\n");
}

$content = file_get_contents($source);

if ($content === false) {
    exit("Unable to read original file.\n");
}

preg_match(
    '~<style>.*?</style>~s',
    $content,
    $style
);

$start = strpos(
    $content,
    '{{-- REGISTRATION POPUP --}}'
);

$end = strrpos(
    $content,
    '@endsection'
);

if (
    empty($style[0]) ||
    $start === false ||
    $end === false ||
    $end <= $start
) {
    exit("Original registration code not found.\n");
}

$popup = substr(
    $content,
    $start,
    $end - $start
);

if (
    !str_contains($popup, 'id="registrationModal"') ||
    !str_contains($popup, 'id="popupRegistrationForm"') ||
    !str_contains($popup, 'register.verifyOtp') ||
    !str_contains($popup, 'register.sendOtp') ||
    !str_contains($popup, 'ad.register.complete')
) {
    exit("Registration validation failed.\n");
}

$directory = dirname($destination);

if (!is_dir($directory)) {
    if (!mkdir($directory, 0755, true)) {
        exit("Unable to create partial directory.\n");
    }
}

$backup = $root
    . '/storage/app/ad-register-backup-'
    . date('Ymd-His')
    . '.blade.php';

if (!copy($source, $backup)) {
    exit("Unable to backup original file.\n");
}

$result = file_put_contents(
    $destination,
    $style[0] . "\n\n" . $popup
);

if ($result === false) {
    exit("Unable to create registration popup partial.\n");
}

echo "Registration popup extracted successfully.\n";
echo "Backup: " . $backup . "\n";
echo "Partial: " . $destination . "\n";