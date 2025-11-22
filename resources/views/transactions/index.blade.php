<x-layouts.app :title="__('Transactions Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-4">

        {{-- Page Header --}}
        <div class="mb-2">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-neutral-100">Transactions Dashboard</h2>
            <p class="text-gray-600 dark:text-neutral-400 text-sm">View all share transactions and member activities</p>
        </div>

        {{-- Top Statistics Cards --}}
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            {{-- Total Value --}}
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-600 dark:text-neutral-400 text-sm font-medium">Total Value</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">GHS {{ number_format($transactions->sum('amount'), 2) }}</p>
                    </div>
                    <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 p-3 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Total Transactions --}}
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-600 dark:text-neutral-400 text-sm font-medium">Total Transactions</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">{{ number_format($transactions->count()) }}</p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-300 p-3 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Active Members --}}
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-600 dark:text-neutral-400 text-sm font-medium">Active Members</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">{{ $transactions->unique('account_number_id')->count() }}</p>
                    </div>
                    <div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-300 p-3 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Transactions Table --}}
        <div class="relative flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900">
            <div class="p-4 border-b border-neutral-200 dark:border-neutral-700 flex justify-between items-center">
                <div>
                    <h2 class="text-gray-900 dark:text-neutral-100 text-lg font-semibold">All Transactions</h2>
                    <p class="text-gray-600 dark:text-neutral-400 text-sm">Recent share transactions</p>
                </div>
                <div>
                    <select class="form-select text-sm rounded-lg border-neutral-300 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100" id="filterType">
                        <option value="all">All Types</option>
                        <option value="credit">Credit</option>
                        <option value="debit">Debit</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                @if(count($transactions) > 0)
                    <table class="w-full">
                        <thead class="bg-neutral-50 dark:bg-neutral-800 border-b border-neutral-200 dark:border-neutral-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">Member Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">Type</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">Amount</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">Balance</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                            @foreach($transactions as $transaction)
                                <tr class="transaction-row hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors" data-type="{{ $transaction->type }}">
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-semibold text-gray-900 dark:text-neutral-100">{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('M d, Y') }}</span>
                                            <small class="text-xs text-gray-500 dark:text-neutral-400">{{ \Carbon\Carbon::parse($transaction->created_at)->format('h:i A') }}</small>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-sm font-semibold text-gray-900 dark:text-neutral-100">{{ $transaction->accountNumber->member->first_name }} {{ $transaction->accountNumber->member->last_name }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($transaction->type === 'credit')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1">
                                                    <polyline points="18 15 12 9 6 15"></polyline>
                                                </svg>
                                                Credit
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1">
                                                    <polyline points="6 9 12 15 18 9"></polyline>
                                                </svg>
                                                Debit
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="text-sm font-bold {{ $transaction->type === 'credit' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                            {{ $transaction->type === 'credit' ? '+' : '-' }}GHS {{ number_format($transaction->amount, 2) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="text-sm font-semibold text-gray-900 dark:text-neutral-100">GHS {{ number_format($transaction->balance_after, 2) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Pagination --}}
                    <div class="p-4 border-t border-neutral-200 dark:border-neutral-700">
                        {{ $transactions->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mx-auto text-gray-400 dark:text-neutral-600">
                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <h3 class="text-gray-700 dark:text-neutral-300 font-semibold mb-1">No transactions yet</h3>
                        <p class="text-gray-500 dark:text-neutral-400 text-sm">Transactions will appear here once members credit shares</p>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <script>
        // Filter transactions by type
        document.getElementById('filterType')?.addEventListener('change', function() {
            const filterValue = this.value;
            const rows = document.querySelectorAll('.transaction-row');
            
            rows.forEach(row => {
                if (filterValue === 'all' || row.dataset.type === filterValue) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</x-layouts.app>