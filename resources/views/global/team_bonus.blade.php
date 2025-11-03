@extends('layouts.app')

@section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fa fa-reply"></i> Bonuses</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
          <span class="slash">/</span>
          <span>Global Team Level Bonuses</span>
        </p>
      </div>
    </div>
  </div>

  <div class="col-sm-12 mt-4 mbr-5">
    <div class="card shadow">
      <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fa fa-coins"></i> Global Team Level Bonuses</h5>

        {{-- Show total only for agent --}}
        @if($role !== 'admin')
          <div class="fw-bold">
            Total Bonus: <i class="fa fa-inr"></i> {{ number_format($totalBonus, 2) }}
          </div>
        @endif
      </div>

      <div class="card-body">
        <div class="form-panel">

          {{-- Show date filter for agent --}}
          @if($role !== 'admin')
          <form method="GET" action="/agent/global/bonus" class="row g-2 mb-4">
            <div class="col-md-3">
              <input type="date" name="from" class="form-control" value="{{ $from ?? '' }}" required>
            </div>
            <div class="col-md-3">
              <input type="date" name="to" class="form-control" value="{{ $to ?? '' }}" required>
            </div>
            <div class="col-md-3">
              <button type="submit" class="btn btn-primary w-100"><i class="fa fa-filter"></i> Filter</button>
            </div>
             <div class="col-md-3">
              <a href="/agent/global/bonus" class="btn btn-secondary w-100">
                <i class="fa fa-refresh"></i> Reset
              </a>
            </div>
          </form>
          @endif

          @if($bonuses->isEmpty())
              <div class="alert alert-warning">No bonuses recorded yet.</div>
          @else
              <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>User</th>
            
                        {{-- Show "From User" only for admin --}}
                        @if(session('user.role') === 'admin')
                            <th>From User</th>
                        @endif
            
                        <th>Level</th>
                        <th>Percentage</th>
                        <th>Bonus Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bonuses as $bonus)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $bonus->user->name }} (ID: {{ $bonus->user_id }})</td>
            
                            {{-- Show "From User" only for admin --}}
                            @if(session('user.role') === 'admin')
                                <td>{{ $bonus->topupUser->name ?? '-' }}</td>
                            @endif
            
                            <td>{{ $bonus->level }}</td>
                            <td>{{ number_format($bonus->bonus_percentage * 100, 2) }}%</td>
                            <td><i class="fa fa-inr"></i> {{ number_format($bonus->amount, 2) }}</td>
                            <td>{{ $bonus->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

          @endif

        </div>
      </div>
    </div>
  </div>
</div>
@endsection
