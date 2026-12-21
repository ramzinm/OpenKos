<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use App\Models\MaintenanceTicket;
use App\Models\Property;
use App\Models\Unit;
use App\Tables\Column;
use App\Tables\Filter;
use App\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UnitExpensesController extends Controller
{
    public function __invoke(Request $request, Property $property, Unit $unit): Response
    {
        $this->authorize('view', $unit);

        $table = Table::make()
            ->columns([
                Column::make('expense_date', 'Date')->sortable(),

                Column::make('category_name', 'Category')
                    ->sortable(fn (Builder $query, string $direction) => $query->orderBy(
                        ExpenseCategory::select('label')->whereColumn(
                            'expense_categories.id',
                            'expenses.expense_category_id',
                        ),
                        $direction,
                    ))
                    ->searchable(fn (Builder $query, string $search) => $query->orWhereHas(
                        'category',
                        fn (Builder $categoryQuery) => $categoryQuery->whereRaw(
                            'lower(label) like ?',
                            ['%'.mb_strtolower($search).'%'],
                        ),
                    )),

                Column::make('vendor', 'Vendor')->sortable()->searchable(),

                Column::make('amount', 'Amount')->sortable(),

                Column::make('status', 'Status')->sortable(),
            ])
            ->filters([
                Filter::select('status', 'Status', ['active', 'voided'])
                    ->query(fn (Builder $query, string $value) => $query->where('expenses.status', $value)),
            ])
            ->defaultSort('-expense_date');

        $query = $unit->expenses()
            ->with('category:id,label');

        $result = $table->paginate($query, $request, 'expenses');

        return Inertia::render('properties/units/expenses', [
            ...$result,
            'property' => $property,
            'unit' => $unit,
        ]);
    }
}
