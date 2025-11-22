<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Transactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $members = Member::all();
        $transactions = Transactions::where('wallet_type', 'shares')
        ->with(['accountNumber.member'])
        ->orderBy('transaction_date', 'desc')
        ->paginate(20);
        return view('transactions.index', compact('members', 'transactions'));
    }
}
