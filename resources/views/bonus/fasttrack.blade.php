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
          <span>Global Fast Track Bonus</span>
        </p>
      </div>
    </div>
  </div>

  <div class="col-sm-12 mt-4 mbr-5">
    <div class="card shadow">
      <div class="card-header bg-success text-white">
        <h5 class="mb-0">Global Fast Track Bonus Report</h5>
      </div>
      <div class="card-body">
        <div class="form-panel">

        

          <!-- Table -->
          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Date</th>
                  <th>Bonus Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($bonuses as $index => $bonus)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($bonus->bonus_date)->format('d M Y') }}</td>
                    <td>₹{{ number_format($bonus->amount, 2) }}</td>
                    <td>
                      <span class="badge bg-success">
                        <i class="fas fa-check-circle"></i> Credited
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="text-center">No bonus records found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection
