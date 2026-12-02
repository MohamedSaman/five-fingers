<div class="container-fluid py-4">
    {{-- Page Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1 fw-bold">
                                <i class="bi bi-calendar-check me-2" style="color: var(--gold);"></i>Register Report - {{ \Carbon\Carbon::parse($sessionDate)->format('d/m/Y') }}
                            </h4>
                            <p class="text-muted mb-0">
                                <small>Cashier: {{ $session->user->name ?? 'N/A' }} | Session Date: {{ \Carbon\Carbon::parse($sessionDate)->format('l, F d, Y') }}</small>
                            </p>
                        </div>
                        <button class="btn btn-outline-secondary" wire:click="goBack">
                            <i class="bi bi-arrow-left me-1"></i>Back to List
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row mb-4">
        {{-- Cash in Hand --}}
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <h2 class="mb-1 fw-bold text-info">Rs. {{ number_format($cashInHand, 2) }}</h2>
                    <p class="mb-0 text-uppercase fw-semibold text-muted small" style="letter-spacing: 1px;">CASH IN HAND</p>
                </div>
            </div>
        </div>

        {{-- Cash Sales --}}
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <h2 class="mb-1 fw-bold text-success">Rs. {{ number_format($cashSales, 2) }}</h2>
                    <p class="mb-0 text-uppercase fw-semibold text-muted small" style="letter-spacing: 1px;">CASH SALES</p>
                </div>
            </div>
        </div>

        {{-- Cash Late Payments --}}
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <h2 class="mb-1 fw-bold text-warning">Rs. {{ number_format($lateCashPayments, 2) }}</h2>
                    <p class="mb-0 text-uppercase fw-semibold text-muted small" style="letter-spacing: 1px;">CASH LATE PAYMENTS</p>
                </div>
            </div>
        </div>
    </div>
    {{-- Second Row of Cards --}}
    <div class="row mb-4">
        {{-- Expenses --}}
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <h2 class="mb-1 fw-bold text-danger">Rs. {{ number_format($expenses, 2) }}</h2>
                    <p class="mb-0 text-uppercase fw-semibold text-muted small" style="letter-spacing: 1px;">EXPENSES</p>
                </div>
            </div>
        </div>

        {{-- Returns --}}
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <h2 class="mb-1 fw-bold text-danger">Rs. {{ number_format($returns, 2) }}</h2>
                    <p class="mb-0 text-uppercase fw-semibold text-muted small" style="letter-spacing: 1px;">RETURNS</p>
                </div>
            </div>
        </div>

        {{-- Cash Deposit --}}
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <h2 class="mb-1 fw-bold" style="color: var(--gold);">Rs. {{ number_format($cashDeposit, 2) }}</h2>
                    <p class="mb-0 text-uppercase fw-semibold text-muted small" style="letter-spacing: 1px;">CASH DEPOSIT</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Current Cash Card --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm" style="background: var(--gold-dim); border: 1px solid var(--border-gold);">
                <div class="card-body text-center py-4">
                    <h1 class="mb-1 fw-bold display-5" style="color: var(--gold);">Rs. {{ number_format($currentCash, 2) }}</h1>
                    <p class="mb-0 text-uppercase fw-bold small text-muted" style="letter-spacing: 2px;">CURRENT CASH</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Cash Sales List --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-cash-coin me-2" style="color: var(--gold);"></i>Cash Sales
                    </h5>
                </div>
                <div class="card-body p-0 overflow-auto">
                    @if($cashPayments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 80px;">INV. NO</th>
                                    <th style="width: 150px;">PAY. REF.</th>
                                    <th>CUSTOMER NAME</th>
                                    <th class="text-center" style="width: 150px;">INV. DATE</th>
                                    <th class="text-center" style="width: 150px;">PAY. DATE</th>
                                    <th class="text-end" style="width: 120px;">PAID</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cashPayments as $payment)
                                <tr>
                                    <td class="text-center">
                                        <span class="badge bg-primary">{{ $payment->sale->invoice_number ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $payment->payment_reference ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $payment->sale->customer->name ?? 'N/A' }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <small>{{ $payment->sale->created_at ? $payment->sale->created_at->format('Y-m-d H:i:s') : 'N/A' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <small>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d H:i:s') : 'N/A' }}</small>
                                    </td>
                                    <td class="text-end">
                                        <strong class="text-success">Rs.{{ number_format($payment->amount, 2) }}</strong>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="5" class="text-end">TOTAL:</th>
                                    <th class="text-end">
                                        <strong class="text-success fs-5">Rs.{{ number_format($cashPayments->sum('amount'), 2) }}</strong>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="card-footer bg-white">
                        {{ $cashPayments->links() }}
                    </div>
                    @else
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-inbox display-4 d-block mb-2"></i>
                        <p>No cash sales found for this day</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>