@extends('layouts.app')

@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-layer-group"></i> Global Team Level Bonuses</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span class="parent-page" onclick="window.location.href='{{ route('agents.index') }}'">Users List</span>
                    <span class="slash">/</span>
                    <span>Global Team Level Bonuses</span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                <h5 class="mb-3">User: <strong>{{ $user->name }}</strong> (ID: {{ $user->user_id }})</h5>

                <div class="tresponsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Global Team ID</th>
                                <th>Level</th>
                                <th>Bonus %</th>
                                <th>Bonus Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bonuses as $index => $bonus)
                                <tr>
                                    <td>{{ $bonuses->firstItem() + $index }}</td>
                                    <td>{{ $bonus->global_team_id ?? '-' }}</td>
                                    <td>{{ $bonus->level ?? '-' }}</td>
                                    <td>{{ $bonus->bonus_percentage ?? 0 }}%</td>
                                    <td>₹ {{ number_format($bonus->amount, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($bonus->created_at)->format('d M Y h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No global team level bonus found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $bonuses->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
