<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', 'string', 'in:daily,weekly,monthly'],
        ]);
        $type = $validated['type'] ?? null;

        $query = Loan::query()
            ->with('debtor')
            ->withSum('paymentSchedules', 'balance');

        if ($type !== null) {
            $query->where('type', $type);
        }

        $loans = $query
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('loans.index', ['loans' => $loans, 'type' => $type]);
    }

    public function show(Loan $loan): RedirectResponse
    {
        return redirect()->route('debtors.show', $loan->debtor);
    }
}
