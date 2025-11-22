<x-layouts.app :title="__('Edit Member')">

    <div
        class="max-w-6xl mx-auto bg-white dark:bg-neutral-900 p-8 md:p-12 rounded-2xl shadow-lg border border-neutral-200 dark:border-neutral-700">

        {{-- Header --}}
        <div class="flex items-center gap-4 mb-8">
            <img src="{{ asset('build/assets/logo/logo.png') }}" alt="Logo" class="h-14 w-14 object-contain">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-neutral-100">
                Edit Member: {{ $member->first_name }} {{ $member->last_name }}
            </h1>
        </div>

        {{-- Membership ID --}}
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-neutral-300">Membership ID</label>
            <input type="text" value="{{ $member->membershipId }}" readonly
                class="input-field bg-gray-100 dark:bg-neutral-800 cursor-not-allowed">
        </div>

        <form action="{{ route('member.update', $member->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-10">
            @csrf
            @method('PUT')

            {{-- Passport Photo --}}
            <section class="bg-gray-50 dark:bg-neutral-800 p-6 rounded-xl shadow-sm">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-neutral-100 mb-4">Passport Photo</h2>
                <div x-data="passportPhoto()" class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Upload Photo</label>
                        <input type="file" name="passport_photo" accept="image/*" class="input-field"
                            @change="previewFile($event)">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Take Photo</label>
                        <button type="button" @click="toggleCamera()" class="px-4 py-2 bg-gray-200 rounded mb-2">
                            <span x-text="showCamera ? 'Close Camera' : 'Open Camera'"></span>
                        </button>

                        <div x-show="showCamera" x-cloak class="mb-2">
                            <video x-ref="video" autoplay class="border rounded w-full h-48"></video>
                            <canvas x-ref="canvas" class="hidden"></canvas>
                            <button type="button" @click="capturePhoto()"
                                class="px-4 py-2 bg-blue-600 text-white rounded mt-2">Capture</button>
                        </div>

                        <input type="hidden" name="passport_photo_base64" x-model="imageData">

                        <div x-show="imageData || '{{ $member->passport_photo }}'" x-cloak class="mt-2">
                            <img :src="imageData ? imageData : '{{ asset('storage/' . $member->passport_photo) }}'"
                                class="rounded w-32 h-32 border shadow-sm">
                        </div>
                    </div>
                </div>
            </section>

            {{-- Personal Information --}}
            <section class="bg-gray-50 dark:bg-neutral-800 p-6 rounded-xl shadow-sm">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-neutral-100 mb-4">Personal Information</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div><label>First Name</label><input type="text" name="first_name"
                            value="{{ old('first_name', $member->first_name) }}" class="input-field" required></div>
                    <div><label>Middle Name</label><input type="text" name="middle_name"
                            value="{{ old('middle_name', $member->middle_name) }}" class="input-field"></div>
                    <div><label>Last Name</label><input type="text" name="last_name"
                            value="{{ old('last_name', $member->last_name) }}" class="input-field" required></div>
                    <div><label>Date of Birth</label><input type="date" name="date_of_birth"
                            value="{{ old('date_of_birth', $member->date_of_birth) }}" class="input-field" required>
                    </div>
                    <div>
                        <label>Gender</label>
                        <select name="gender" class="input-field" required>
                            <option value="">Select</option>
                            <option value="male" {{ old('gender', $member->gender) == 'male' ? 'selected' : '' }}>
                                Male</option>
                            <option value="female" {{ old('gender', $member->gender) == 'female' ? 'selected' : '' }}>
                                Female</option>
                            <option value="other" {{ old('gender', $member->gender) == 'other' ? 'selected' : '' }}>
                                Other</option>
                        </select>
                    </div>
                    <div>
                        <label>Marital Status</label>
                        <select name="marital_status" class="input-field" required>
                            <option value="">Select</option>
                            <option value="single"
                                {{ old('marital_status', $member->marital_status) == 'single' ? 'selected' : '' }}>
                                Single</option>
                            <option value="married"
                                {{ old('marital_status', $member->marital_status) == 'married' ? 'selected' : '' }}>
                                Married</option>
                            <option value="divorced"
                                {{ old('marital_status', $member->marital_status) == 'divorced' ? 'selected' : '' }}>
                                Divorced</option>
                            <option value="widowed"
                                {{ old('marital_status', $member->marital_status) == 'widowed' ? 'selected' : '' }}>
                                Widowed</option>
                        </select>
                    </div>
                </div>
            </section>

            {{-- Contact Information --}}
            <section class="bg-gray-50 dark:bg-neutral-800 p-6 rounded-xl shadow-sm">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-neutral-100 mb-4">Contact Information</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div><label>Email</label><input type="email" name="email"
                            value="{{ old('email', $member->email) }}" class="input-field"></div>
                    <div><label>Phone Number</label><input type="text" name="number"
                            value="{{ old('number', $member->number) }}" class="input-field" required></div>
                    <div><label>Address</label><input type="text" name="address"
                            value="{{ old('address', $member->address) }}" class="input-field" required></div>
                    <div><label>City / Town</label><input type="text" name="city_town"
                            value="{{ old('city_town', $member->city_town) }}" class="input-field"></div>
                    <div><label>Nationality</label><input type="text" name="nationality"
                            value="{{ old('nationality', $member->nationality) }}" class="input-field"></div>
                    <div><label>Religion</label><input type="text" name="religion"
                            value="{{ old('religion', $member->religion) }}" class="input-field"></div>
                </div>
            </section>


            {{-- Parent Information --}}
            <section
                class="bg-gray-50 dark:bg-neutral-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-neutral-700 space-y-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-neutral-100 mb-4">Parent Information</h2>

                <div x-data="{ fatherStatus: '{{ old('father_status', $parentInfo->father_status) }}', motherStatus: '{{ old('mother_status', $parentInfo->mother_status) }}' }" class="grid md:grid-cols-2 gap-6">

                    {{-- Father Fields --}}
                    <div class="space-y-4">
                        <label class="block text-sm font-medium mb-1">Father’s Name</label>
                        <input type="text" name="father_name"
                            value="{{ old('father_name', $parentInfo->father_name) }}" class="input-field w-full"
                            required>

                        <label class="block text-sm font-medium mb-1">Father’s Status</label>
                        <select name="father_status" x-model="fatherStatus" class="input-field w-full" required>
                            <option value="">Select</option>
                            <option value="alive"
                                {{ old('father_status', $parentInfo->father_status) == 'alive' ? 'selected' : '' }}>
                                Alive</option>
                            <option value="deceased"
                                {{ old('father_status', $parentInfo->father_status) == 'deceased' ? 'selected' : '' }}>
                                Deceased</option>
                        </select>

                        <div x-show="fatherStatus === 'deceased'" x-cloak>
                            <label class="block text-sm font-medium mb-1">Replacement for Father</label>
                            <input type="text" name="father_replacement"
                                value="{{ old('father_replacement', $parentInfo->father_replacement) }}"
                                class="input-field w-full">
                        </div>

                        <label class="block text-sm font-medium mb-1">Father’s Address</label>
                        <input type="text" name="father_address"
                            value="{{ old('father_address', $parentInfo->father_address) }}"
                            class="input-field w-full">
                    </div>

                    {{-- Mother Fields --}}
                    <div class="space-y-4">
                        <label class="block text-sm font-medium mb-1">Mother’s Name</label>
                        <input type="text" name="mother_name"
                            value="{{ old('mother_name', $parentInfo->mother_name) }}" class="input-field w-full"
                            required>

                        <label class="block text-sm font-medium mb-1">Mother’s Status</label>
                        <select name="mother_status" x-model="motherStatus" class="input-field w-full" required>
                            <option value="">Select</option>
                            <option value="alive"
                                {{ old('mother_status', $parentInfo->mother_status) == 'alive' ? 'selected' : '' }}>
                                Alive</option>
                            <option value="deceased"
                                {{ old('mother_status', $parentInfo->mother_status) == 'deceased' ? 'selected' : '' }}>
                                Deceased</option>
                        </select>

                        <div x-show="motherStatus === 'deceased'" x-cloak>
                            <label class="block text-sm font-medium mb-1">Replacement for Mother</label>
                            <input type="text" name="mother_replacement"
                                value="{{ old('mother_replacement', $parentInfo->mother_replacement) }}"
                                class="input-field w-full">
                        </div>

                        <label class="block text-sm font-medium mb-1">Mother’s Address</label>
                        <input type="text" name="mother_address"
                            value="{{ old('mother_address', $parentInfo->mother_address) }}"
                            class="input-field w-full">
                    </div>

                </div>
            </section>



            </section>

            {{-- Next of Kin --}}
            <section class="bg-gray-50 dark:bg-neutral-800 p-6 rounded-xl shadow-sm">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-neutral-100 mb-4">Next of Kin / Dependants
                </h2>
                @foreach ($member->nextOfKin as $index => $kin)
                    <div
                        class="grid md:grid-cols-4 gap-6 mb-4 border p-4 rounded shadow-sm bg-white dark:bg-neutral-900">
                        <div><label>Name</label><input type="text" name="next_of_kin[{{ $index }}][name]"
                                value="{{ old("next_of_kin.$index.name", $kin->name) }}" class="input-field"
                                required></div>
                        <div><label>Date of Birth</label><input type="date"
                                name="next_of_kin[{{ $index }}][date_of_birth]"
                                value="{{ old("next_of_kin.$index.date_of_birth", $kin->date_of_birth) }}"
                                class="input-field"></div>
                        <div><label>Relationship</label>
                            <select name="next_of_kin[{{ $index }}][relationship]" class="input-field"
                                onchange="toggleOtherRelationshipField(this, {{ $index }})">
                                @php $relationships = ['spouse','sibling','child','parent','other']; @endphp
                                <option value="">-- Select --</option>
                                @foreach ($relationships as $rel)
                                    <option value="{{ $rel }}"
                                        {{ old("next_of_kin.$index.relationship", $kin->relationship) == $rel ? 'selected' : '' }}>
                                        {{ ucfirst($rel) }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="next_of_kin[{{ $index }}][other_relationship]"
                                id="otherRelationshipField{{ $index }}" placeholder="Specify relationship"
                                class="input-field mt-2 {{ old("next_of_kin.$index.relationship", $kin->relationship) == 'other' ? '' : 'hidden' }}"
                                value="{{ old("next_of_kin.$index.other_relationship", $kin->other_relationship) }}">
                        </div>
                        <div><label>Contact Number</label><input type="text"
                                name="next_of_kin[{{ $index }}][contact_number]"
                                value="{{ old("next_of_kin.$index.contact_number", $kin->contact_number) }}"
                                class="input-field"></div>
                        <div class="md:col-span-4"><label>Address</label><input type="text"
                                name="next_of_kin[{{ $index }}][address]"
                                value="{{ old("next_of_kin.$index.address", $kin->address) }}" class="input-field">
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- Membership Info --}}
            <section class="bg-gray-50 dark:bg-neutral-800 p-6 rounded-xl shadow-sm">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-neutral-100 mb-4">Membership Information</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div><label>Membership Type</label>
                        <select name="membership_type" class="input-field" required>
                            <option value="">Select Type</option>
                            <option value="regular"
                                {{ old('membership_type', $member->membership_type) == 'regular' ? 'selected' : '' }}>Regular
                                Member</option>
                            <option value="executive"
                                {{ old('membership_type', $member->membership_type) == 'executive' ? 'selected' : '' }}>
                                Executive Member</option>
                            <option value="honorary"
                                {{ old('membership_type', $member->membership_type) == 'honorary' ? 'selected' : '' }}>
                                Honorary Member</option>
                        </select>
                    </div>
                </div>
            </section>

            {{-- Submit --}}
            <div class="flex justify-end">
                <button type="submit"
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold shadow">
                    Update Member
                </button>
            </div>
        </form>
    </div>

    <script>
        function toggleOtherRelationshipField(select, index) {
            const otherField = document.getElementById(`otherRelationshipField${index}`);
            if (select.value === 'other') {
                otherField.classList.remove('hidden');
                otherField.required = true;
            } else {
                otherField.classList.add('hidden');
                otherField.required = false;
                otherField.value = '';
            }
        }
    </script>

</x-layouts.app>
