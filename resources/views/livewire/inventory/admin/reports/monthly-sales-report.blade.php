<div class="card shadow-sm border-0">
    <div class="card-header border-0 py-3">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <button type="button" class="btn btn-outline-secondary btn-sm" wire:click="previousYear">
                <i class="bi bi-chevron-left"></i> Previous
            </button>
            
            <div class="d-flex align-items-center gap-3 flex-wrap justify-content-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle p-2" style="width: 40px; height: 40px; background: var(--gold-dim); display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-calendar-month" style="font-size: 1.15rem; color: var(--gold);"></i>
                    </div>
                    <h5 class="mb-0 fw-bold">Monthly Sales Report</h5>
                </div>
                <select class="form-select form-select-sm" style="width: 120px; font-weight: 600;" wire:model.live="monthlyYear">
                    @php
                        // Start year is 2025, show from 2025 to current year + 1
                        $startYear = 2025;
                        $currentYear = now()->year;
                        $endYear = $currentYear + 1;
                        
                        // Determine display range: from startYear to endYear
                        $displayStartYear = $startYear;
                        $displayEndYear = $endYear;
                    @endphp
                    @for($year = $displayStartYear; $year <= $displayEndYear; $year++)
                    <option value="{{ $year }}">{{ $year }}</option>
                    @endfor
                </select>
            </div>
            
            <button type="button" class="btn btn-outline-secondary btn-sm" wire:click="nextYear" {{ !$this->canNavigateNextYear() ? 'disabled' : '' }}>
                Next <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>

    <div class="card-body p-3">
        <!-- Card View - All 12 Months -->
        <div class="row g-3">
            @php
                // Helper function to get month name
                $monthNames = [
                    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                    5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                    9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                ];
                
                // Create a map of existing data by month - use correct column name
                $dataMap = [];
                foreach($data as $item) {
                    $monthNum = (int)$item->month;  // Database returns 'month' column, not 'month_number'
                    $yearNum = (int)$item->year;
                    // Create composite key to ensure we filter by correct year too
                    $key = $yearNum . '-' . $monthNum;
                    $dataMap[$key] = $item;
                }
                
                $currentYear = (int)($monthlyYear ?? now()->year);
                $nextYear = $currentYear + 1;
            @endphp
            
            @for($month = 1; $month <= 12; $month++)
                @php
                    // Look up data with year-month key
                    $dataKey = $currentYear . '-' . $month;
                    $item = $dataMap[$dataKey] ?? null;
                    $daysInMonth = \Carbon\Carbon::createFromDate($currentYear, $month, 1)->daysInMonth;
                    $monthDate = \Carbon\Carbon::createFromDate($currentYear, $month, 1);
                    $upcomingDays = $monthDate->diffInDays(\Carbon\Carbon::now());
                    if($monthDate > \Carbon\Carbon::now()) {
                        $upcomingDays = ceil($upcomingDays);
                    }
                @endphp
                
                <div class="col-lg-2 col-md-4 col-sm-6 col-12">
                    <div class="card h-100 shadow-sm hover-lift">
                        <div class="card-header py-2 px-3" style="background: @if($item) var(--gold-dim); border-bottom: 2px solid var(--gold); @else var(--panel-2); border-bottom: 1px solid var(--border); @endif">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-semibold" style="font-size: 0.85rem; color: @if($item) var(--gold); @else var(--muted); @endif">{{ $monthNames[$month] }}</h6>
                                <span class="badge @if($item) bg-primary @else bg-secondary @endif">{{ $currentYear }}</span>
                            </div>
                        </div>
                        
                        @if($item)
                            <!-- Data Available -->
                            <div class="card-body p-2">
                                <div class="mb-2 p-2 rounded-2" style="background: var(--panel-2); border-left: 3px solid var(--green);">
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="bi bi-graph-up-arrow me-2 text-success" style="font-size: 0.85rem;"></i>
                                        <small class="fw-medium text-muted" style="font-size: 0.72rem;">Total Sales</small>
                                    </div>
                                    <strong class="d-block text-success" style="font-size: 0.88rem;">Rs.{{ number_format($item->grand_total ?? 0, 2) }}</strong>
                                </div>
                                <div class="mb-2 p-2 rounded-2" style="background: var(--panel-2); border-left: 3px solid var(--red);">
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="bi bi-arrow-return-left me-2 text-danger" style="font-size: 0.85rem;"></i>
                                        <small class="fw-medium text-muted" style="font-size: 0.72rem;">Returns</small>
                                    </div>
                                    <strong class="d-block text-danger" style="font-size: 0.88rem;">Rs.{{ number_format($item->return_total ?? 0, 2) }}</strong>
                                </div>
                                <div class="mb-2 p-2 rounded-2" style="background: var(--panel-2); border-left: 3px solid var(--amber);">
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="bi bi-percent me-2 text-warning" style="font-size: 0.85rem;"></i>
                                        <small class="fw-medium text-muted" style="font-size: 0.72rem;">Discount</small>
                                    </div>
                                    <strong class="d-block text-warning" style="font-size: 0.88rem;">Rs.{{ number_format($item->total_discount ?? 0, 2) }}</strong>
                                </div>
                                <div class="mb-2 p-2 rounded-2" style="background: var(--panel-2); border-left: 3px solid var(--blue);">
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="bi bi-arrow-left-right me-2 text-info" style="font-size: 0.85rem;"></i>
                                        <small class="fw-medium text-muted" style="font-size: 0.72rem;">Payment Adjust</small>
                                    </div>
                                    <strong class="d-block text-info" style="font-size: 0.88rem;">Rs.{{ number_format($item->payment_adjustment ?? 0, 2) }}</strong>
                                </div>
                                <div class="p-2 rounded-2" style="background: var(--gold-dim); border: 1px solid var(--border-gold);">
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="bi bi-wallet2 me-2" style="font-size: 0.85rem; color: var(--gold);"></i>
                                        <small class="fw-medium" style="font-size: 0.72rem; color: var(--gold);">Net Total</small>
                                    </div>
                                    <strong class="d-block" style="font-size: 0.95rem; color: var(--gold);">Rs.{{ number_format(($item->grand_total ?? 0) - ($item->return_total ?? 0), 2) }}</strong>
                                </div>
                            </div>
                        @else
                            <!-- No Data - Shop Closed -->
                            <div class="card-body p-3 d-flex flex-column align-items-center justify-content-center" style="min-height: 250px;">
                                <div class="mb-3 text-center">
                                    <i class="bi bi-shop-window text-muted" style="font-size: 2.2rem; opacity: 0.5;"></i>
                                </div>
                                <h6 class="fw-bold mb-1 text-muted" style="font-size: 0.85rem;">No Activity</h6>
                                <p class="text-muted mb-3" style="font-size: 0.75rem; text-align: center;">No sales recorded</p>
                                
                                @php
                                    $nextMonthDate = \Carbon\Carbon::createFromDate($currentYear, $month, 1);
                                    $isUpcoming = $nextMonthDate > \Carbon\Carbon::now();
                                @endphp
                                
                                @if($isUpcoming)
                                    <div class="p-2 rounded-2 w-100" style="background: var(--blue-dim); border-left: 3px solid var(--blue);">
                                        <small class="text-info fw-medium" style="font-size: 0.7rem;">
                                            <i class="bi bi-calendar-event"></i> Upcoming Month
                                        </small>
                                        <p class="text-muted mb-0 mt-1" style="font-size: 0.72rem;">
                                            {{ $daysInMonth }} days
                                        </p>
                                    </div>
                                @else
                                    <div class="p-2 rounded-2 w-100" style="background: var(--panel-2); border-left: 3px solid var(--border);">
                                        <small class="text-muted fw-medium" style="font-size: 0.7rem;">
                                            <i class="bi bi-clock-history"></i> Past Month
                                        </small>
                                        <p class="text-muted mb-0 mt-1" style="font-size: 0.72rem;">
                                            No activity recorded
                                        </p>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endfor
        </div>
        
        <!-- Next Year Preview -->
        @php
            $startYear = 2025;
            $currentYear = now()->year;
            $nextYearDisplay = $currentYear + 1;
            // Only show preview if current selected year is not already the last year
            $showPreview = (int)$monthlyYear < $nextYearDisplay;
        @endphp
        
        @if($showPreview)
        <div class="mt-4 pt-3 border-top">
            <h6 class="fw-bold mb-3" style="color: var(--gold); font-size: 1rem;">
                <i class="bi bi-arrow-right-circle me-1"></i> {{ (int)$monthlyYear + 1 }} - Next Year
            </h6>
            <div class="row g-2">
                @for($month = 1; $month <= 3; $month++)
                    @php
                        $nextYearDate = \Carbon\Carbon::createFromDate((int)$monthlyYear + 1, $month, 1);
                        $daysInMonth = $nextYearDate->daysInMonth;
                    @endphp
                    <div class="col-lg-2 col-md-4 col-sm-6 col-12">
                        <div class="card border-0 shadow-sm" style="background: var(--panel-2); min-height: 160px; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 20px; text-align: center;">
                            <i class="bi bi-calendar3 mb-2" style="font-size: 1.8rem; color: var(--gold);"></i>
                            <h6 class="fw-bold mb-1">{{ $monthNames[$month] }}</h6>
                            <p class="text-muted mb-0" style="font-size: 0.75rem;">
                                <small>{{ $daysInMonth }} days</small><br>
                                <small style="color: var(--gold);">{{ $nextYearDate->format('M d, Y') }}</small>
                            </p>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .hover-lift {
        transition: all 0.2s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-3px);
        border-color: var(--border-gold) !important;
    }
</style>
