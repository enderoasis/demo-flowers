<?php

namespace App\Filament\MissionControl\Resources\TenantInvoices\Pages;

use App\Filament\MissionControl\Resources\TenantInvoices\TenantInvoiceResource;
use App\Models\TenantInvoice;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListTenantInvoices extends ListRecords
{
    protected static string $resource = TenantInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('runBillingCycle')
                ->label('Запустить billing cycle')
                ->icon('heroicon-o-arrow-path')
                ->requiresConfirmation()
                ->action(function (): void {
                    $today = Carbon::today();
                    $reminderBeforeDays = (int) config('billing.reminder_days_before_due', 2);
                    $suspendAfterOverdueDays = (int) config('billing.suspend_after_overdue_days', 3);

                    $autoReminded = 0;
                    $autoOverdue = 0;
                    $autoSuspended = 0;

                    foreach (TenantInvoice::query()
                        ->where('status', 'issued')
                        ->whereDate('due_date', '>=', $today)
                        ->whereDate('due_date', '<=', $today->copy()->addDays($reminderBeforeDays))
                        ->get() as $invoice) {
                        $invoice->update([
                            'reminders_count' => (int) $invoice->reminders_count + 1,
                            'last_reminder_at' => now(),
                            'payment_comment' => trim((string) ($invoice->payment_comment ?: '') . ' [auto reminder ' . now()->format('Y-m-d H:i') . ']'),
                        ]);
                        $autoReminded++;
                    }

                    foreach (TenantInvoice::query()
                        ->where('status', 'issued')
                        ->whereDate('due_date', '<', $today)
                        ->get() as $invoice) {
                        $invoice->update([
                            'status' => 'overdue',
                            'overdue_marked_at' => now(),
                        ]);
                        $autoOverdue++;
                    }

                    foreach (TenantInvoice::query()
                        ->with('tenant')
                        ->where('status', 'overdue')
                        ->whereDate('due_date', '<=', $today->copy()->subDays($suspendAfterOverdueDays))
                        ->get() as $invoice) {
                        if ($invoice->tenant && $invoice->tenant->status !== 'suspended') {
                            $invoice->tenant->update(['status' => 'suspended']);
                            $invoice->update(['suspended_at' => now()]);
                            $autoSuspended++;
                        }
                    }

                    Notification::make()
                        ->title('Billing cycle завершен')
                        ->body("reminders={$autoReminded}, overdue={$autoOverdue}, suspended={$autoSuspended}")
                        ->success()
                        ->send();
                }),
            CreateAction::make(),
        ];
    }
}
