@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="wel-ban">
        <div class="wel-ban-row">
            <div class="wel-ban-left">
                <h2>Welcome to Uleaf World</h2>
                <span>efficiently manage your software with easy editing, updating, and deleting of sections. Simplify your site administration today!</span>
            </div>
            <div class="wel-ban-right">
                <div class="ban-img">
                    <img src="{{asset('backend/images/user-bg.webp')}}" alt="">
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="card m-3">
            <div class="card-body">
                <div class="filter">
                        <!-- Date Filter -->
                        <form method="GET" class="row mb-4">
                            <div class="col-md-4">
                                <label>From Date</label>
                                <input type="date" name="from_date" value="{{ request('from_date', $from->toDateString()) }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label>To Date</label>
                                <input type="date" name="to_date" value="{{ request('to_date', $to->toDateString()) }}" class="form-control">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button class="btn btn-primary w-100">Filter</button>
                            </div>
                        </form>
                    </div>
                     <!-- Dashboard Summary -->
                    <div class="row gy-4">
            
                        <x-dashboard-card title="Total Users" icon="fas fa-users" value="{{ $totalUsers }}" />
                        <x-dashboard-card title="Total Topup Amount" icon="fas fa-rupee-sign" value="₹{{ number_format($totalTopupAmount, 2) }}" subtitle="{{ $totalTopupPersons }} Persons" />
                        <x-dashboard-card title="Binary Matching" icon="fas fa-link" value="₹{{ number_format($totalBinaryAmount, 2) }}" subtitle="{{ $totalBinaryPersons }} Persons" />
                        <x-dashboard-card title="Personal Level Income" icon="fas fa-user-friends" value="₹{{ number_format($totalPersonalIncome, 2) }}" subtitle="{{ $totalPersonalPersons }} Persons" />
                        <x-dashboard-card title="Global Level Income" icon="fas fa-globe" value="₹{{ number_format($totalGlobalIncome, 2) }}" subtitle="{{ $totalGlobalPersons }} Persons" />
                        <x-dashboard-card title="Awareness Reward" icon="fas fa-award" value="₹{{ number_format($totalAwarenessAmount, 2) }}" subtitle="{{ $totalAwarenessPersons }} Persons" />
                       <a href="{{ route('admin.fasttrack.achievers') }}" class="text-decoration-none">
                            <x-dashboard-card title="Fast Track Achievers" icon="fas fa-trophy" value="{{ $totalFastTrackAchievers }}" subtitle="Achievers Count" />
                        </a>

                        <x-dashboard-card title="Fast Track Bonus" icon="fas fa-bolt" value="₹{{ number_format($totalFastTrackBonusAmount, 2) }}" subtitle="Total Bonus Amount" />
                    </div>
            </div>
        </div>
        
        

       
    </div>
</div>
@endsection