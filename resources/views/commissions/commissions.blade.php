@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-coins"></i> Commission</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Commission List</span>
                </p>
            </div>
        </div>
    </div>
    <div class="col-sm-12 mt-5 text-end">
        <a href="{{ route('investments.index') }}" class="btn btn-primary">
            <i class="fas fa-long-arrow-alt-left"></i> Back to Investment List
        </a>
    </div>
    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                @php
                $user = session('user');
                @endphp
                <h5>Commission Details for Investment #{{ $investment->id }}</h5>
                <p><strong>Investor:</strong> {{ $investment->investor->name ?? 'N/A' }}</p>
                <p><strong>Amount:</strong> ₹{{ $investment->amount }}</p>
                <div class="tresponsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Level</th>
                            <th>Agent Name</th>
                            <th>Email</th>
                            <th>Commission Amount</th>
                            <th>Settled</th>
                             @if ($user && $user->role === 'admin')
                            <th>Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($commissions as $commission)
                        <tr>
                            <td>{{ $commission->level }}</td>
                            <td>{{ $commission->agent->name ?? 'N/A' }}</td>
                            <td>{{ $commission->agent->email ?? 'N/A' }}</td>
                            <td>₹{{ $commission->amount }}</td>
                            <td>
                                @if($commission->settled_at)
                                ✅ Settled <small class="text-muted">{{ \Carbon\Carbon::parse($commission->settled_at)->format('d M Y, h:i A') }}</small>
                                @else
                                ❌ Not Settled
                                @endif
                            </td>

                            @if ($user && $user->role === 'admin')
                            <td>
                                @if(!$commission->settled_at)
                                <form action="{{ route('commissions.settle', $commission->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH') <!-- Keep this if you use PATCH in route -->
                                    <button type="submit" class="btn btn-success btn-sm">Settle</button>
                                </form>

                                @else
                                <button class="btn btn-secondary btn-sm" disabled>Settled</button>
                                @endif
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">No commissions found.</td>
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