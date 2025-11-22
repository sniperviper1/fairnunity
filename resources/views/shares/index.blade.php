<x-layouts.app :title="'Shares Dashboard'">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-4">

        {{-- Page Header --}}
        <div class="mb-2">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-neutral-100">Shares Dashboard</h2>
            <p class="text-gray-600 dark:text-neutral-400 text-sm">View all shares and member activities</p>
        </div>

        {{-- Top Statistics Cards --}}
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            {{-- Total Shares Value --}}
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-600 dark:text-neutral-400 text-sm font-medium">Total Shares Value</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">GHS {{ number_format($totalSharesValue, 2) }}</p>
                    </div>
                    <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 p-3 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Total Shareholders --}}
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-600 dark:text-neutral-400 text-sm font-medium">Total Shareholders</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">{{ number_format($totalShareholders) }}</p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-300 p-3 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Active Shareholders --}}
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-600 dark:text-neutral-400 text-sm font-medium">Active Shareholders</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">{{ number_format($activeShareholders) }}</p>
                    </div>
                    <div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-300 p-3 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Credit Shares Form --}}
        <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-neutral-100 mb-3">Credit Shares</h3>

            <form action="{{ route('increase.shares') }}" method="POST" class="flex flex-col gap-3">
                @csrf
                <div>
                    <label class="text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">Member</label>
                    <select name="account_number_id" class="form-select rounded-lg border-neutral-300 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100 w-full" required>
                        <option value="">Select Member</option>
                        @foreach($members as $m)
                            @if($m->sharesAccount)
                                <option value="{{ $m->sharesAccount->id }}">
                                    {{ $m->first_name }} {{ $m->last_name }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">Amount (GHS)</label>
                    <input type="number" name="amount" min="1" class="form-input rounded-lg border-neutral-300 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100 w-full" required>
                </div>

                <button type="submit" class="bg-blue-600 dark:bg-blue-500 text-white dark:text-neutral-100 py-2 rounded-lg font-semibold hover:bg-blue-700 dark:hover:bg-blue-400 transition-colors"  onclick="this.disabled=true; this.form.submit();">
                    Increase Shares
                </button>
            </form>
        </div>

        {{-- Shares Table --}}
        <div class="relative flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900">
            <div class="p-4 border-b border-neutral-200 dark:border-neutral-700 flex justify-between items-center">
                <div>
                    <h2 class="text-gray-900 dark:text-neutral-100 text-lg font-semibold">Shares Accounts</h2>
                    <p class="text-gray-600 dark:text-neutral-400 text-sm">Recent share balances and transactions</p>
                </div>
                <div>
                    <select class="form-select text-sm rounded-lg border-neutral-300 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100" id="filterType">
                        <option value="all">All Members</option>
                        <option value="active">Active Only</option>
                        <option value="inactive">Inactive Only</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                @if($shares->count() > 0)
                    <table class="w-full">
                        <thead class="bg-neutral-50 dark:bg-neutral-800 border-b border-neutral-200 dark:border-neutral-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">Member</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">Account Number</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">Total Shares</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">Last Updated</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                            @foreach($shares as $share)
                                <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors" data-status="{{ $share->status }}">
                                    <td class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-neutral-100">{{ $share->accountNumber->member->first_name }} {{ $share->accountNumber->member->last_name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700 dark:text-neutral-300">{{ $share->accountNumber->account_number }}</td>
                                    <td class="px-4 py-3 text-sm font-bold text-green-600 dark:text-green-400 text-right">GHS {{ number_format($share->balance, 2) }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500 dark:text-neutral-400 text-right">{{ $share->updated_at->format('d M, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Pagination --}}
                    <div class="p-4 border-t border-neutral-200 dark:border-neutral-700">
                        {{ $shares->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mx-auto text-gray-400 dark:text-neutral-600">
                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <h3 class="text-gray-700 dark:text-neutral-300 font-semibold mb-1">No shares yet</h3>
                        <p class="text-gray-500 dark:text-neutral-400 text-sm">Shares will appear here once credited</p>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <script>
        // Filter shares by status
        document.getElementById('filterType')?.addEventListener('change', function() {
            const filterValue = this.value;
            const rows = document.querySelectorAll('tr[data-status]');
            rows.forEach(row => {
                if(filterValue === 'all' || row.dataset.status === filterValue) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</x-layouts.app>
