@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Welfare Contribution</h4>
    </div>

    {{-- Statistics Cards --}}
    <div class="row g-3 mb-4">

        {{-- Total Members --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <div class="d-flex flex-column align-items-start">
                    <span class="text-muted">Total Members</span>
                    <h3 class="fw-bold">{{ $members->count() }}</h3>
                </div>
            </div>
        </div>

        {{-- Active Welfare Accounts --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <div class="d-flex flex-column align-items-start">
                    <span class="text-muted">Active Welfare Accounts</span>
                    <h3 class="fw-bold">
                        {{ \App\Models\WelfareAccount::where('status', 'active')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        {{-- Total Welfare Balance --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <div class="d-flex flex-column align-items-start">
                    <span class="text-muted">Total Welfare Balance</span>
                    <h3 class="fw-bold">
                        GH₵ {{ number_format(\App\Models\WelfareAccount::sum('balance'), 2) }}
                    </h3>
                </div>
            </div>
        </div>

        {{-- This Month Credits --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <div class="d-flex flex-column align-items-start">
                    <span class="text-muted">Credits This Month</span>
                    <h3 class="fw-bold">
                        GH₵ {{ number_format(\App\Models\Transactions::where('wallet_type','welfare')->whereMonth('transaction_date', now()->month)->sum('amount'), 2) }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Credit Welfare Card --}}
    <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
        <h5 class="fw-bold mb-3">Credit Welfare</h5>

        <form action="{{ route('welfare.credit') }}" method="POST">
            @csrf

            {{-- Select Member --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Select Member</label>
                <select name="member_id" class="form-select rounded-3" required>
                    <option value="">-- Choose Member --</option>
                    @foreach($members as $m)
                        <option value="{{ $m->id }}">
                            {{ $m->first_name }} {{ $m->last_name }} — {{ $m->phone_number }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Enter Amount --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Amount (GHS)</label>
                <input type="number" name="amount" class="form-control rounded-3" required step="0.01" min="0.01">
            </div>

            {{-- Submit --}}
            <button class="btn btn-primary rounded-3 px-4">Credit Welfare</button>
        </form>
    </div>

    {{-- Members List --}}
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h5 class="fw-bold mb-3">Members Welfare Accounts</h5>

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Account Number</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($members as $member)
                    @php
                        $acc = \App\Models\AccountNumber::where('member_id', $member->id)->first();
                        $wal = $acc ? \App\Models\WelfareAccount::where('account_number_id', $acc->id)->first() : null;
                    @endphp

                    <tr>
                        <td>{{ $member->first_name }} {{ $member->last_name }}</td>
                        <td>{{ $member->phone_number }}</td>
                        <td>{{ $acc->account_number ?? 'N/A' }}</td>
                        <td>GH₵ {{ number_format($wal->balance ?? 0, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ ($wal && $wal->status == 'active') ? 'success' : 'secondary' }}">
                                {{ $wal->status ?? 'inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('welfare.show', $member->id) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                View
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>
@endsection
