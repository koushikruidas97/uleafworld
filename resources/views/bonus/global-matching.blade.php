@extends('layouts.app')

@section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fa fa-reply"></i> Report</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
          <span class="slash">/</span>
          <span>Global Matching Bonus</span>
        </p>
      </div>
    </div>
  </div>

  <div class="col-sm-12 mt-4 mb-5">
    <div class="card shadow">
      <div class="card-header bg-success text-white">
        <h5 class="mb-0">Global Matching Bonus Report</h5>
      </div>
      <div class="card-body">
        <div class="form-panel">
          <!-- Table -->
          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Bonus Date</th>
                  <th>Points (UP)</th>
                  <th>Amount (₹)</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($bonuses as $index => $bonus)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($bonus->bonus_date)->format('d M Y h:i A') }}</td>
                    <td>{{ $bonus->points }}</td>
                    <td>₹{{ number_format($bonus->amount, 2) }}</td>
                    <td>
                      @if($bonus->amount >= 10000)
                        <span class="badge bg-danger">Capping Reached</span>
                      @else
                        <span class="badge bg-success">Active</span>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center">No matching bonus records found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <!-- End Table -->
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
