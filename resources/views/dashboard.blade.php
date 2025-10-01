<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                D-Expense Dashboard
            </h2>
            <div class="flex items-center space-x-4">
                <span class="text-lg font-medium">
                    {{ $carbonDate->format('l - F d, Y') }}
                </span>
                <a href="{{ route('initial-balance.edit') }}"
                   class="px-3 py-1 bg-blue-500 text-white rounded-lg text-sm">
                    Setup Balance
                </a>
                <button id="themeToggle" class="px-3 py-1 rounded-lg border">
                    🌙
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Date Navigation -->
            <div class="mb-6 flex justify-center items-center space-x-4">
                <a href="?date={{ $carbonDate->copy()->subDay()->toDateString() }}"
                   class="px-4 py-2 bg-white rounded-lg shadow hover:bg-gray-50">← Previous</a>
                <a href="?date={{ Carbon\Carbon::today()->toDateString() }}"
                   class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Today</a>
                <a href="?date={{ $carbonDate->copy()->addDay()->toDateString() }}"
                   class="px-4 py-2 bg-white rounded-lg shadow hover:bg-gray-50">Next →</a>
            </div>

            <!-- Balance Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Cash Balance -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Cash Balance</h3>
                        <span class="text-2xl">💵</span>
                    </div>
                    <div class="text-3xl font-bold text-blue-600 mb-2">
                        ₹{{ number_format($currentCashBalance, 2) }}
                    </div>
                    <div class="text-sm text-gray-600">
                        <div>Initial: ₹{{ number_format($initialBalance->cash_balance ?? 0, 2) }}</div>
                        <div>Income: ₹{{ number_format($cashIncome, 2) }}</div>
                        <div>Expenses: ₹{{ number_format($cashExpenses, 2) }}</div>
                    </div>
                </div>

                <!-- Online Balance -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Online Balance</h3>
                        <span class="text-2xl">💳</span>
                    </div>
                    <div class="text-3xl font-bold text-green-600 mb-2">
                        ₹{{ number_format($currentOnlineBalance, 2) }}
                    </div>
                    <div class="text-sm text-gray-600">
                        <div>Initial: ₹{{ number_format($initialBalance->online_balance ?? 0, 2) }}</div>
                        <div>Income: ₹{{ number_format($onlineIncome, 2) }}</div>
                        <div>Expenses: ₹{{ number_format($onlineExpenses, 2) }}</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-2 gap-4 mb-8">
                <button onclick="openModal('income')"
                        class="bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-6 rounded-lg transition-colors">
                    Add Income
                </button>
                <button onclick="openModal('expense')"
                        class="bg-red-500 hover:bg-red-600 text-white font-bold py-4 px-6 rounded-lg transition-colors">
                    Add Expense
                </button>
            </div>

            <!-- Today's Transactions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">
                        {{ $carbonDate->isToday() ? "Today's" : $carbonDate->format('M d') }} Transactions
                    </h3>
                    @forelse($transactions as $transaction)
                        <div class="flex justify-between items-center py-3 border-b last:border-b-0">
                            <div>
                                <div class="font-medium">{{ $transaction->description }}</div>
                                <div class="text-sm text-gray-600">
                                    {{ ucfirst($transaction->payment_method) }} •
                                    {{ $transaction->created_at->format('H:i') }}
                                </div>
                            </div>
                            <div class="text-right flex items-center space-x-2">
                                <div>
                                    <div class="font-bold {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $transaction->type === 'income' ? '+' : '-' }}₹{{ number_format($transaction->amount, 2) }}
                                    </div>
                                    <div class="text-sm text-gray-600">
                                        {{ ucfirst($transaction->type) }}
                                    </div>
                                </div>
                                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-500 hover:text-red-700 text-sm"
                                            onclick="return confirm('Delete this transaction?')">
                                        ×
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">No transactions for this date</p>
                    @endforelse
                </div>
            </div>

            <!-- Historical Data -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Historical Data (Last 30 Days)</h3>
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        @foreach($historicalData as $day)
                            @if($day['transaction_count'] > 0)
                                <div class="flex justify-between items-center py-2 border-b">
                                    <div>
                                        <div class="font-medium">
                                            <a href="?date={{ $day['date'] }}" class="text-blue-600 hover:text-blue-800">
                                                {{ Carbon\Carbon::parse($day['date'])->format('M d, Y') }}
                                            </a>
                                        </div>
                                        <div class="text-sm text-gray-600">{{ $day['transaction_count'] }} transactions</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm">
                                            Income: ₹{{ number_format($day['income'], 2) }} |
                                            Expenses: ₹{{ number_format($day['expenses'], 2) }}
                                        </div>
                                        <div class="font-bold {{ $day['net_change'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            Net: {{ $day['net_change'] >= 0 ? '+' : '' }}₹{{ number_format($day['net_change'], 2) }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Modal -->
    <div id="transactionModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex justify-center items-center min-h-screen">
            <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
                <div class="flex justify-between items-center mb-6">
                    <h3 id="modalTitle" class="text-lg font-semibold">Add Transaction</h3>
                    <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700 text-xl">×</button>
                </div>

                <form action="{{ route('transactions.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" id="transactionType">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Amount *</label>
                        <input type="number" name="amount" step="0.01" min="0.01" required
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                               placeholder="0.00">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method *</label>
                        <select name="payment_method" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select payment method</option>
                            <option value="cash">Cash</option>
                            <option value="online">Online</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                        <input type="text" name="description" required
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                               placeholder="Enter description">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date *</label>
                        <input type="date" name="transaction_date" value="{{ $date }}" required
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="flex justify-end space-x-4">
                        <button type="button" onclick="closeModal()"
                                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" id="submitButton"
                                class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">
                            Add Transaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(type) {
            document.getElementById('transactionType').value = type;
            document.getElementById('modalTitle').textContent = `Add ${type.charAt(0).toUpperCase() + type.slice(1)}`;
            document.getElementById('submitButton').textContent = `Add ${type.charAt(0).toUpperCase() + type.slice(1)}`;
            document.getElementById('transactionModal').classList.remove('hidden');
            // Focus on amount input
            setTimeout(() => {
                document.querySelector('input[name="amount"]').focus();
            }, 100);
        }

        function closeModal() {
            document.getElementById('transactionModal').classList.add('hidden');
            // Reset form
            document.querySelector('#transactionModal form').reset();
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });

        // Close modal when clicking outside
        document.getElementById('transactionModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeModal();
            }
        });

        // Theme toggle functionality
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;

        // Load theme from localStorage
        const savedTheme = localStorage.getItem('theme') || 'light';
        if (savedTheme === 'dark') {
            body.classList.add('dark');
            themeToggle.textContent = '☀️';
        }

        themeToggle.addEventListener('click', function() {
            body.classList.toggle('dark');
            const isDark = body.classList.contains('dark');
            this.textContent = isDark ? '☀️' : '🌙';
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
    </script>

    <style>
        /* Dark theme styles */
        .dark {
            background-color: #1a1a1a;
            color: #ffffff;
        }

        .dark .bg-white {
            background-color: #2d2d2d !important;
            color: #ffffff;
        }

        .dark .text-gray-800 {
            color: #ffffff !important;
        }

        .dark .text-gray-600 {
            color: #cccccc !important;
        }

        .dark .border-gray-300 {
            border-color: #555555 !important;
        }

        .dark input, .dark select {
            background-color: #3d3d3d;
            color: #ffffff;
        }
    </style>
</x-app-layout>
