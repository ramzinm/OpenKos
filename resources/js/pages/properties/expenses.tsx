import type { TableColumn } from '@/components/data-table';
import { StatusBadge } from '@/components/shared/status-badge';
import { WorkspaceTable } from '@/components/shared/workspace-table';
import { formatDate, formatPrice } from '@/lib/formatters';
import { t } from '@/lib/i18n';
import properties from '@/routes/properties';
import type { Expense, PropertyExpensesPageProps } from '@/types';
import { PropertyLayout } from './layout';

const columns: TableColumn<Expense>[] = [
    {
        key: 'expense_date',
        label: 'Date',
        sortable: true,
        className: 'text-muted-foreground tabular-nums',
        render: (expense) => formatDate(expense.expense_date),
    },
    {
        key: 'unit_name',
        label: 'Unit',
        className: 'font-medium',
        render: (expense) => expense.unit?.name ?? 'Property-level',
    },
    {
        key: 'category_name',
        label: 'Category',
        render: (expense) => expense.category?.label ?? '—',
    },
    {
        key: 'vendor',
        label: 'Vendor',
        render: (expense) => expense.vendor ?? '—',
    },
    {
        key: 'amount',
        label: 'Amount',
        sortable: true,
        className: 'tabular-nums',
        render: (expense) => formatPrice(expense.amount, expense.currency),
    },
    {
        key: 'status',
        label: 'Status',
        sortable: true,
        render: (expense) => (
            <StatusBadge domain="expense" value={expense.status} />
        ),
    },
];

export default function PropertyExpenses({
    property,
    expenses,
    sort = '-expense_date',
    search = '',
    status = 'active',
    per_page = 15,
    table,
}: PropertyExpensesPageProps) {
    return (
        <PropertyLayout property={property} activeTab="expenses">
            <div className="space-y-4">
                <WorkspaceTable
                    url={properties.workspace.expenses.url(property)}
                    noun="expenses"
                    rows={expenses}
                    columns={columns}
                    tableMeta={table}
                    sort={sort}
                    search={search}
                    perPage={per_page}
                    filterValues={{ status }}
                    defaultSort="-expense_date"
                    searchPlaceholder="Search by unit, category, or vendor..."
                    emptyMessage="No expenses recorded for this property yet."
                />
            </div>
        </PropertyLayout>
    );
}