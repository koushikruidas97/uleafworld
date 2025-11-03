<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
     <style>
        body {
            font-family: Arial, sans-serif;
        }

        .left-section {
            background: linear-gradient(rgb(255 119 69 / 75%), rgb(0 0 0 / 62%)), url(https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80);
            background-size: cover;
            background-position: center;
            color: white;
           
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 8rem 2rem;
            position: relative;
        }

        .left-content {
            max-width: 500px;
            z-index: 2;
        }

        .login-container {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            border: 0.5px solid #e7e7e7;
            width: 100%;
        }

        .login-title {
            margin-bottom: 1.5rem;
            color: #333;
            font-weight: bold;
        }

        .form-control {
           
            border-radius: 4px;
        }

        .btn-login {
                background-color: #ff7846;
            color: #000;
            padding: 0.75rem;
            font-weight: bold;
            width: 100%;
        }

        .btn-login:hover {
            background-color:rgb(0, 0, 0);
            color: #fff;
        }

        .signup-link {
            color: #555;
        }

        .signup-link a {
            color: #ff7846;
            text-decoration: none;
        }

        .company-logo {
            width: 35%;
            margin-bottom: 2rem;
            border-radius: 4px;
            background-color: #ffffff12;
            padding: 14px 6px;
        }

        .feature-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: white;
        }

        .feature-item {
            margin-bottom: 1.5rem;
        }

        @media (max-width: 768px) {
            .left-section {
                height: auto;
                padding: 3rem 1rem;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container-fluid h-100">
        <div class="row h-100">
            <div class="col-md-6 d-none d-md-block left-section">
                <div class="left-content">
                    <img src="{{ asset('backend/images/logo.png') }}" alt="Company Logo" class="company-logo">
                    <h2 class="mb-4">Welcome to Our Platform</h2>
                    <p class="lead mb-5">Join thousands of professionals who trust our services every day</p>
                    <div class="row mt-5">
                        <div class="col-md-4 feature-item">
                            <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                            <h5>Secure</h5><p>Enterprise-grade security</p>
                        </div>
                        <div class="col-md-4 feature-item">
                            <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                            <h5>Fast</h5><p>Lightning fast performance</p>
                        </div>
                        <div class="col-md-4 feature-item">
                            <div class="feature-icon"><i class="fas fa-headset"></i></div>
                            <h5>Support</h5><p>24/7 customer service</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 d-flex align-items-center justify-content-center">
                <div class="login-container">
                    <h2 class="login-title text-center">Create account</h2>
                    <div id="message-area"></div>

                    <form id="create-form">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Email</label>
                            <input type="email" class="form-control" id="username" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="side" class="form-label">Side</label>
                            <select type="password" class="form-control" id="side" name="side">
                                <option class="None">None</option>
                                <option class="Left">Left</option>
                                <option class="Right">Right</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="referral_id" class="form-label">Referral Code (optional)</label>
                            <input type="text" class="form-control" id="referral_id" name="referral_id" value="{{ $referralCode ?? '' }}">
                        </div>


                        <div class="mb-3" id="otp-section" style="display:none;">
                            <label for="otp" class="form-label">OTP</label>
                            <input type="number" class="form-control" id="otp" name="otp">
                            <div id="otp-timer" class="text-muted mt-2"></div>
                        </div>

                        <button type="submit" id="action-btn" class="btn btn-login mb-3">Submit</button>

                        <div class="text-center signup-link">
                            Do you already have an account? <a href="/login">Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

   <script>
let countdown, otpSent = false, otpVerified = false;

function showMessage(type, text) {
    const msg = `<div class="alert alert-${type}">${text}</div>`;
    document.getElementById('message-area').innerHTML = msg;
}

function startTimer(duration = 60) {
    let timer = duration;
    const display = document.getElementById('otp-timer');
    clearInterval(countdown);
    countdown = setInterval(() => {
        display.textContent = `Resend OTP in ${timer--}s`;
        if (timer < 0) {
            clearInterval(countdown);
            display.innerHTML = `<button onclick="resendOtp()" class="btn btn-link p-0">Resend OTP</button>`;
        }
    }, 1000);
}

function resendOtp() {
    sendOtp(true);
}

function sendOtp(isResend = false) {
    const name = document.getElementById('name').value;
    const email = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    const referral_id = document.getElementById('referral_id')?.value || null;
    const side = document.getElementById('side').value;

    if (!name || !email || !password) {
        showMessage('danger', 'Please fill in all required fields.');
        return;
    }

    const btn = document.getElementById('action-btn');
    btn.textContent = isResend ? "Resending OTP..." : "Sending OTP...";
    btn.disabled = true;

    fetch("{{ route('signup') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
         body: JSON.stringify({ name, email, password, referral_id, side })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            showMessage('success', data.message);
            document.getElementById('otp-section').style.display = 'block';
            startTimer();
            otpSent = true;
            document.getElementById('action-btn').textContent = "Verify OTP";
        } else {
            showMessage('danger', data.errors?.email?.[0] || data.errors?.password?.[0] || data.errors?.referral_id?.[0] || data.message || "Error");
        }
    })
    .catch(() => showMessage('danger', 'Something went wrong.'))
    .finally(() => {
        btn.textContent = "Verify OTP";
        btn.disabled = false;
    });
}

function verifyOtp(otp) {
    return fetch("{{ route('verifyAccount.otp') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
        body: JSON.stringify({ otp })
    }).then(res => res.json());
}

document.getElementById('create-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('action-btn');

    btn.textContent = "Processing...";
    btn.disabled = true;

    if (!otpSent) {
        sendOtp();
    } else if (!otpVerified) {
        const otp = document.getElementById('otp').value;
        if (!otp) {
            showMessage('danger', 'Please enter the OTP.');
            btn.textContent = "Verify OTP";
            btn.disabled = false;
            return;
        }

        verifyOtp(otp)
        .then(data => {
            if (data.status === 'success') {
                showMessage('success', data.message || 'Signup completed!');
                otpVerified = true;
                setTimeout(() => {
                    window.location.href = "/login";
                }, 1500);
            } else {
                showMessage('danger', data.message || 'Invalid OTP.');
            }
        })
        .catch(() => {
            showMessage('danger', 'OTP verification failed due to server error.');
        })
        .finally(() => {
            btn.disabled = false;
            btn.textContent = "Verify OTP";
        });
    }
});
</script>


</body>
</html>
