<x-layouts.app title="System Logs">
    <div class="space-y-5">
        <h1 class="text-2xl font-semibold">System Logs</h1>

        @if (session('system_log_status'))
            <p role="status" class="rounded-lg bg-emerald-50 p-3 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200">
                {{ session('system_log_status') }}
            </p>
        @endif

        <div class="grid gap-4 lg:grid-cols-[14rem_minmax(0,1fr)]">
            <aside class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                <h2 class="mb-2 font-semibold">Log files</h2>

                <nav aria-label="Log files" class="max-h-96 space-y-1 overflow-y-auto">
                    @forelse ($files as $name)
                        <a href="{{ route('system-logs.index', ['file' => $name, 'per_page' => $perPage]) }}"
                            @if ($name === $file) aria-current="page" @endif
                            @class([
                                'block rounded px-3 py-2 text-sm break-all hover:bg-zinc-100 dark:hover:bg-zinc-800',
                                'bg-blue-50 font-semibold text-blue-700 dark:bg-blue-950 dark:text-blue-200' => $name === $file,
                            ])>
                            {{ $name }}
                        </a>
                    @empty
                        <p class="text-sm text-zinc-500">No .log files in storage/logs.</p>
                    @endforelse
                </nav>
            </aside>

            @if ($file !== null)
                <section class="min-w-0 space-y-4 rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="break-all font-semibold">{{ $file }}</h2>

                        <a class="text-sm font-medium text-blue-600 underline dark:text-blue-400"
                            href="{{ route('system-logs.download', ['file' => $file]) }}">
                            Download full log
                        </a>
                    </div>

                    <form action="{{ route('system-logs.index') }}" method="GET"
                        class="flex flex-wrap items-end gap-3">
                        <input type="hidden" name="file" value="{{ $file }}">

                        <label class="grid gap-1 text-sm">
                            Rows per page
                            <select name="per_page"
                                class="rounded border border-zinc-300 px-2 py-2 dark:border-zinc-700 dark:bg-zinc-900">
                                @foreach ([10, 25, 50, 100] as $size)
                                    <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="grid flex-1 gap-1 text-sm">
                            Search
                            <input type="search" name="q" value="{{ $search }}" maxlength="200"
                                class="min-w-0 rounded border border-zinc-300 px-3 py-2 dark:border-zinc-700 dark:bg-zinc-900">
                        </label>

                        <button class="rounded bg-blue-700 px-4 py-2 text-sm font-medium text-white" type="submit">
                            Apply
                        </button>
                    </form>

                    @if ($partial)
                        <p class="text-sm text-zinc-600 dark:text-zinc-300">
                            Search covers up to 5,000 recent lines within the last 1 MiB.
                            Download the full log to inspect older entries.
                        </p>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-zinc-200 dark:border-zinc-700">
                                <tr>
                                    <th scope="col" class="w-28 px-3 py-2">{{ $partial ? 'Preview line' : 'Line number' }}</th>
                                    <th scope="col" class="whitespace-nowrap px-3 py-2">Date &amp; Time</th>
                                    <th scope="col" class="px-3 py-2">Content</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                                @forelse ($rows as $number => $row)
                                    <tr class="odd:bg-zinc-50 dark:odd:bg-zinc-900">
                                        <td class="px-3 py-2 align-top tabular-nums">{{ $number }}</td>
                                        <td class="whitespace-nowrap px-3 py-2 align-top tabular-nums">
                                            {{ $row['timestamp'] ?? '—' }}
                                        </td>
                                        <td class="whitespace-pre-wrap break-all px-3 py-2 font-mono">{{ $row['content'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-3 py-4">
                                            {{ $search === '' ? 'No lines to display.' : 'No matching lines.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($rows->hasPages())
                        {{ $rows->links() }}
                    @endif

                    <form action="{{ route('system-logs.clear', ['file' => $file]) }}" method="POST"
                        class="flex flex-wrap items-center gap-3 border-t border-zinc-200 pt-4 dark:border-zinc-700">
                        @csrf

                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="confirm_clear" value="1" required>
                            Permanently empty this log
                        </label>

                        <button type="submit" class="rounded border border-red-600 px-3 py-2 text-sm font-medium text-red-700 dark:text-red-300">
                            Clear selected log
                        </button>
                    </form>
                </section>
            @endif
        </div>
    </div>
</x-layouts.app>