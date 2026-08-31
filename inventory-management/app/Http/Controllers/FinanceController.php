<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFinancialTransactionRequest;
use App\Http\Requests\UpdateFinancialTransactionRequest;
use App\Models\FinanceCategory;
use App\Models\FinancialTransaction;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinanceController extends Controller
{
    /**
     * Show a paginated, filterable list of financial transactions.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', FinancialTransaction::class);

        $month = $request->query('month');
        $categoryId = $request->query('category');

        $query = FinancialTransaction::with('category')
            ->latest('transaction_date');

        if ($month && preg_match('/^\d{4}-\d{2}$/', $month)) {
            $query->whereYear('transaction_date', substr($month, 0, 4))
                ->whereMonth('transaction_date', (int) substr($month, 5, 2));
        }

        if ($categoryId) {
            $query->where('finance_category_id', $categoryId);
        }

        return view('finance.index', [
            'transactions' => $query->paginate(15)->withQueryString(),
            'categories' => FinanceCategory::where('is_active', true)->orderBy('name')->get(),
            'filters' => [
                'month' => $month,
                'category' => $categoryId,
            ],
            'totalExpenses' => $this->totalExpenses($month, $categoryId),
        ]);
    }

    /**
     * Show the form to record a new financial transaction.
     */
    public function create(): View
    {
        $this->authorize('create', FinancialTransaction::class);

        return view('finance.create', [
            'categories' => FinanceCategory::where('is_active', true)->orderBy('name')->get(),
            'otherCategory' => FinanceCategory::where('name', 'Other')->first(),
        ]);
    }

    /**
     * Store a newly recorded financial transaction.
     */
    public function store(StoreFinancialTransactionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        FinancialTransaction::create([
            'finance_category_id' => $validated['finance_category_id'],
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'description' => $validated['description'],
            'reference_number' => $validated['reference_number'] ?? null,
            'payment_method' => $validated['payment_method'],
            'recorded_by' => $request->user()->id,
            'attachment' => $request->hasFile('attachment')
                ? $this->attachmentDataUri($request->file('attachment'))
                : null,
        ]);

        return redirect()->route('finance.index')
            ->with('toast', ['type' => 'success', 'message' => 'Financial transaction recorded successfully.']);
    }

    /**
     * Show the form to edit an existing financial transaction.
     */
    public function edit(FinancialTransaction $transaction): View
    {
        $this->authorize('update', $transaction);

        return view('finance.edit', [
            'transaction' => $transaction,
            'categories' => FinanceCategory::where('is_active', true)->orderBy('name')->get(),
            'otherCategory' => FinanceCategory::where('name', 'Other')->first(),
        ]);
    }

    /**
     * Update an existing financial transaction.
     */
    public function update(UpdateFinancialTransactionRequest $request, FinancialTransaction $transaction): RedirectResponse
    {
        $validated = $request->validated();

        $attachment = $transaction->attachment;
        if ($request->hasFile('attachment')) {
            $attachment = $this->attachmentDataUri($request->file('attachment'));
        }

        $transaction->update([
            'finance_category_id' => $validated['finance_category_id'],
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'description' => $validated['description'],
            'reference_number' => $validated['reference_number'] ?? null,
            'payment_method' => $validated['payment_method'],
            'attachment' => $attachment,
        ]);

        return redirect()->route('finance.index')
            ->with('toast', ['type' => 'success', 'message' => 'Financial transaction updated successfully.']);
    }

    /**
     * Stream the stored base64 attachment to the browser so it can be viewed or downloaded.
     */
    public function download(FinancialTransaction $transaction): StreamedResponse
    {
        $this->authorize('view', $transaction);

        abort_if(! $transaction->attachment, 404);

        [$meta, $data] = explode(',', $transaction->attachment, 2) + [null, null];

        abort_if($data === null || ! preg_match('/data:([^;]+);base64/', $meta, $mime), 404);

        $contentType = $mime[1] ?: 'application/octet-stream';
        $extension = $this->extensionFor($contentType);
        $filename = 'transaction-'.$transaction->id.($extension ? '.'.$extension : '');

        return response()->streamDownload(function () use ($data) {
            echo base64_decode($data, true) ?: '';
        }, $filename, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }

    /**
     * Delete a financial transaction after confirming the current user's password.
     */
    public function destroy(Request $request, FinancialTransaction $transaction): RedirectResponse
    {
        $this->authorize('delete', $transaction);

        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Hash::check($validated['password'], $request->user()->password)) {
            return back()
                ->with('toast', ['type' => 'error', 'message' => 'The password you entered is incorrect.']);
        }

        $transaction->delete();

        return redirect()->route('finance.index')
            ->with('toast', ['type' => 'success', 'message' => 'Financial transaction deleted successfully.']);
    }

    /**
     * Encode an uploaded file as a base64 data URI for storage in the database.
     *
     * @param  UploadedFile  $file
     */
    private function attachmentDataUri($file): string
    {
        $mime = $file->getMimeType() ?: 'application/octet-stream';

        return 'data:'.$mime.';base64,'.base64_encode($file->get());
    }

    /**
     * Return a sensible file extension for a given MIME type, or null if unknown.
     */
    private function extensionFor(string $mime): ?string
    {
        return [
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            'image/bmp' => 'bmp',
            'image/svg+xml' => 'svg',
            'image/avif' => 'avif',
            'image/tiff' => 'tiff',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'application/vnd.ms-excel' => 'xls',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
        ][$mime] ?? null;
    }

    /**
     * Show a monthly financial report aggregated by category.
     */
    public function report(Request $request): View
    {
        $this->authorize('report', FinancialTransaction::class);

        $month = $request->query('month');
        if (! $month || ! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }

        [$year, $monthNumber] = array_map('intval', explode('-', $month));

        $transactions = FinancialTransaction::with('category')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $monthNumber)
            ->orderBy('transaction_date')
            ->get();

        $byCategory = $transactions->groupBy('finance_category_id')->map(function ($group) {
            return [
                'category' => $group->first()->category?->name ?? 'Uncategorized',
                'count' => $group->count(),
                'total' => (float) $group->sum('amount'),
            ];
        })->values()->sortByDesc('total')->values();

        $totalExpenses = (float) $transactions->sum('amount');

        return view('finance.report', [
            'monthLabel' => CarbonImmutable::createFromDate($year, $monthNumber, 1)->format('F Y'),
            'month' => $month,
            'transactions' => $transactions,
            'byCategory' => $byCategory,
            'totalExpenses' => $totalExpenses,
            'monthlyExpenditure' => $totalExpenses,
        ]);
    }

    /**
     * Show a graphical analytics page with monthly and yearly charts.
     */
    public function analytics(Request $request): View
    {
        $this->authorize('report', FinancialTransaction::class);

        $selectedYear = (int) $request->query('year', now()->year);

        $transactions = FinancialTransaction::with('category')->get();

        $availableYears = $transactions
            ->pluck('transaction_date')
            ->filter()
            ->map->format('Y')
            ->map(fn (string $y) => (int) $y)
            ->unique()
            ->sort()
            ->values()
            ->all();

        if ($selectedYear < 2000 || $selectedYear > (int) now()->year + 1) {
            $selectedYear = (int) now()->year;
        }

        $availableYears = array_values(array_unique(array_merge($availableYears, [$selectedYear, (int) now()->year])));
        sort($availableYears);

        $yearTransactions = $transactions->filter(
            fn ($transaction) => $transaction->transaction_date?->year === $selectedYear,
        );

        $monthlyTotals = [];
        foreach (range(1, 12) as $month) {
            $monthlyTotals[$month] = round(
                $yearTransactions
                    ->filter(fn ($t) => $t->transaction_date?->month === $month)
                    ->sum('amount'),
                2,
            );
        }

        $categoryTotals = $yearTransactions
            ->groupBy('finance_category_id')
            ->map(fn ($group) => [
                'label' => $group->first()->category?->name ?? 'Uncategorized',
                'value' => round((float) $group->sum('amount'), 2),
            ])
            ->values()
            ->all();

        $payMethodLabels = [
            FinancialTransaction::PAYMENT_CASH => 'Cash',
            FinancialTransaction::PAYMENT_BANK => 'Bank',
            FinancialTransaction::PAYMENT_MOBILE => 'Mobile money',
            FinancialTransaction::PAYMENT_OTHER => 'Other',
        ];

        $payMethodTotals = $yearTransactions
            ->groupBy('payment_method')
            ->map(fn ($group) => [
                'label' => $payMethodLabels[$group->first()->payment_method] ?? ucfirst((string) $group->first()->payment_method),
                'value' => round((float) $group->sum('amount'), 2),
                'count' => $group->count(),
            ])
            ->values()
            ->sortByDesc('value')
            ->values()
            ->all();

        $largestTransaction = $yearTransactions->sortByDesc('amount')->first();
        $transactionCount = $yearTransactions->count();
        $averageTransaction = $transactionCount > 0
            ? round((float) $yearTransactions->sum('amount') / $transactionCount, 2)
            : 0;
        $busiestMonth = null;
        if ($monthlyTotals) {
            $peak = collect($monthlyTotals)->sortDesc()->first();
            if ($peak > 0) {
                $busiestMonth = [
                    'month' => CarbonImmutable::createFromFormat('n', (string) array_keys($monthlyTotals, $peak)[0])->format('F'),
                    'total' => round($peak, 2),
                ];
            }
        }

        return view('finance.analytics', [
            'year' => $selectedYear,
            'years' => $availableYears,
            'monthlyTotals' => $monthlyTotals,
            'categoryTotals' => $categoryTotals,
            'payMethodTotals' => $payMethodTotals,
            'largestTransaction' => $largestTransaction,
            'averageTransaction' => $averageTransaction,
            'transactionCount' => $transactionCount,
            'busiestMonth' => $busiestMonth,
            'yearTotal' => round(array_sum($monthlyTotals), 2),
        ]);
    }

    /**
     * Compute the total expense value for the given filters.
     */
    private function totalExpenses(?string $month, ?string $categoryId): float
    {
        $query = FinancialTransaction::query();

        if ($month && preg_match('/^\d{4}-\d{2}$/', $month)) {
            $query->whereYear('transaction_date', substr($month, 0, 4))
                ->whereMonth('transaction_date', (int) substr($month, 5, 2));
        }

        if ($categoryId) {
            $query->where('finance_category_id', $categoryId);
        }

        return (float) $query->sum('amount');
    }
}
