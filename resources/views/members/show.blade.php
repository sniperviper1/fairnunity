<div x-data="{ showModal: false }">
    <!-- View Member Button -->
   <a href="javascript:void(0);" @click="showModal = true"
   class="text-blue-600 hover:underline">
    View Member
</a>

    <!-- Modal -->
    <div x-show="showModal" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
        @click.self="showModal = false">
        <div
            class="bg-white dark:bg-neutral-900 rounded-2xl shadow-lg p-6 md:p-10 w-full max-w-4xl max-h-[90vh] overflow-auto relative">

            <!-- Close Button -->
            <button @click="showModal = false"
                class="absolute top-3 right-3 text-gray-600 dark:text-gray-300 text-2xl font-bold">&times;</button>

            <!-- Header -->
            <div class="flex items-center space-x-4 mb-6">
                <img src="{{ asset('build/assets/logo/logo.png') }}" alt="Logo" class="h-12 w-12 object-contain">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-neutral-100">
                    {{ $member->first_name }} {{ $member->last_name }}
                </h2>
            </div>

            <!-- Passport Photo -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-2 text-gray-800 dark:text-neutral-100">Passport Photo</h3>
                <img src="{{ asset('storage/' . $member->passport_photo) }}"
                    class="w-32 h-32 rounded border">
            </div>

            <!-- Content Sections -->
            <div class="space-y-6">
                <!-- Personal Information -->
                <section>
                    <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-neutral-100">Personal Information</h3>
                    <div class="grid md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">First Name</label>
                            <p class="mt-1">{{ $member->first_name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Middle Name</label>
                            <p class="mt-1">{{ $member->middle_name ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Last Name</label>
                            <p class="mt-1">{{ $member->last_name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Date of Birth</label>
                            <p class="mt-1">{{ $member->date_of_birth }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Gender</label>
                            <p class="mt-1">{{ ucfirst($member->gender) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Marital Status</label>
                            <p class="mt-1">{{ ucfirst($member->marital_status) }}</p>
                        </div>
                    </div>
                </section>

                <!-- Contact Information -->
                <section>
                    <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-neutral-100">Contact Information</h3>
                    <div class="grid md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Email</label>
                            <p class="mt-1">{{ $member->email ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Phone Number</label>
                            <p class="mt-1">{{ $member->number }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Address</label>
                            <p class="mt-1">{{ $member->address }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">City/Town</label>
                            <p class="mt-1">{{ $member->city_town ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Nationality</label>
                            <p class="mt-1">{{ $member->nationality ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Religion</label>
                            <p class="mt-1">{{ $member->religion ?? '-' }}</p>
                        </div>
                    </div>
                </section>

                <!-- Parent Information -->
                <section>
                    <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-neutral-100">Parent Information</h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Father's Name</label>
                            <p class="mt-1">{{ $member->parentInfo->father_name ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Father's Status</label>
                            <p class="mt-1">{{ ucfirst($member->parentInfo->father_status ?? '-') }}</p>
                        </div>
                        @if ($member->parentInfo->father_status === 'deceased')
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-600">Replacement for Father</label>
                                <p class="mt-1">{{ $member->parentInfo->father_replacement ?? '-' }}</p>
                            </div>
                        @endif
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600">Father's Address</label>
                            <p class="mt-1">{{ $member->parentInfo->father_address ?? '-' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600">Mother's Name</label>
                            <p class="mt-1">{{ $member->parentInfo->mother_name ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Mother's Status</label>
                            <p class="mt-1">{{ ucfirst($member->parentInfo->mother_status ?? '-') }}</p>
                        </div>
                        @if ($member->parentInfo->mother_status === 'deceased')
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-600">Replacement for Mother</label>
                                <p class="mt-1">{{ $member->parentInfo->mother_replacement ?? '-' }}</p>
                            </div>
                        @endif
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600">Mother's Address</label>
                            <p class="mt-1">{{ $member->parentInfo->mother_address ?? '-' }}</p>
                        </div>
                    </div>
                </section>

                <!-- Next of Kin -->
                <section>
                    <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-neutral-100">Next of Kin</h3>
                    @foreach ($member->nextOfKin as $kin)
                        <div class="border p-4 rounded mb-4">
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Name</label>
                                    <p class="mt-1">{{ $kin->name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Relationship</label>
                                    <p class="mt-1">
                                        {{ ucfirst($kin->relationship) }}{{ $kin->other_relationship ? ' (' . $kin->other_relationship . ')' : '' }}
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Date of Birth</label>
                                    <p class="mt-1">{{ $kin->date_of_birth ?? '-' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Contact Number</label>
                                    <p class="mt-1">{{ $kin->contact_number ?? '-' }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-600">Address</label>
                                    <p class="mt-1">{{ $kin->address ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </section>

                <!-- Membership Information -->
                <section>
                    <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-neutral-100">Membership Information</h3>
                    <p class="mt-1">{{ ucfirst($member->membership_type) ?? '-' }}</p>
                </section>
            </div>
        </div>
    </div>
</div>
