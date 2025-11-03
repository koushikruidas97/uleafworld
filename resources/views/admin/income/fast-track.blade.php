@extends('layouts.app')

@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-bolt"></i> Fast Track Bonus - {{ $user->name }}</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span class="parent-page" onclick="window.location.href='{{ route('agents.index') }}'">Users List</span>
                    <span class="slash">/</span>
                    <span>Fast Track Bonus</span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-sm-12 mt-3">
        <div class="card br-primary shadow-sm border-0">
            <div class="card-body">
                <h5 class="fw-bold text-primary mb-1">User ID: {{ $user->user_id }}</h5>
                <h6 class="text-muted mb-4">Name: {{ $user->name }}</h6>

                {{-- ✅ Date Filter Form --}}
                <form method="GET" action="{{ route('admin.fastTrack', $user->id) }}" class="mb-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label for="date" class="form-label fw-semibold">Select Date:</label>
                            <input 
                                type="date" 
                                id="date" 
                                name="date" 
                                value="{{ $selectedDate }}" 
                                class="form-control"
                            >
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="{{ route('admin.fastTrack', $user->id) }}" class="btn btn-secondary">
                                <i class="fas fa-undo"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>

                <hr>

                {{-- ✅ Bonus Table --}}
                @if($bonuses->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Date</th>
                                    <th>From User Name</th>
                                    <th>From User ID</th>
                                    <th class="text-end">Bonus Amount (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bonuses as $index => $bonus)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ \Carbon\Carbon::parse($bonus->bonus_date)->format('d M, Y') }}</td>
                                        <td>{{ $bonus->from_user_name ?? 'N/A' }}</td>
                                        <td>{{ $bonus->from_user_code ?? 'N/A' }}</td>
                                        <td class="text-end">₹{{ number_format($bonus->amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="4" class="text-end">Total Bonus:</th>
                                    <th class="text-end">₹{{ number_format($totalAmount, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <p class="text-center text-muted mt-4">
                        No Fast Track bonuses found for this user
                        {{ $selectedDate ? ' on ' . \Carbon\Carbon::parse($selectedDate)->format('d M, Y') : '' }}.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
