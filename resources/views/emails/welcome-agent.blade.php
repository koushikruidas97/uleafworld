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

<div class="custom-header">Welcome to  Uleaf World!</div>

Dear {{ $user->name }},

We are excited to welcome you to the **Uleaf World**. Your account has been successfully created. Below are your login details:

<div class="details">
<strong>Login Link:</strong> <a href="https://mlm.uleafworld.com/login">Click to Login</a><br>
<strong>User ID:</strong> {{ $user->user_id }}<br>
<strong>Password:</strong> {{ $plainPassword }}
</div>

@component('mail::button', ['url' => 'https://mlm.uleafworld.com/login'])
Login Now
@endcomponent

If you have any questions or need assistance, feel free to reach out.

Best regards,  
**Uleaf World**

<div class="footer-note">
This is an automated email. Please do not reply to this message.
</div>
@endcomponent
