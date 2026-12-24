<?php

use Livewire\Volt\Component;
use App\Models\Payment;
use App\Models\User;
use App\Services\SmmApiService;

new class extends Component {
    public $message = '';

    public function approve($paymentId)
    {
        $payment = Payment::findOrFail($paymentId);
        if ($payment->status !== 'pending') return;

        $payment->update(['status' => 'success']);

        // Note: Kung may 'balance' column ang users table, i-add ang amount
        $user = User::find($payment->user_id);
        if ($user && isset($user->balance)) {
            $user->increment('balance', $payment->amount);
        }

        SmmApiService::sendTelegramAlert(
            "<b>Payment Approved</b>\nUser ID: {$payment->user_id}\nAmount: ₱{$payment->amount}\nMethod: {$payment->method}"
        );

        $this->message = "Payment #{$payment->id} approved!";
    }

    public function reject($paymentId)
    {
        $payment = Payment::findOrFail($paymentId);
        if ($payment->status !== 'pending') return;

        $payment->update(['status' => 'failed']);
        $this->message = "Payment #{$payment->id} rejected.";
    }

    public function with()
    {
        return ['payments' => Payment::with('user')->latest()->get()];
    }
}; ?>

<div class="p-6 space-y-6">
    <h1 class="text-2xl font-bold">Manual Payments</h1>

    @if($message)
        <div class="p-3 bg-emerald-100 text-emerald-800 rounded-lg text-sm">{{ $message }}</div>
    @endif

    <div class="border rounded-xl overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">User</th>
                    <th class="p-3">Method</th>
                    <th class="p-3">Reference</th>
                    <th class="p-3">Amount</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr class="border-t">
                        <td class="p-3">{{ $payment->user->name ?? 'User #' . $payment->user_id }}</td>
                        <td class="p-3 uppercase">{{ $payment->method }}</td>
                        <td class="p-3 font-mono">{{ $payment->reference_number ?? '-' }}</td>
                        <td class="p-3">₱{{ number_format($payment->amount, 2) }}</td>
                        <td class="p-3">{{ ucfirst($payment->status) }}</td>
                        <td class="p-3 space-x-2">
                            @if($payment->status === 'pending')
                                <button wire:click="approve({{ $payment->id }})" class="px-3 py-1 bg-emerald-600 text-white rounded">Approve</button>
                                <button wire:click="reject({{ $payment->id }})" class="px-3 py-1 bg-red-600 text-white rounded">Reject</button>
                            @else
                                <span class="text-gray-400">Done</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">No payments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
