<x-layouts.app :title="__('New Member Registration')">

    <div
        class="max-w-5xl mx-auto bg-white dark:bg-neutral-900 p-6 md:p-10 rounded-2xl shadow-sm border border-neutral-200 dark:border-neutral-700">
        <div class="flex items-center space-x-4 mb-6">
            <!-- Logo -->
            <img src="{{ asset('build/assets/logo/logo.png') }}" alt="Fair & Unity Association Logo"
                class="h-12 w-12 object-contain">

            <!-- Title -->
            <h1 class="text-2xl font-bold text-gray-800 dark:text-neutral-100">
                Fair & Unity Association Member Registration Form
            </h1>
        </div>

        {{-- Membership ID --}}
        <section class="mb-6">
            <label class="block text-sm font-medium">Membership ID</label>
            <input type="text" name="membershipId" value="{{ $membershipId }}" class="input-field" readonly>
        </section>

        <form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <section>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-100 mb-4">Passport Photo</h2>
                <div x-data="passportPhoto()" class="grid md:grid-cols-2 gap-6">

                    {{-- Upload from computer --}}
                    <div>
                        <label class="block text-sm font-medium">Upload Photo</label>
                        <input type="file" name="passport_photo" accept="image/*" class="input-field"
                            @change="previewFile($event)">
                    </div>

                    {{-- Capture from camera --}}
                    <div>
                        <label class="block text-sm font-medium">Take Photo with Camera</label>
                        <button type="button" @click="toggleCamera()" class="px-4 py-2 bg-gray-200 rounded mb-2">
                            <span x-text="showCamera ? 'Close Camera' : 'Open Camera'"></span>
                        </button>

                        <div x-show="showCamera" x-cloak class="mb-2">
                            <video x-ref="video" autoplay class="border rounded w-full h-48"></video>
                            <canvas x-ref="canvas" class="hidden"></canvas>
                            <button type="button" @click="capturePhoto()"
                                class="px-4 py-2 bg-blue-600 text-white rounded mt-2">
                                Capture
                            </button>
                        </div>

                        {{-- Hidden input for base64 --}}
                        <input type="hidden" name="passport_photo_base64" x-model="imageData">

                        {{-- Preview --}}
                        <div x-show="imageData" x-cloak class="mt-2">
                            <img :src="imageData" class="rounded w-32 h-32 border">
                        </div>
                    </div>
                </div>
            </section>

            <script>
                function passportPhoto() {
                    return {
                        showCamera: false,
                        imageData: '{{ old('passport_photo_base64') }}',
                        video: null,
                        canvas: null,

                        init() {
                            this.video = this.$refs.video;
                            this.canvas = this.$refs.canvas;
                        },

                        toggleCamera() {
                            this.showCamera = !this.showCamera;
                            if (this.showCamera) {
                                this.startCamera();
                            } else {
                                this.stopCamera();
                            }
                        },

                        async startCamera() {
                            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                                try {
                                    const stream = await navigator.mediaDevices.getUserMedia({
                                        video: true
                                    });
                                    this.video.srcObject = stream;
                                    this.video.play();
                                } catch (err) {
                                    alert('Cannot access camera: ' + err.message);
                                }
                            }
                        },

                        stopCamera() {
                            const stream = this.video.srcObject;
                            if (stream) {
                                stream.getTracks().forEach(track => track.stop());
                                this.video.srcObject = null;
                            }
                        },

                        capturePhoto() {
                            this.canvas.width = this.video.videoWidth;
                            this.canvas.height = this.video.videoHeight;
                            this.canvas.getContext('2d').drawImage(this.video, 0, 0);
                            this.imageData = this.canvas.toDataURL('image/png');
                            this.stopCamera();
                            this.showCamera = false;
                        },

                        previewFile(event) {
                            const file = event.target.files[0];
                            if (!file) return;

                            const reader = new FileReader();
                            reader.onload = e => {
                                this.imageData = e.target.result;
                            }
                            reader.readAsDataURL(file);
                        }
                    }
                }
            </script>

            <hr>

            {{-- Personal Information --}}
            <section>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-100 mb-4">Personal Information</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label for="first_name" class="block text-sm font-medium">First Name</label>
                        <input type="text" name="first_name" id="first_name" placeholder="Enter first name"
                            class="input-field" value="{{ old('first_name') }}" required>
                    </div>

                    <div>
                        <label for="middle_name" class="block text-sm font-medium">Middle Name</label>
                        <input type="text" name="middle_name" id="middle_name" placeholder="Enter middle name"
                            class="input-field" value="{{ old('middle_name') }}">
                    </div>

                    <div>
                        <label for="last_name" class="block text-sm font-medium">Last Name</label>
                        <input type="text" name="last_name" id="last_name" placeholder="Enter last name"
                            class="input-field" value="{{ old('last_name') }}" required>
                    </div>

                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium">Date of Birth</label>
                        <input type="date" name="date_of_birth" id="date_of_birth" class="input-field"
                            value="{{ old('date_of_birth') }}" required>
                    </div>

                    <div>
                        <label for="gender" class="block text-sm font-medium">Gender</label>
                        <select name="gender" id="gender" class="input-field" required>
                            <option value="">Select Gender</option>
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div>
                        <label for="marital_status" class="block text-sm font-medium">Marital Status</label>
                        <select name="marital_status" id="marital_status" class="input-field" required>
                            <option value="">Select</option>
                            <option value="single" {{ old('marital_status') == 'single' ? 'selected' : '' }}>Single
                            </option>
                            <option value="married" {{ old('marital_status') == 'married' ? 'selected' : '' }}>Married
                            </option>
                            <option value="divorced" {{ old('marital_status') == 'divorced' ? 'selected' : '' }}>
                                Divorced</option>
                            <option value="widowed" {{ old('marital_status') == 'widowed' ? 'selected' : '' }}>Widowed
                            </option>
                        </select>
                    </div>
                </div>
            </section>

            <hr>

            {{-- Contact Information --}}
            <section>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-100 mb-4">Contact Information</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label for="email" class="block text-sm font-medium">Email</label>
                        <input type="email" name="email" id="email" placeholder="Enter email address"
                            class="input-field" value="{{ old('email') }}">
                    </div>

                    <div>
                        <label for="number" class="block text-sm font-medium">Phone Number</label>
                        <input type="text" name="number" id="number" placeholder="Enter phone number"
                            class="input-field" value="{{ old('number') }}" required>
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-medium">Address</label>
                        <input type="text" name="address" id="address" placeholder="Enter residential address"
                            class="input-field" value="{{ old('address') }}" required>
                    </div>

                    <div>
                        <label for="gps_address" class="block text-sm font-medium">GPS Address</label>
                        <input type="text" name="gps_address" id="gps_address"
                            placeholder="Enter GPS coordinates" class="input-field"
                            value="{{ old('gps_address') }}">
                    </div>

                    <div>
                        <label for="city_town" class="block text-sm font-medium">City / Town</label>
                        <input type="text" name="city_town" id="city_town" placeholder="Enter city or town"
                            class="input-field" value="{{ old('city_town') }}">
                    </div>

                    <div>
                        <label for="nationality" class="block text-sm font-medium">Nationality</label>
                        <input type="text" name="nationality" id="nationality" placeholder="Enter nationality"
                            class="input-field" value="{{ old('nationality', 'Ghanaian') }}">
                    </div>

                    {{-- Religion --}}
                    <div>
                        <label for="religion" class="block text-sm font-medium">Religion</label>
                        <input type="text" name="religion" id="religion" placeholder="Enter religion"
                            class="input-field" value="{{ old('religion') }}">
                    </div>
                </div>
            </section>
            <hr>

            {{-- Identification Details --}}
            <section x-data="ghanaCardSection()" class="space-y-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-100 mb-4">Identification Details</h2>
                <div class="grid md:grid-cols-3 gap-6">

                    <!-- Card Type -->
                    <div>
                        <label for="card_type" class="block text-sm font-medium">Card Type</label>
                        <select x-model="cardType" name="card_type" id="card_type" class="input-field"
                            @change="resetCardNumber()">
                            <option value="">Select</option>
                            <option value="ghana_card">Ghana Card</option>
                            <option value="voter_id">Voter ID</option>
                            <option value="passport">Passport</option>
                            <option value="driver_license">Driver’s License</option>
                        </select>
                    </div>

                    <!-- Card Number -->
                    <div>
                        <label for="card_number" class="block text-sm font-medium">Card Number</label>
                        <input type="text" x-model="cardNumber" name="card_number" id="card_number"
                            placeholder="Enter card number" class="input-field" @input="formatGhaCard()">
                    </div>

                    <!-- Occupation -->
                    <div>
                        <label for="occupation" class="block text-sm font-medium">Occupation</label>
                        <input type="text" name="occupation" id="occupation" placeholder="Enter occupation"
                            class="input-field" value="{{ old('occupation') }}">
                    </div>

                </div>
            </section>

            <script>
                function ghanaCardSection() {
                    return {
                        cardType: '{{ old('card_type') }}',
                        cardNumber: '{{ old('card_number') }}',

                        resetCardNumber() {
                            if (this.cardType === 'ghana_card' && !this.cardNumber.startsWith('GHA-')) {
                                this.cardNumber = 'GHA-';
                            } else if (this.cardType !== 'ghana_card') {
                                this.cardNumber = '';
                            }
                        },

                        formatGhaCard() {
                            if (this.cardType !== 'ghana_card') return;

                            // Remove prefix
                            let value = this.cardNumber.replace(/^GHA-/, '');

                            // Remove any non-digit characters except the last dash
                            let lastChar = '';
                            if (value.endsWith('-')) {
                                lastChar = '-';
                                value = value.slice(0, -1);
                            }
                            value = value.replace(/[^0-9]/g, '');

                            // Limit to 10 digits max (9 + 1 after dash)
                            if (value.length > 10) value = value.slice(0, 10);

                            // Add dash after 9 digits if 9 or more digits entered
                            if (value.length >= 9) {
                                value = value.slice(0, 9) + '-' + value.slice(9);
                            }

                            this.cardNumber = 'GHA-' + value;
                        }
                    }
                }
            </script>
            <hr>
            {{-- Parent Information --}}
            <section x-data="{ fatherStatus: '{{ old('father_status') }}', motherStatus: '{{ old('mother_status') }}' }">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-100 mb-4">Parent Information</h2>
                <div class="grid md:grid-cols-2 gap-6">
                    {{-- Father --}}
                    <div>
                        <label class="block text-sm font-medium">Father’s Name</label>
                        <input type="text" name="father_name" placeholder="Enter father's name"
                            class="input-field" value="{{ old('father_name') }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Father’s Status</label>
                        <select name="father_status" x-model="fatherStatus" class="input-field" required>
                            <option value="">Select</option>
                            <option value="alive" {{ old('father_status') == 'alive' ? 'selected' : '' }}>Alive
                            </option>
                            <option value="deceased" {{ old('father_status') == 'deceased' ? 'selected' : '' }}>
                                Deceased</option>
                        </select>
                    </div>

                    <div x-show="fatherStatus === 'deceased'" x-cloak class="md:col-span-2 transition-all">
                        <label class="block text-sm font-medium">Replacement for Father</label>
                        <input type="text" name="father_replacement" placeholder="Enter replacement name"
                            class="input-field" value="{{ old('father_replacement') }}">
                    </div>

                    {{-- Father's address --}}
                    <div>
                        <label class="block text-sm font-medium">Father’s Address</label>
                        <input type="text" name="father_address" placeholder="Enter father's address"
                            class="input-field" value="{{ old('father_address') }}">
                    </div>

                    {{-- Mother --}}
                    <div>
                        <label class="block text-sm font-medium">Mother’s Name</label>
                        <input type="text" name="mother_name" placeholder="Enter mother's name"
                            class="input-field" value="{{ old('mother_name') }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Mother’s Status</label>
                        <select name="mother_status" x-model="motherStatus" class="input-field" required>
                            <option value="">Select</option>
                            <option value="alive" {{ old('mother_status') == 'alive' ? 'selected' : '' }}>Alive
                            </option>
                            <option value="deceased" {{ old('mother_status') == 'deceased' ? 'selected' : '' }}>
                                Deceased</option>
                        </select>
                    </div>

                    <div x-show="motherStatus === 'deceased'" x-cloak class="md:col-span-2 transition-all">
                        <label class="block text-sm font-medium">Replacement for Mother</label>
                        <input type="text" name="mother_replacement" placeholder="Enter replacement name"
                            class="input-field" value="{{ old('mother_replacement') }}">
                    </div>
                    {{-- Mother's address --}}
                    <div>
                        <label class="block text-sm font-medium">Mother’s Address</label>
                        <input type="text" name="mother_address" placeholder="Enter mother's address"
                            class="input-field" value="{{ old('mother_address') }}">
                    </div>
                </div>
            </section>
            <hr>
            {{-- Next of Kin --}}
            <section class="mt-8">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-100 mb-4">Next of Kin / Dependant</h2>
                <div class="grid md:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-sm font-medium">Name</label>
                        <input type="text" name="next_of_kin[0][name]" placeholder="Enter name"
                            class="input-field" value="{{ old('next_of_kin.0.name') }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Date of Birth</label>
                        <input type="date" name="next_of_kin[0][date_of_birth]" class="input-field"
                            value="{{ old('next_of_kin.0.date_of_birth') }}">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Relationship</label>
                        <select name="next_of_kin[0][relationship]" id="relationshipDropdown" class="input-field"
                            onchange="toggleOtherRelationshipField(this)">
                            <option value="">-- Select Relationship --</option>
                            <option value="spouse"
                                {{ old('next_of_kin.0.relationship') == 'spouse' ? 'selected' : '' }}>Spouse</option>
                            <option value="sibling"
                                {{ old('next_of_kin.0.relationship') == 'sibling' ? 'selected' : '' }}>Sibling</option>
                            <option value="child"
                                {{ old('next_of_kin.0.relationship') == 'child' ? 'selected' : '' }}>Child</option>
                            <option value="parent"
                                {{ old('next_of_kin.0.relationship') == 'parent' ? 'selected' : '' }}>Parent</option>
                            <option value="other"
                                {{ old('next_of_kin.0.relationship') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>

                        <!-- Hidden text input for 'Other' relationship -->
                        <input type="text" name="next_of_kin[0][other_relationship]" id="otherRelationshipField"
                            placeholder="Please specify relationship" class="input-field mt-2 hidden"
                            value="{{ old('next_of_kin.0.other_relationship') }}">
                    </div>



                    <div>
                        <label class="block text-sm font-medium">Contact Number</label>
                        <input type="text" name="next_of_kin[0][contact_number]"
                            placeholder="Enter contact number" class="input-field"
                            value="{{ old('next_of_kin.0.contact_number') }}">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Address</label>
                        <input type="text" name="next_of_kin[0][address]" placeholder="Enter address"
                            class="input-field" value="{{ old('next_of_kin.0.address') }}">
                    </div>
                </div>
            </section>
            <hr>
            {{-- Membership Info --}}
            <section>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-100 mb-4">Membership Information</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label for="membership_type" class="block text-sm font-medium">Membership Type</label>
                        <select name="membership_type" id="membership_type" class="input-field" required>
                            <option value="">Select Type</option>
                            <option value="regular" {{ old('membership_type') == 'regular' ? 'selected' : '' }}>
                                Regular Member</option>
                            <option value="executive" {{ old('membership_type') == 'executive' ? 'selected' : '' }}>
                                Executive Member</option>
                            <option value="honorary" {{ old('membership_type') == 'honorary' ? 'selected' : '' }}>
                                Honorary Member</option>
                        </select>
                    </div>
                </div>
            </section>

            {{-- Submit Button --}}
            <div class="pt-6 flex justify-end">
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Register Member
                </button>
            </div>
        </form>
    </div>

    <style>
        .input-field {
            @apply w-full rounded-lg border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-100 focus:ring-blue-500 focus:border-blue-500;
        }
    </style>

    <script>
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif
    </script>

    <!-- Add this script (can go at the bottom of the page) -->
    <script>
        function toggleOtherRelationshipField(select) {
            const otherField = document.getElementById('otherRelationshipField');
            if (select.value === 'other') {
                otherField.classList.remove('hidden');
                otherField.required = true;
            } else {
                otherField.classList.add('hidden');
                otherField.required = false;
                otherField.value = ''; // clear previous value
            }
        }
    </script>

</x-layouts.app>
