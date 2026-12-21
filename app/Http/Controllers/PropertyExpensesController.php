<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use App\Models\Property;
use App\Models\Unit;
use App\Tables\Column;
use App\Tables\Filter;
use App\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class PropertyExpensesController extends Controller
{
    public function __invoke(Request $request, Property $property): Response
    {
        $this->authorize('view', $property);

        $table = Table::make()
            ->columns([
                Column::make('expense_date', 'Date')->sortable(),

                Column::make('unit_name', 'Unit')
                    ->sortable(fn (Builder $query, string $direction) => $query->orderBy(
                        Unit::select('name')->whereColumn('units.id', 'expenses.unit_id'),
                        $direction,
                    ))
                    ->searchable(fn (Builder $query, string $search) => $query->orWhereHas(
                        'unit',
                        fn (Builder $unitQuery) => $unitQuery->whereRaw(
                            'lower(name) like ?',
                            ['%'.mb_strtolower($search).'%'],
                        ),
                    )),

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

        $query = $property->expenses()
            ->with([
                'unit:id,name',
                'category:id,label',
            ]);

        $result = $table->paginate($query, $request, 'expenses');

        return Inertia::render('properties/expenses', [
            ...$result,
            'property' => Property::withWorkspaceStats()
                ->with('activePropertyRates')
                ->findOrFail($property->id),
        ]);
    }
}