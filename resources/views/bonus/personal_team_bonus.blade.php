@extends('layouts.app')

@section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fa fa-reply"></i> Bonus</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
          <span class="slash">/</span>
          <span>Personal Team Bonus</span>
        </p>
      </div>
    </div>
  </div>

  <div class="col-sm-12 mt-4 mbr-5">
    <div class="card shadow">
      <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Personal Team Bonus</h5>
      </div>

      <div class="card-body">
        <!-- 🔍 Date Filter -->
        <form method="GET" action="{{ route('personal.team.bonus') }}" class="mb-4">
          <div class="row align-items-end">
            <div class="col-md-3">
              <label for="from" class="form-label fw-semibold">From Date</label>
              <input type="date" id="from" name="from" class="form-control" value="{{ request('from') }}">
            </div>
            <div class="col-md-3">
              <label for="to" class="form-label fw-semibold">To Date</label>
              <input type="date" id="to" name="to" class="form-control" value="{{ request('to') }}">
            </div>
            <div class="col-md-3">
              <button type="submit" class="btn btn-primary w-100">
                <i class="fa fa-filter"></i> Filter
              </button>
            </div>
            <div class="col-md-3">
              <a href="{{ route('personal.team.bonus') }}" class="btn btn-secondary w-100">
                <i class="fa fa-refresh"></i> Reset
              </a>
            </div>
          </div>
        </form>

        <!-- 💰 Total Bonus Summary -->
        <div class="alert alert-success text-center fw-bold mb-4 shadow-sm" style="font-size: 1.2rem; border-radius: 8px;">
          Total Personal Team Bonus: ₹ {{ number_format($totalBonus, 2) }}
        </div>

        <!-- 🧾 Bonus Table -->
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <thead>
              <tr class="bg-light text-center">
                <th>#</th>
                <th>Topup User</th>
                <th>Level</th>
                <th>Bonus %</th>
                <th>Amount (₹)</th>
                <th>Created At</th>
              </tr>
            </thead>
            <tbody>
              @forelse($bonuses as $bonus)
              <tr class="text-center">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $bonus->topupUser->name ?? '-' }}</td>
                <td>{{ $bonus->level ?? '-' }}</td>
                <td>{{ $bonus->bonus_percentage ? $bonus->bonus_percentage . '%' : '-' }}</td>
                <td>₹ {{ number_format($bonus->amount ?? 0, 2) }}</td>
                <td>{{ $bonus->created_at ? $bonus->created_at->format('d M, Y H:i') : '-' }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center text-muted p-3">No Personal Team Bonus found for the selected date range.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
