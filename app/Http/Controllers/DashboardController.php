<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $date = $request->get('date', Carbon::today()->toDateString());
        $carbonDate = Carbon::parse($date);

        // Get initial balances
        $initialBalance = $user->initialBalance;

        // Calculate daily totals
        $cashIncome = $user->getTotalIncomeForDate($date, 'cash');
        $cashExpenses = $user->getTotalExpenseForDate($date, 'cash');
        $onlineIncome = $user->getTotalIncomeForDate($date, 'online');
        $onlineExpenses = $user->getTotalExpenseForDate($date, 'online');

        // Calculate current balances
        $currentCashBalance = ($initialBalance->cash_balance ?? 0) + $cashIncome - $cashExpenses;
        $currentOnlineBalance = ($initialBalance->online_balance ?? 0) + $onlineIncome - $onlineExpenses;

        // Get today's transactions
        $transactions = $user->transactions()
            ->with('category')
            ->whereDate('transaction_date', $date)
            ->orderBy('created_at', 'desc')
            ->get();

        // Get historical daily summaries (last 30 days)
        $historicalData = [];
        for ($i = 0; $i < 30; $i++) {
            $historyDate = Carbon::today()->subDays($i)->toDateString();
            $dailyIncome = $user->getTotalIncomeForDate($historyDate);
            $dailyExpenses = $user->getTotalExpenseForDate($historyDate);

            $historicalData[] = [
                'date' => $historyDate,
                'income' => $dailyIncome,
                'expenses' => $dailyExpenses,
                'net_change' => $dailyIncome - $dailyExpenses,
                'transaction_count' => $user->transactions()
                    ->whereDate('transaction_date', $historyDate)
                    ->count()
            ];
        }

        return view('dashboard', compact(
            'user',
            'date',
            'carbonDate',
            'initialBalance',
            'cashIncome',
            'cashExpenses',
            'onlineIncome',
            'onlineExpenses',
            'currentCashBalance',
            'currentOnlineBalance',
            'transactions',
            'historicalData'
        ));
    }
}
