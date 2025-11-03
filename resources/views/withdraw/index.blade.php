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
          <span>Withdraw Report</span>
        </p>
      </div>
    </div>
  </div>
    <div class="col-sm-12 mt-3">
          <!-- Filters -->
            <form method="GET" action="{{ route('withdraw.index') }}" class="row">
                <div class="col-md-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">-- All --</option>
                        <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status')=='approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status')=='rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
            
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
                    <a href="{{ route('withdraw.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
            </div>
  <div class="col-sm-12 mt-4 mbr-5">
    <div class="card shadow">
      <div class="card-header bg-danger text-white">
        <h5 class="mb-0">Withdraw Report</h5>
      </div>
      <div class="card-body">
        
        <div class="form-panel">
            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Wallet</th>
                            <th>Amount</th>
                            <th>Bank Name</th>
                            <th>A/c Name</th>
                            <th>A/c No</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($withdrawals as $key => $withdraw)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($withdraw->created_at)->format('d M Y') }}</td>
                            <td>{{ ucfirst($withdraw->wallet_name) }}</td>
                            <td>₹ {{ number_format($withdraw->amount, 2) }}</td>
                            <td>{{ $withdraw->bank_name }}</td>
                            <td>{{ $withdraw->acc_name }}</td>
                            <td>{{ $withdraw->acc_no }}</td>
                            <td>
                                <span class="badge 
                                        @if($withdraw->status == 'approved') bg-success
                                        @elseif($withdraw->status == 'rejected') bg-danger
                                        @else bg-warning
                                        @endif
                                    ">
                                    {{ ucfirst($withdraw->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No withdrawal requests found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="mt-3">
                {{ $withdrawals->withQueryString()->links() }}
            </div>
        </div>
    </div>
    </div>
</div>
</div>
@endsection
