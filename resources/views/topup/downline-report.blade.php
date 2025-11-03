@extends('layouts.app')

@section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fa fa-reply"></i>  Report</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'"
            >Dashboard</span
          >
          <span class="slash">/</span>
          <span>Self Topup Report</span>
        </p>
      </div>
    </div>
  </div>
    <div class="col-sm-12 mt-3">
          <!-- Filters -->
            <form method="GET" action="{{ route('downlinetopup.report') }}" class="row">
            
                <div class="col-md-3">
                    <label>From Date</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
            
                <div class="col-md-3">
                    <label>To Date</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
            
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('downlinetopup.report') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
            </div>
              <div class="col-sm-12 mt-4 mbr-5">
                <div class="card shadow">
                  <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Self Topup Report</h5>
                  </div>
                  <div class="card-body">
                    
                    <div class="form-panel">
                        <!-- Table -->
                        <div class="table-responsive">
                           <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Member</th>
                                        <th>Plan</th>
                                        <th>Amount</th>
                                        <th>Invested At</th>
                                        <th>Close At</th>
                                        <th>Receipt</th>
                                        <th colspan="2" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($topups as $i => $topup)
                                    <tr>
                                        <td>{{ $topups->firstItem() + $i }}</td>
                                        <td>{{ $topup->user->name ?? 'N/A' }}<br><small>{{ $topup->user->user_id }}</small></td>
                                        <td>{{ $topup->plan->name }}</td>
                                        <td>₹{{ number_format($topup->amount, 2) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($topup->invested_at)->format('d M Y, h:i A') }}</td>
                                        <td>
                                           {!! $topup->closed_at ? $topup->closed_at->format('d M Y h:i A') : '<b class="text-success"><i class="fas fa-check-circle"></i> Active</b>' !!}
                                        </td>
                                        <td>
                                            <a href="{{ route('topup.receipt', $topup->id) }}" class="btn btn-sm btn-success my-1" target="_blank">
                                                Download Receipt
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ route('downagent.topup.vouchers', $topup->id) }}" class="btn btn-sm btn-info my-1">
                                                View Vouchers
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ route('downagent.topup.viewCommission', $topup->id) }}" class="btn btn-sm btn-warning my-1">
                                                View Commission
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="5" class="text-center">No records found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
            </div>
            
            <!-- Pagination -->
          <div class="mt-3">
           {{ $topups->withQueryString()->links() }}
        </div>

        </div>
    </div>
    </div>
</div>
</div>
@endsection
