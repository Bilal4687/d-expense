<?php
namespace App\Http\Controllers;

use App\Models\InitialBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class InitialBalanceController extends Controller
{
    public function edit()
    {
        $initialBalance = Auth::user()->initialBalance ?? new InitialBalance();
        return view('initial-balance.edit', compact('initialBalance'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'cash_balance' => 'required|numeric|min:0',
            'online_balance' => 'required|numeric|min:0',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['set_date'] = Carbon::today();

        InitialBalance::updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return redirect()->route('dashboard')->with('success', 'Initial balances updated successfully!');
    }
}
