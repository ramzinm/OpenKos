<?php

namespace App\Actions\Maintenance;

use App\Enums\MaintenanceStatus;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\MaintenanceTicket;
use App\Services\Settings\InstallationCurrencySettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AddMaintenanceExpense
{
    public function __construct(
        private InstallationCurrencySettings $currencies,
    ) {}

    public function execute(MaintenanceTicket $ticket): Expense
    {
        return DB::transaction(function () use ($ticket): Expense {
            $ticket = MaintenanceTicket::query()
                ->lockForUpdate()
                ->findOrFail($ticket->id);

            // Return the existing expense if this ticket was already converted.
            $existingExpense = Expense::query()
                ->where('maintenance_ticket_id', $ticket->id)
                ->first();

            if ($existingExpense) {
                return $existingExpense;
            }

            if ($ticket->status !== MaintenanceStatus::Resolved) {
                throw ValidationException::withMessages([
                    'ticket' => __('Only resolved tickets can be added to expenses.'),
                ]);
            }

            if ($ticket->cost === null || (float) $ticket->cost <= 0) {
                throw ValidationException::withMessages([
                    'cost' => __('A valid maintenance cost is required.'),
                ]);
            }

            if ($ticket->resolved_at === null) {
                throw ValidationException::withMessages([
                    'resolved_at' => __('The ticket must have a resolution date.'),
                ]);
            }

            $category = ExpenseCategory::query()
                ->where('slug', 'maintenance')
                ->firstOrFail();

            return Expense::create([
                'property_id' => $ticket->property_id,
                'unit_id' => $ticket->unit_id,
                'expense_category_id' => $category->id,
                'maintenance_ticket_id' => $ticket->id,
                'amount' => $ticket->cost,
                'currency' => $this->currencies->default(),
                'expense_date' => $ticket->resolved_at->toDateString(),
                'description' => $ticket->title,
                'notes' => $ticket->resolution_notes,
            ]);
        });
    }
}
