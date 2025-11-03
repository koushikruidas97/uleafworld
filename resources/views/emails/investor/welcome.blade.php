@component('mail::message')
<style>
    .custom-header {
        font-size: 24px;
        font-weight: bold;
        color: #053d1a;
        margin-bottom: 10px;
    }

    .details {
        background-color: #f5f5f5;
        padding: 15px;
        border-radius: 6px;
        margin-top: 20px;
        font-size: 14px;
        color: #333;
    }

    .footer-note {
        font-size: 12px;
        color: #777;
        margin-top: 20px;
    }
</style>

<div class="custom-header">Welcome to Uleaf World!</div>

Dear {{ $user->name }},

We're excited to have you onboard as an **Investor** at Uleaf World Below are your login credentials:

<div class="details">
<strong>Login Link:</strong> <a href="https://adrizaa.developerrent.com/login">Click to Login</a><br>
<strong>Username:</strong> {{ $user->email }}<br>
<strong>Password:</strong> {{ $plainPassword }}
</div>

@component('mail::button', ['url' => 'https://adrizaa.developerrent.com/login'])
Login Now
@endcomponent

If you need assistance, feel free to contact our support team.

Thanks,  
**Adrizaa United Pvt Ltd**

<div class="footer-note">
This is an automated message. Please do not reply to this email.
</div>
@endcomponent
