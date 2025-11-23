<x-layouts.app :title="'Welfare Dashboard'">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-4">

        {{-- Page Header --}}
        <div class="mb-2">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-neutral-100">Welfare Dashboard</h2>
            <p class="text-gray-600 dark:text-neutral-400 text-sm">View welfare balances and member activities</p>
        </div>

        {{-- Top Statistics Cards --}}
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">

            {{-- Total Welfare Value --}}
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-600 dark:text-neutral-400 text-sm font-medium">Total Welfare Value</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">
                            GHS {{ number_format($totalWelfareValue, 2) }}
                        </p>
                    </div>
                    <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 p-3 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 1v22"></path>
                            <path d="M17 5H9.5a3.5 3.5 0 1 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Total Welfare Accounts --}}
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-600 dark:text-neutral-400 text-sm font-medium">Total Welfare Accounts</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">
                            {{ number_format($totalWelfareAccounts) }}
                        </p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-300 p-3 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Active Welfare Accounts --}}
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-600 dark:text-neutral-400 text-sm font-medium">Active Welfare Accounts</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">
                            {{ number_format($activeWelfareAccounts) }}
                        </p>
                    </div>
                    <div
                        class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-300 p-3 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="7" r="4"></circle>
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- Credit Welfare Form --}}
        <div class="p-4 bg-white dark:bg-gray-900 rounded-xl border">
            <h3 class="text-lg font-semibold mb-3">Credit Welfare</h3>
            <form id="creditForm" action="{{ route('welfare.credit') }}" method="POST" class="flex flex-col gap-3">
                @csrf
            
                {{-- Searchable Member Dropdown --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Select Member
                    </label>
                    <select id="memberSelect" style="width: 100%;" required></select>
                </div>
            
                {{-- Hidden fields --}}
                <input type="hidden" name="member_id" id="selectedMemberId">
                <input type="hidden" name="account_number_id" id="selectedAccountId">
            
                {{-- Amount --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">Amount (GHS)</label>
                    <input type="number" name="amount" min="0.01" step="0.01"
                        class="form-input rounded-lg border-neutral-300 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100 w-full"
                        required>
                </div>
            
                <button type="submit"
                    class="bg-blue-600 dark:bg-blue-500 text-white dark:text-neutral-100 py-2 rounded-lg font-semibold hover:bg-blue-700 dark:hover:bg-blue-400 transition-colors">
                    Credit Welfare
                </button>
            </form>
        </div>

        {{-- Welfare Accounts Table --}}
        <div
            class="relative flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900">

            <div class="p-4 border-b border-neutral-200 dark:border-neutral-700 flex justify-between items-center">
                <div>
                    <h2 class="text-gray-900 dark:text-neutral-100 text-lg font-semibold">Welfare Accounts</h2>
                    <p class="text-gray-600 dark:text-neutral-400 text-sm">Recent welfare balances</p>
                </div>
                <div>
                    <select
                        class="form-select text-sm rounded-lg border-neutral-300 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                        id="filterType">
                        <option value="all">All Members</option>
                        <option value="active">Active Only</option>
                        <option value="inactive">Inactive Only</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                @if ($welfareAccounts->count() > 0)
                    <table class="w-full">
                        <thead
                            class="bg-neutral-50 dark:bg-neutral-800 border-b border-neutral-200 dark:border-neutral-700">
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase">
                                    Member</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase">
                                    Account Number</th>
                                <th
                                    class="px-4 py-3 text-right text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase">
                                    Balance</th>
                                <th
                                    class="px-4 py-3 text-right text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase">
                                    Last Updated</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                            @foreach ($welfareAccounts as $w)
                                <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800 transition"
                                    data-status="{{ $w->status }}">
                                    <td class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-neutral-100">
                                        {{ $w->accountNumber->member->first_name }}
                                        {{ $w->accountNumber->member->last_name }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700 dark:text-neutral-300">
                                        {{ $w->accountNumber->account_number }}
                                    </td>
                                    <td
                                        class="px-4 py-3 text-sm font-bold text-green-600 dark:text-green-400 text-right">
                                        GHS {{ number_format($w->balance, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-500 dark:text-neutral-400 text-right">
                                        {{ $w->updated_at->format('d M, Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="p-4 border-t border-neutral-200 dark:border-neutral-700">
                        {{ $welfareAccounts->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <h3 class="text-gray-700 dark:text-neutral-300 font-semibold mb-1">No welfare accounts</h3>
                        <p class="text-gray-500 dark:text-neutral-400 text-sm">No records found</p>
                    </div>
                @endif
            </div>
        </div>

    </div>


    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- Select2 CSS & JS --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
$(document).ready(function() {
    $('#memberSelect').select2({
        placeholder: 'Type member number...',
        minimumInputLength: 2,
        ajax: {
            url: '{{ route("welfare.searchMembers") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return { q: params.term };
            },
            processResults: function(data) {
                return {
                    results: data.map(member => ({
                        id: member.account_number_id,
                        text: `${member.number} | ${member.account_number}`,
                        member_id: member.id
                    }))
                };
            },
            cache: true
        }
    });

    // When a member is selected, populate hidden inputs
    $('#memberSelect').on('select2:select', function(e) {
        const selected = e.params.data;
        $('#selectedAccountId').val(selected.id); // account_number_id
        $('#selectedMemberId').val(selected.member_id); // member_id
    });
});
</script>

</x-layouts.app>
