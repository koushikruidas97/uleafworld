@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="wel-ban">
        <div class="wel-ban-row">
            <div class="wel-ban-left">
                <h2>Welcome to MLM Portal</h2>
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
            <div class="col-sm-6">
                <div class="card">
                    <div class="card-body badge-bd">
                        <div class="badge-icon">
                            <i class="fas fa-rupee-sign"></i> <!-- Changed icon for Investment -->
                        </div>
                        <div class="total-count">
                            <h4>₹{{ $totalInvested }}</h4>
                            <span>Total Amount Invested</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection