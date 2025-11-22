<x-layouts.app :title="'Members'">

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-4">


        {{-- Page Header --}}
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-neutral-100">Registered Members</h2>
            <p class="text-gray-600 dark:text-neutral-400 text-sm">View, manage, and update all registered members</p>
        </div>

        {{-- Top Statistics --}}
        <div class="grid auto-rows-min gap-4 md:grid-cols-4">

            {{-- Total Members --}}
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-sm text-gray-600 dark:text-neutral-400 font-medium">Total Members</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">
                            {{ number_format($stats['total']) }}
                        </p>
                    </div>
                    <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 p-3 rounded-lg">
                        <x-icon.users />
                    </div>
                </div>
            </div>

            {{-- Men --}}
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-sm text-gray-600 dark:text-neutral-400 font-medium">Men</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">
                            {{ number_format($stats['men']) }}
                        </p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-300 p-3 rounded-lg">
                        <x-icon.male />
                    </div>
                </div>
            </div>

            {{-- Women --}}
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-sm text-gray-600 dark:text-neutral-400 font-medium">Women</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">
                            {{ number_format($stats['women']) }}
                        </p>
                    </div>
                    <div class="bg-pink-100 dark:bg-pink-900/40 text-pink-600 dark:text-pink-300 p-3 rounded-lg">
                        <x-icon.female />
                    </div>
                </div>
            </div>

            {{-- New Members This Month --}}
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-sm text-gray-600 dark:text-neutral-400 font-medium">New This Month</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-neutral-100 mt-2">
                            {{ number_format($stats['new']) }}
                        </p>
                    </div>
                    <div
                        class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-300 p-3 rounded-lg">
                        <x-icon.calendarPlus />
                    </div>
                </div>
            </div>
        </div>

        {{-- Page Header --}}
        <div class="mb-2 flex items-center justify-between">


            <a href="{{ route('members.create') }}"
                class="bg-blue-600 dark:bg-blue-500 text-white dark:text-neutral-100 px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 dark:hover:bg-blue-400 transition-colors">
                + Register New Member
            </a>
        </div>


        {{-- Members Table --}}
        <div
            class="relative flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900">

            {{-- Table Header --}}
            <div class="p-4 border-b border-neutral-200 dark:border-neutral-700 flex justify-between items-center">
                <div>
                    <h2 class="text-gray-900 dark:text-neutral-100 text-lg font-semibold">Members List</h2>
                    <p class="text-gray-600 dark:text-neutral-400 text-sm">All registered members and their account
                        numbers</p>
                </div>

                <div>
                    <input type="text" id="memberSearch"
                        class="form-input text-sm rounded-lg border-neutral-300 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                        placeholder="Search member...">
                </div>
            </div>

            {{-- Table Body --}}
            <div class="overflow-x-auto">
                @if ($members->count() > 0)
                    <table class="w-full">
                        <thead
                            class="bg-neutral-50 dark:bg-neutral-800 border-b border-neutral-200 dark:border-neutral-700">
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                                    #</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                                    Membership ID</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                                    Account Number</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                                    Name</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                                    Email</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                                    Phone</th>
                                <th
                                    class="px-4 py-3 text-right text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700" id="memberTable">
                            @foreach ($members as $member)
                                <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-neutral-100">
                                        {{ $loop->iteration + ($members->currentPage() - 1) * $members->perPage() }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700 dark:text-neutral-300">
                                        {{ $member->membershipId }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700 dark:text-neutral-300">
                                        {{ $accountNumbers[$member->id] ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-neutral-100">
                                        {{ $member->first_name }} {{ $member->last_name }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-neutral-300">
                                        {{ $member->email }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-neutral-300">
                                        {{ $member->number }}</td>

                                    <td class="px-4 py-3 text-sm text-right">
                                        {{-- Show Button --}}
                                        @include('members.show')

                                        <a href="{{ route('members.edit', $member->id) }}"
                                            class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 mr-3 font-medium">
                                            Edit
                                        </a>

                                        <form action="{{ route('members.destroy', $member->id) }}" method="POST"
                                            class="inline-block"
                                            onsubmit="return confirm('Are you sure you want to delete this member?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 font-medium">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Pagination --}}
                    <div class="p-4 border-t border-neutral-200 dark:border-neutral-700">
                        {{ $members->links() }}
                    </div>
                @else
                    {{-- Empty State --}}
                    <div class="text-center py-12">
                        <div class="mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="none"
                                stroke="currentColor" stroke-width="1.5"
                                class="mx-auto text-gray-400 dark:text-neutral-600">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="8" y1="8" x2="16" y2="16"></line>
                                <line x1="16" y1="8" x2="8" y2="16"></line>
                            </svg>
                        </div>
                        <h3 class="text-gray-700 dark:text-neutral-300 font-semibold mb-1">No Members Found</h3>
                        <p class="text-gray-500 dark:text-neutral-400 text-sm">Start by registering a new member</p>
                    </div>
                @endif
            </div>

        </div>
    </div>


    {{-- Live Search Script --}}
    <script>
        document.getElementById('memberSearch')?.addEventListener('input', function() {
            let search = this.value.toLowerCase();
            let rows = document.querySelectorAll('#memberTable tr');

            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(search) ? '' : 'none';
            });
        });
    </script>

</x-layouts.app>
