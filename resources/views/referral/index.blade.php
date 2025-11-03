@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-user-plus"></i> Referral</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Referral</span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                <h4 class="mb-3">Your Referral Information</h4>

                @php
                    
                   $referralLink = url('/create-account/' . $referralCode);
                @endphp

                <div class="referral-container">
                    <div class="referral-box">
                        <label for="referralLink">Your Referral Link:</label>
                        <input type="text" class="form-control referral-input" id="referralLink" value="{{ $referralLink }}" readonly>
                        <button class="btn btn-primary mt-2" onclick="copyReferralLink()">Copy Link</button>
                    </div>

                    <div class="social-share mt-4">
                        <p class="mb-2">Share via:</p>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($referralLink) }}" target="_blank" class="btn btn-outline-primary me-2">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode($referralLink) }}" target="_blank" class="btn btn-outline-info me-2">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($referralLink) }}" target="_blank" class="btn btn-outline-success me-2">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                        <a href="mailto:?subject=Join with my referral code&body={{ urlencode($referralLink) }}" class="btn btn-outline-danger">
                            <i class="fas fa-envelope"></i> Email
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


<script>
function copyReferralLink() {
    const copyText = document.getElementById("referralLink");
    copyText.select();
    copyText.setSelectionRange(0, 99999); // For mobile
    document.execCommand("copy");
    alert("Referral link copied to clipboard!");
}
</script>

