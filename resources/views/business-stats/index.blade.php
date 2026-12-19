<x-layouts.app :title="__('Business Stats')">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-900">
        <header class="border-b border-slate-200 p-5 dark:border-neutral-700">
            <h1 id="business-stats-heading" class="text-xl font-bold text-slate-900 dark:text-white">
                Business Stats
            </h1>

            <p class="mt-1 text-sm text-slate-500 dark:text-neutral-400">
                {{ number_format($businesses->total()) }} businesses · All-time totals
            </p>

            @if(session('success'))
                <p role="status" class="mt-3 text-sm text-emerald-700 dark:text-emerald-400">
                    {{ session('success') }}
                </p>
            @endif
        </header>

        <div class="overflow-x-auto">
            <table aria-labelledby="business-stats-heading" class="min-w-full divide-y divide-slate-200 text-sm dark:divide-neutral-700">
                <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500 dark:bg-neutral-800 dark:text-neutral-400">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-left">Business</th>
                        <th scope="col" class="px-5 py-3 text-right">Invoices</th>

                        <th scope="col" class="px-5 py-3 text-right">Quotations</th>

                        <th scope="col" class="px-5 py-3 text-right">Proforma</th>
                        <th scope="col" class="px-5 py-3 text-right">Items</th>
                        <th scope="col" class="px-5 py-3 text-right">Saved Clients</th>
                        <th scope="col" class="px-5 py-3 text-left">Last Active</th>
                        <th scope="col" class="px-5 py-3 text-left">Login As</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-slate-700 dark:divide-neutral-800 dark:text-neutral-200">
                    @forelse($businesses as $business)
                        @php
                            $loginUser = $business->loginUsers->first();
                            $lastActive = $business->last_active_at;
                        @endphp

                        <tr class="hover:bg-slate-50 dark:hover:bg-neutral-800/60">
                            <th scope="row" class="px-5 py-4 text-left font-semibold">
                                {{ $business->name }}
                                <span class="block text-xs font-normal text-slate-500 dark:text-neutral-400">
                                    ID {{ $business->id }}
                                </span>
                            </th>

                            <td class="px-5 py-4 text-right tabular-nums">
                                {{ number_format((int) $business->invoices_count) }}
                            </td>

                            <td class="px-5 py-4 text-right tabular-nums">
                                {{ number_format((int) $business->quotations_count) }}
                            </td>

                            <td class="px-5 py-4 text-right tabular-nums">
                                {{ number_format((int) $business->proformas_count) }}
                            </td>
                            <td class="px-5 py-4 text-right tabular-nums">
                                {{ number_format((int) $business->items_count) }}
                            </td>
                            <td class="px-5 py-4 text-right tabular-nums">
                                {{ number_format((int) $business->clients_count) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if($lastActive)
                                    <time datetime="{{ $lastActive->toIso8601String() }}">
                                        {{ $lastActive->format('d M Y, h:i A') }}
                                    </time>
                                    <span class="block text-xs text-slate-500 dark:text-neutral-400">
                                        {{ $lastActive->diffForHumans() }}
                                    </span>
                                @else
                                    <span class="text-slate-500 dark:text-neutral-400">
                                        No activity recorded
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if($loginUser)
                                    <form method="POST"
                                        action="{{ route('business-stats.login-as', [
                                            'selectedBusiness' => $business->id,
                                            'user' => $loginUser->id,
                                        ]) }}"
                                        onsubmit="return confirm('Log in as this business user?');">
                                        @csrf

                                        <button type="submit"
                                                class="whitespace-nowrap rounded-lg bg-indigo-600 px-3 py-1.5 font-semibold text-white hover:bg-indigo-700">
                                            Login As
                                        </button>

                                        <span class="mt-1 block text-xs text-slate-500 dark:text-neutral-400">
                                            {{ $loginUser->name }}
                                        </span>
                                    </form>
                                @else
                                    <span class="text-slate-500 dark:text-neutral-400">
                                        No eligible linked user
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-slate-500 dark:text-neutral-400">
                                No businesses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($businesses->hasPages())
            <div class="border-t border-slate-200 px-5 py-4 dark:border-neutral-700">
                {{ $businesses->links() }}
            </div>
        @endif
    </section>
</x-layouts.app>