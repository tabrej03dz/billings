<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class SystemLogController extends Controller
{
    private const MAX_PREVIEW_BYTES = 1024 * 1024;
    private const MAX_PREVIEW_LINES = 5000;
    private const LOG_NAME = '/\A[A-Za-z0-9][A-Za-z0-9._-]*\.log\z/';

    public function index(Request $request)
    {
        abort_if($request->session()->has('impersonator_id'), 403);

        $files = [];
        foreach (glob(storage_path('logs/*.log')) ?: [] as $path) {
            $name = basename($path);

            if (preg_match(self::LOG_NAME, $name) && is_file($path) && !is_link($path)) {
                $files[] = $name;
            }
        }

        $file = $request->query('file', $files[0] ?? null);
        abort_if($file !== null && !in_array($file, $files, true), 404);

        $q = $request->query('q', '');
        $search = is_string($q) ? mb_substr(trim($q), 0, 200) : '';

        $size = $request->query('per_page', '10');
        $perPage = in_array($size, ['10', '25', '50', '100'], true) ? (int) $size : 10;

        $lines = [];
        $partial = false;

        if ($file !== null) {
            [$lines, $partial] = $this->preview($file);
        }

        if ($search !== '') {
            $lines = array_filter($lines, fn (array $row) =>
                mb_stripos($row['content'], $search) !== false
                || mb_stripos($row['timestamp'] ?? '', $search) !== false
            );
        }

        $lines = array_reverse($lines, true);
        $total = count($lines);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(LengthAwarePaginator::resolveCurrentPage(), $lastPage);

        $rows = new LengthAwarePaginator(
            array_slice($lines, ($page - 1) * $perPage, $perPage, true),
            $total,
            $perPage,
            $page,
            [
                'path' => route('system-logs.index'),
                'query' => ['file' => $file, 'q' => $search, 'per_page' => $perPage],
            ],
        );

        return response()
            ->view('system-logs.index', compact('files', 'file', 'search', 'perPage', 'rows', 'partial'))
            ->header('Cache-Control', 'private, no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function download(Request $request, string $file)
    {
        abort_if($request->session()->has('impersonator_id'), 403);

        $stream = $this->openLog($file, 'rb');

        return response()->streamDownload(function () use ($stream) {
            try {
                fpassthru($stream);
            } finally {
                fclose($stream);
            }
        }, $file, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function clear(Request $request, string $file)
    {
        abort_if($request->session()->has('impersonator_id'), 403);
        abort_unless($request->boolean('confirm_clear'), 422, 'Confirm before clearing the log.');

        $stream = $this->openLog($file, 'r+b');

        try {
            abort_unless(flock($stream, LOCK_EX | LOCK_NB), 409, 'Log is busy. Try again.');
            abort_unless(ftruncate($stream, 0), 500, 'Could not clear the log.');
        } finally {
            fclose($stream);
        }

        return redirect()->route('system-logs.index', ['file' => $file])
            ->with('system_log_status', "Cleared {$file}.");
    }

    private function preview(string $file): array
    {
        $stream = $this->openLog($file, 'rb');

        try {
            $stats = fstat($stream);
            abort_if($stats === false, 500, 'Could not read the log size.');

            $offset = max(0, $stats['size'] - self::MAX_PREVIEW_BYTES);
            // Include the previous byte to check whether the preview starts mid-line.
            $start = max(0, $offset - 1);

            abort_unless(fseek($stream, $start) === 0, 500, 'Could not seek in the log.');
            $data = stream_get_contents($stream, $stats['size'] - $start);
            abort_if($data === false, 500, 'Could not read the log.');
        } finally {
            fclose($stream);
        }

        if ($offset > 0) {
            $firstNewline = strpos($data, "\n");
            $data = $firstNewline === false ? '' : substr($data, $firstNewline + 1);
        }

        $lines = $data === '' ? [] : explode("\n", $data);

        if (str_ends_with($data, "\n")) {
            array_pop($lines);
        }

        $skipped = max(0, count($lines) - self::MAX_PREVIEW_LINES);
        $numberedLines = [];
        $timestamp = null;

        // Carry the entry timestamp to its stack trace and other continuation lines.
        foreach ($lines as $index => $line) {
            $content = rtrim($line, "\r");

            if (preg_match('/^\[(\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:?\d{2})?)\]/', $content, $matches)) {
                $timestamp = $matches[1];
            }

            if ($index >= $skipped) {
                $numberedLines[$index + 1] = [
                    'timestamp' => $timestamp,
                    'content' => $content,
                ];
            }
        }

        return [$numberedLines, $offset > 0 || $skipped > 0];
    }

    private function openLog(string $file, string $mode)
    {
        abort_unless(preg_match(self::LOG_NAME, $file), 404);

        $path = storage_path('logs/'.$file);
        clearstatcache(true, $path);
        abort_if(is_link($path) || !is_file($path), 404);

        // These modes open an existing file without creating or truncating it.
        $stream = @fopen($path, $mode);
        abort_if($stream === false, 403, 'The web server cannot access this log.');

        clearstatcache(true, $path);
        $entry = @lstat($path);
        $opened = fstat($stream);

        if ($entry === false || $opened === false
            || ($entry['mode'] & 0170000) !== 0100000
            || $entry['nlink'] !== 1
            || $entry['ino'] !== $opened['ino']
            || $entry['dev'] !== $opened['dev']) {
            fclose($stream);
            abort(404);
        }

        return $stream;
    }
}