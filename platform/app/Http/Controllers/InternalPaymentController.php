<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\TenantInvoice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InternalPaymentController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with(['invoices' => function ($query) {
            $query->latest('id');
        }])->orderByDesc('id')->get();

        $invoices = TenantInvoice::with('tenant')
            ->latest('id')
            ->limit(100)
            ->get();

        return view('internal.payments', [
            'tenants' => $tenants,
            'invoices' => $invoices,
            'defaultAmount' => config('billing.default_monthly_amount_kzt', 30000),
            'graceDays' => (int) config('billing.suspend_after_overdue_days', 3),
        ]);
    }

    public function issue(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'amount_kzt' => ['required', 'numeric', 'min:1'],
            'period_from' => ['required', 'date'],
            'period_to' => ['required', 'date', 'after_or_equal:period_from'],
            'due_date' => ['required', 'date', 'after_or_equal:period_from'],
            'payment_comment' => ['nullable', 'string', 'max:500'],
        ]);

        TenantInvoice::create([
            'tenant_id' => $tenant->id,
            'period_from' => $validated['period_from'],
            'period_to' => $validated['period_to'],
            'amount_kzt' => $validated['amount_kzt'],
            'status' => 'issued',
            'due_date' => $validated['due_date'],
            'issued_at' => now(),
            'payment_comment' => $validated['payment_comment'] ?? null,
        ]);

        return back()->with('status', "Счет для {$tenant->name} выставлен.");
    }

    public function markPaid(Request $request, TenantInvoice $invoice)
    {
        $validated = $request->validate([
            'kaspi_reference' => ['nullable', 'string', 'max:190'],
            'payment_comment' => ['nullable', 'string', 'max:500'],
        ]);

        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
            'kaspi_reference' => $validated['kaspi_reference'] ?? $invoice->kaspi_reference,
            'payment_comment' => $validated['payment_comment'] ?? $invoice->payment_comment,
        ]);

        // Once paid, keep tenant active.
        $invoice->tenant->update(['status' => 'active']);

        return back()->with('status', "Оплата по счету #{$invoice->id} подтверждена.");
    }

    public function markOverdue(TenantInvoice $invoice)
    {
        $invoice->update([
            'status' => 'overdue',
            'overdue_marked_at' => now(),
        ]);

        return back()->with('status', "Счет #{$invoice->id} отмечен как просроченный.");
    }

    public function sendReminder(TenantInvoice $invoice)
    {
        if ($invoice->status !== 'issued') {
            return back()->with('status', 'Напоминание можно отправлять только по счету со статусом issued.');
        }

        $invoice->update([
            'reminders_count' => (int) $invoice->reminders_count + 1,
            'last_reminder_at' => now(),
            'payment_comment' => trim((string) ($invoice->payment_comment ?: '') . ' [manual reminder ' . now()->format('Y-m-d H:i') . ']'),
        ]);

        return back()->with('status', "Напоминание по счету #{$invoice->id} отмечено.");
    }

    public function suspendTenant(TenantInvoice $invoice)
    {
        $invoice->tenant->update([
            'status' => 'suspended',
        ]);

        $invoice->update([
            'suspended_at' => now(),
        ]);

        return back()->with('status', "Тенант {$invoice->tenant->name} приостановлен.");
    }

    public function runBillingCycle()
    {
        $today = Carbon::today();
        $reminderBeforeDays = (int) config('billing.reminder_days_before_due', 2);
        $suspendAfterOverdueDays = (int) config('billing.suspend_after_overdue_days', 3);

        $autoReminded = 0;
        $autoOverdue = 0;
        $autoSuspended = 0;

        $reminderCandidates = TenantInvoice::query()
            ->where('status', 'issued')
            ->whereDate('due_date', '>=', $today)
            ->whereDate('due_date', '<=', $today->copy()->addDays($reminderBeforeDays))
            ->get();

        foreach ($reminderCandidates as $invoice) {
            $invoice->update([
                'reminders_count' => (int) $invoice->reminders_count + 1,
                'last_reminder_at' => now(),
                'payment_comment' => trim((string) ($invoice->payment_comment ?: '') . ' [auto reminder ' . now()->format('Y-m-d H:i') . ']'),
            ]);
            $autoReminded++;
        }

        $overdueCandidates = TenantInvoice::query()
            ->where('status', 'issued')
            ->whereDate('due_date', '<', $today)
            ->get();

        foreach ($overdueCandidates as $invoice) {
            $invoice->update([
                'status' => 'overdue',
                'overdue_marked_at' => now(),
            ]);
            $autoOverdue++;
        }

        $suspendCandidates = TenantInvoice::query()
            ->with('tenant')
            ->where('status', 'overdue')
            ->whereDate('due_date', '<=', $today->copy()->subDays($suspendAfterOverdueDays))
            ->get();

        foreach ($suspendCandidates as $invoice) {
            if ($invoice->tenant && $invoice->tenant->status !== 'suspended') {
                $invoice->tenant->update(['status' => 'suspended']);
                $invoice->update(['suspended_at' => now()]);
                $autoSuspended++;
            }
        }

        return back()->with(
            'status',
            "Billing cycle завершен: reminders={$autoReminded}, overdue={$autoOverdue}, suspended={$autoSuspended}."
        );
    }
}
