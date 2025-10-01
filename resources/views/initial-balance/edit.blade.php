<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Setup Initial Balance
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Set Your Starting Balances</h3>
                        <p class="text-gray-600">
                            Enter the amount you currently have in cash and online accounts.
                            This will be used to calculate your running balances.
                        </p>
                    </div>

                    <form action="{{ route('initial-balance.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Cash Balance -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    💵 Cash Balance
                                </label>
                                <input type="number"
                                       name="cash_balance"
                                       step="0.01"
                                       min="0"
                                       value="{{ old('cash_balance', $initialBalance->cash_balance ?? 0) }}"
                                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                       placeholder="0.00">
                                @error('cash_balance')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Online Balance -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    💳 Online Balance
                                </label>
                                <input type="number"
                                       name="online_balance"
                                       step="0.01"
                                       min="0"
                                       value="{{ old('online_balance', $initialBalance->online_balance ?? 0) }}"
                                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                       placeholder="0.00">
                                @error('online_balance')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        @if($initialBalance->exists)
                            <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-md">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-yellow-800">
                                            Note
                                        </h3>
                                        <div class="mt-2 text-sm text-yellow-700">
                                            <p>You already have initial balances set. Updating these will affect all your balance calculations.</p>
                                            <p class="mt-1">Current balances were set on {{ $initialBalance->set_date->format('M d, Y') }}.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="flex justify-end space-x-4">
                            <a href="{{ route('dashboard') }}"
                               class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                                Cancel
                            </a>
                            <button type="submit"
                                    class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">
                                {{ $initialBalance->exists ? 'Update' : 'Set' }} Initial Balance
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
