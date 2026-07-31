<?php

return [
    'default_monthly_amount_kzt' => (int) env('DEFAULT_MONTHLY_AMOUNT_KZT', 30000),
    'reminder_days_before_due' => (int) env('BILLING_REMINDER_DAYS_BEFORE_DUE', 2),
    'suspend_after_overdue_days' => (int) env('BILLING_SUSPEND_AFTER_OVERDUE_DAYS', 3),
];
