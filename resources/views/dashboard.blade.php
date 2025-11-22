<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-4">

        {{-- Top Statistics Cards --}}
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            {{-- Total Members --}}
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-600 dark:text-neutral-400 text-sm font-medium">Total Members</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">{{ $totalMembers ?? 0 }}</p>
                    </div>
                    <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 p-3 rounded-lg">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                </div>
            </div>

            {{-- Monthly Dues Collected --}}
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-600 dark:text-neutral-400 text-sm font-medium">Dues Collected (This Month)</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">₵{{ number_format($monthlyDues ?? 0, 2) }}</p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-300 p-3 rounded-lg">
                        <i class="fas fa-coins text-xl"></i>
                    </div>
                </div>
            </div>

            {{-- Pending Support Requests --}}
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-600 dark:text-neutral-400 text-sm font-medium">Pending Support Requests</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">{{ $pendingRequests ?? 0 }}</p>
                    </div>
                    <div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-300 p-3 rounded-lg">
                        <i class="fas fa-hand-holding-heart text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Section --}}
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
            <h2 class="text-gray-900 dark:text-neutral-100 text-lg font-semibold mb-3">Association Insights</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Membership Growth --}}
                <div>
                    <h3 class="text-gray-700 dark:text-neutral-300 mb-2 font-medium">Membership Growth</h3>
                    <div id="memberGrowthChart" class="h-64"></div>
                </div>

                {{-- Support Requests Distribution --}}
                <div>
                    <h3 class="text-gray-700 dark:text-neutral-300 mb-2 font-medium">Support Requests Breakdown</h3>
                    <div id="supportChart" class="h-64"></div>
                </div>
            </div>
        </div>

    </div>

    {{-- Include ApexCharts --}}
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

   
</x-layouts.app>
