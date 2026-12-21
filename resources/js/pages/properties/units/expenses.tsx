import type { TableColumn } from '@/components/data-table';
import { StatusBadge } from '@/components/shared/status-badge';
import { WorkspaceTable } from '@/components/shared/workspace-table';
import { formatDate, formatPrice } from '@/lib/formatters';
import type {
    Expense,
    PaginatedData,
    TableMeta,
    WorkspaceUnit,
} from '@/types';
import { UnitLayout } from './layout';

const columns: TableColumn<Expense>[] = [
    {
        key: 'expense_date',
        label: 'Date',
        sortable: true,
        className: 'text-muted-foreground tabular-nums',
        render: (expense) => formatDate(expense.expense_date),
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
        render: (expense) =>
            formatPrice(expense.amount, expense.currency),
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

export default function UnitExpenses({
    property,
    unit,
    expenses,
    sort = '-expense_date',
    search = '',
    status = 'active',
    per_page = 15,
    table,
}: {
    property: { id: number; slug: string; name: string };
    unit: WorkspaceUnit;
    expenses: PaginatedData<Expense>;
    sort?: string;
    search?: string;
    status?: string;
    per_page?: number;
    table: TableMeta;
}) {
    return (
        <UnitLayout property={property} unit={unit} activeTab="expenses">
            <WorkspaceTable
                url={`/properties/${property.slug}/units/${unit.slug}/expenses`}
                noun="expenses"
                rows={expenses}
                columns={columns}
                tableMeta={table}
                sort={sort}
                search={search}
                perPage={per_page}
                filterValues={{ status }}
                defaultSort="-expense_date"
                searchPlaceholder="Search by category or vendor..."
                emptyMessage="No expenses recorded for this unit yet."
            />
        </UnitLayout>
    );
}