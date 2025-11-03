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
    <div class="m-3">
       <div class="row mb-3 gp-3">
            <div class="col-sm-3">
                <div class="card">
                    <div class="card-body badge-bd">
                        <div class="badge-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="total-count">
                            <h4>₹{{ number_format($fundWallet, 2) }}</h4>
                            <span>Fund Wallet Balance</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="card">
                    <div class="card-body badge-bd">
                        <div class="badge-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="total-count">
                            <h4>₹{{ number_format($workingWallet, 2) }}</h4>
                            <span>Working Wallet Balance</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="card">
                    <div class="card-body badge-bd">
                        <div class="badge-icon">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <div class="total-count">
                            <h4>{{ $totalSponsors }}</h4>
                            <span>Total Sponsors</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="card">
                    <div class="card-body badge-bd">
                        <div class="badge-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="total-count">
                            <h4>{{ $totalTeamMembers }}</h4>
                            <span>Total Team Members</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    
    </div>
</div>
@endsection