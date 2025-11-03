@extends('layouts.app')

@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fa fa-reply"></i> Commissions</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Commissions Report</span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-sm-12 mt-4 mbr-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Commissions Report</h5>
            </div>
            <div class="card-body">
                <h5 class="mb-3">Topup ID: <strong>{{ $topup->id }}</strong></h5>
                <p>Investor: <strong>{{ $topup->user->name }}</strong> |
                   Amount: <strong>₹{{ number_format($topup->amount, 2) }}</strong> |
                   Invested At: <strong>{{ $topup->invested_at->format('d M Y h:i A') }}</strong>
                </p>

                <div class="table-responsive">
                    <table class="table table-bordered mt-4">
                        <thead class="table-dark">
                            <tr>
                                <th>Date</th>
                                <th>Eligible Days</th>
                                <th>Level</th>
                                <th>Upline Name</th>
                                <th>Upline User ID</th>
                                <th>Direct Referrals</th>
                                <th>Commission Rate (%)</th>
                                <th>Commission Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($commissionData as $item)
                                <tr>
                                    <td>{{ $item['date'] }}</td>
                                    <td>{{ $item['days'] }}</td>
                                    <td>{{ $item['level'] }}</td>
                                    <td>{{ $item['upline_name'] }}</td>
                                    <td>{{ $item['upline_id'] }}</td>
                                    <td>{{ $item['directs'] }}</td>
                                    <td>{{ $item['rate'] }}</td>
                                    <td>₹{{ $item['amount'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No eligible commissions found.</td>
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
