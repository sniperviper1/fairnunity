<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\NextOfKin;
use App\Models\ParentInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\MemberAccountService;
use Illuminate\Support\Facades\Storage;
use App\Notifications\MemberOnBordingNotification;

class MembersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $members = Member::orderBy('created_at', 'asc')->paginate(10);

        $accountNumbers = DB::table('account_numbers')->pluck('account_number', 'member_id')->toArray();

        $currentMonth = now()->month;

        // Statistics
        $newMembersThisMonth = Member::whereMonth('created_at', $currentMonth)->count();
        $totalMembers = Member::count();
        $totalMen = Member::where('gender', 'male')->count();
        $totalWomen = Member::where('gender', 'female')->count();

         $stats = [
        'total' => Member::count(),
        'men'   => Member::where('gender', 'male')->count(),
        'women' => Member::where('gender', 'female')->count(),
        'new'   => Member::whereMonth('created_at', $currentMonth)->count(),
    ];
        return view('members.index', compact('members', 'accountNumbers', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lastMember = Member::latest('id')->first();
        $nextNumber = $lastMember ? $lastMember->id + 1 : 1;
        $membershipId = 'FUA-' . date('Y') . '-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        return view('members.create', compact('membershipId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, MemberAccountService $accountService)
    {
        try {
            // Step 1: Validate input
            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'middle_name' => 'nullable|string|max:255',
                'last_name' => 'required|string|max:255',
                'date_of_birth' => 'required|date',
                'nationality' => 'nullable|string|max:255',
                'city_town' => 'required|string|max:255',
                'religion' => 'nullable|string|max:255',
                'occupation' => 'nullable|string|max:255',
                'marital_status' => 'required|string|in:single,married,divorced,widowed',
                'gender' => 'nullable|string|in:male,female,other',
                'address' => 'required|string|max:255',
                'gps_address' => 'nullable|string|max:255',
                'card_type' => 'nullable|string|max:255',
                'card_number' => 'nullable|string|max:255',
                'father_name' => 'required|string|max:255',
                'father_status' => 'required|string|in:alive,deceased',
                'father_replacement' => 'nullable|string|max:255',
                'mother_name' => 'required|string|max:255',
                'mother_status' => 'required|string|in:alive,deceased',
                'mother_replacement' => 'nullable|string|max:255',
                'mother_address' => 'nullable|string|max:255',
                'father_address' => 'nullable|string|max:255',
                'number' => 'required|string|max:15',
                'email' => 'nullable|email|max:255',
                'next_of_kin.*.name' => 'required_with:next_of_kin|string|max:255',
                'next_of_kin.*.relationship' => 'nullable|string|max:100',
                'next_of_kin.*.other_relationship' => 'nullable|string|max:100',
                'next_of_kin.*.contact_number' => 'nullable|string|max:20',
                'next_of_kin.*.address' => 'nullable|string|max:255',
                'passport_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'passport_photo_base64' => 'nullable|string',
                'membership_type' => 'required|string|in:regular,executive,associate',
            ]);

            Log::info('Validation passed', ['validated' => $validated]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed', ['errors' => $e->errors()]);
            toastr()->error('Validation failed. Please check the form.');
            return back()->withErrors($e->errors())->withInput();
        }

        DB::beginTransaction();

        try {
            // Step 2: Generate Membership ID
            $lastMember = Member::latest('id')->first();
            $nextNumber = $lastMember ? $lastMember->id + 1 : 1;
            $membershipId = 'FUA-' . date('Y') . '-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

            // Step 3: Create member
            $member = Member::create([
                'membershipId' => $membershipId,
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'last_name' => $validated['last_name'],
                'date_of_birth' => $validated['date_of_birth'],
                'nationality' => $validated['nationality'],
                'city_town' => $validated['city_town'],
                'religion' => $validated['religion'] ?? null,
                'occupation' => $validated['occupation'] ?? null,
                'marital_status' => $validated['marital_status'],
                'gender' => $validated['gender'],
                'address' => $validated['address'],
                'gps_address' => $validated['gps_address'] ?? null,
                'card_type' => $validated['card_type'] ?? null,
                'card_number' => $validated['card_number'] ?? null,
                'email' => $validated['email'],
                'number' => $validated['number'],
                'membership_type' => $validated['membership_type'],
            ]);

            // Step 4: Passport photo
            if ($request->hasFile('passport_photo')) {
                $file = $request->file('passport_photo');
                $photoFilename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/passport_photos', $photoFilename);
                $member->passport_photo = 'passport_photos/' . $photoFilename;
                $member->save();
            }

            // Step 5: Parent Info
            ParentInfo::create([
                'member_id' => $member->id,
                'father_name' => $validated['father_name'],
                'father_status' => $validated['father_status'],
                'father_replacement' => $validated['father_replacement'] ?? null,
                'father_address' => $validated['father_address'] ?? null,
                'mother_name' => $validated['mother_name'],
                'mother_status' => $validated['mother_status'],
                'mother_replacement' => $validated['mother_replacement'] ?? null,
                'mother_address' => $validated['mother_address'] ?? null,
            ]);

            // Step 6: Next of Kin
            if (!empty($validated['next_of_kin'])) {
                foreach ($validated['next_of_kin'] as $kin) {
                    $relationship = $kin['relationship'] === 'other'
                        ? ($kin['other_relationship'] ?? 'other')
                        : $kin['relationship'];

                    NextOfKin::create([
                        'member_id' => $member->id,
                        'name' => $kin['name'],
                        'date_of_birth' => $kin['date_of_birth'] ?? null,
                        'relationship' => strtolower($relationship),
                        'contact_number' => $kin['contact_number'] ?? null,
                        'address' => $kin['address'] ?? null,
                    ]);
                }
            }

            // Step 7: Create accounts
            $accountService->createMemberAccounts($member);

            // Reload member with accounts and wallets
            $member = Member::with([
                'accountNumber',
                'memberAccount',
                'welfareAccount',
                'sharesAccount',
                'specialContribution'
            ])->find($member->id);

            // Step 8: Fetch account balances
            $accountNumber = $member->accountNumber->account_number ?? 'N/A';
            $mainAccount   = $member->memberAccount->balance ?? 0;
            $welfare       = $member->accountNumber->welfareAccount->balance ?? 0;
            $shares        = $member->accountNumber->sharesAccount->balance ?? 0;
            $special       = $member->accountNumber->specialContribution->balance ?? 0;

            $account = [
                'association_name' => 'FAIR & UNITY ASSOCIATION',
                'membershipId' => $member->membershipId,
                'account_no' => $accountNumber,
                'balance' => number_format($mainAccount, 2),
                'welfare' => number_format($welfare, 2),
                'shares' => number_format($shares, 2),
                'special' => number_format($special, 2),
            ];

            // Step 9: Send welcome SMS
            $member->notify(new MemberOnBordingNotification($member, $account));

            DB::commit();

            toastr()->success('Member registered successfully with ID: ' . $member->membershipId);
            return redirect()->route('members.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to register member', ['error' => $e->getMessage()]);
            toastr()->error('An error occurred: ' . $e->getMessage());
            return back()->withInput();
        }
    }





    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $member = Member::findOrFail($id);
        $nextOfKin = NextOfKin::where('member_id', $id)->get();
        $parentInfo = ParentInfo::where('member_id', $id)->first();
        return view('members.show', compact('member', 'nextOfKin', 'parentInfo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $member = Member::findOrFail($id);
        $nextOfKin = NextOfKin::where('member_id', $id)->get();
        $parentInfo = ParentInfo::where('member_id', $id)->first();
        return view('members.edit', compact('member', 'nextOfKin', 'parentInfo'));
    }

    /**
     * Update the specified member in storage.
     */
    public function update(Request $request, string $id)
    {
        $member = Member::findOrFail($id);

        try {
            // Step 1: Validate input
            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'middle_name' => 'nullable|string|max:255',
                'last_name' => 'required|string|max:255',
                'date_of_birth' => 'required|date',
                'nationality' => 'nullable|string|max:255',
                'city_town' => 'required|string|max:255',
                'religion' => 'nullable|string|max:255',
                'occupation' => 'nullable|string|max:255',
                'marital_status' => 'required|string|in:single,married,divorced,widowed',
                'gender' => 'required|string|in:male,female,other',
                'address' => 'required|string|max:255',
                'gps_address' => 'nullable|string|max:255',
                'card_type' => 'nullable|string|max:255',
                'card_number' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'number' => 'required|string|max:15',
                'passport_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            // Step 2: Update basic info
            $member->update($validated);

            // Step 3: Handle new passport photo (if uploaded)
            if ($request->hasFile('passport_photo')) {
                $file = $request->file('passport_photo');
                $photoFilename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/passport_photos', $photoFilename);

                // Delete old file if exists
                if ($member->passport_photo && Storage::exists('public/' . $member->passport_photo)) {
                    Storage::delete('public/' . $member->passport_photo);
                }

                $member->update(['passport_photo' => 'passport_photos/' . $photoFilename]);
            }

            Log::info('Member updated successfully', ['member_id' => $member->id]);
            toastr()->success('Member details updated successfully!');
            return redirect()->route('members.show', $member->id);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Member update validation failed', ['errors' => $e->errors()]);
            toastr()->error('Validation failed. Please correct the errors.');
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error updating member', ['error' => $e->getMessage()]);
            toastr()->error('An error occurred: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * Remove the specified member from storage.
     */
    public function destroy(string $id)
    {
        try {
            $member = Member::findOrFail($id);

            // Delete photo if exists
            if ($member->passport_photo && Storage::exists('public/' . $member->passport_photo)) {
                Storage::delete('public/' . $member->passport_photo);
            }

            $member->delete();

            Log::info('Member deleted successfully', ['member_id' => $id]);
            toastr()->success('Member deleted successfully.');
            return redirect()->route('members.index');
        } catch (\Exception $e) {
            Log::error('Error deleting member', ['error' => $e->getMessage()]);
            toastr()->error('Failed to delete member. Please try again.');
            return back();
        }
    }
}
