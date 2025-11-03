@extends('layouts.app')

@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-award"></i> Awareness Reward Bonus</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span class="parent-page" onclick="window.location.href='{{ route('agents.index') }}'">Users List</span>
                    <span class="slash">/</span>
                    <span>Awareness Reward Bonus</span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                <h5 class="mb-3">
                    User: <strong>{{ $user->name }}</strong> (ID: {{ $user->user_id }})
                </h5>

                @if($reward)
                <!-- Reward Summary -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-center p-2 bg-light border-success">
                            <h6 class="text-success mb-1">Daily Bonus</h6>
                            <h5>₹ {{ number_format($reward->daily_bonus, 2) }}</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center p-2 bg-light border-primary">
                            <h6 class="text-primary mb-1">Total Days</h6>
                            <h5>{{ $reward->total_days }}</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center p-2 bg-light border-warning">
                            <h6 class="text-warning mb-1">Remaining Days</h6>
                            <h5>{{ $reward->remaining_days }}</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center p-2 bg-light border-info">
                            <h6 class="text-info mb-1">Start Date</h6>
                            <h5>{{ \Carbon\Carbon::parse($reward->start_date)->format('d M Y') }}</h5>
                        </div>
                    </div>
                </div>

                <!-- Extra Details -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <p><strong>Status:</strong> 
                            <span class="{{ $reward->status == 'active' ? 'text-success' : 'text-muted' }}">
                                {{ ucfirst($reward->status) }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Total Earned So Far:</strong> 
                            ₹ {{ number_format($histories->sum('amount'), 2) }}
                        </p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Created At:</strong> 
                            {{ \Carbon\Carbon::parse($reward->created_at)->format('d M Y h:i A') }}
                        </p>
                    </div>
                </div>
                @endif

                <!-- Daily History Table -->
                <h5 class="mt-4 mb-3 text-secondary">Daily Reward History</h5>

                <div class="tresponsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Amount</th>
                                <th>Bonus Date</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($histories as $index => $history)
                                <tr>
                                    <td>{{ $histories->firstItem() + $index }}</td>
                                    <td>₹ {{ number_format($history->amount, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($history->bonus_date)->format('d M Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($history->created_at)->format('d M Y h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No reward history found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-end mt-3">
                    {{ $histories->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
