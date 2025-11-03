<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Agent;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Mail\WelcomeAgentMail;


class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    public function createAccount($ref = null)
    {
        return view('auth.create-account', ['referralCode' => $ref]);
    }
    public function submitAccount(){
        
    }
   public function doLogin(Request $request)
    {
        $request->validate([
            'user_id' => 'required|string',
            'password' => 'required',
        ]);
    
        $user = User::where('user_id', $request->user_id)->first();
    
        if ($user) {
            if ($user->is_active != 1) {
                return back()->withErrors(['Your account is blocked. Please contact support.']);
            }
    
            if (Hash::check($request->password, $user->password)) {
                session(['user' => $user]);
    
                if ($user->role === 'admin') {
                    return redirect()->route('admin.dashboard');
                } elseif ($user->role === 'agent') {
                    return redirect()->route('agent.dashboard');
                } elseif ($user->role === 'investor') {
                    return redirect()->route('investor.dashboard');
                }
            }
        }
    
        return back()->withErrors(['Invalid credentials']);
    }


    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }

    public function dashboard()
    {
        $user = session('user');
        if (!$user) return redirect('/login');

        // redirect based on role
        switch ($user->role) {
            case 'admin':
                return view('admin.dashboard');
            case 'agent':
                return view('agent.dashboard');
            case 'investor':
                return view('investor.dashboard');
            default:
                return redirect('/login');
        }
    }
    
    public function showForgotForm()
    {
        return view('auth.forgot-password'); // make sure your blade file exists
    }
    
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);
    
        $otp = rand(1000, 9999);
        $email = $request->email;
    
        // Store OTP and email in session
        Session::put('otp', $otp);
        Session::put('otp_email', $email);
        Session::put('otp_expires_at', now()->addMinutes(5)); // 5-minute expiry
    
        // Prepare HTML email body
        $html = view('emails.otp', [
            'otp' => $otp,
            'email' => $email,
            'company' => 'Uleaf World'
        ])->render();
    
        // Send MIME HTML mail
        Mail::send([], [], function ($message) use ($email, $html) {
            $message->to($email)
                ->subject('Your OTP for Password Reset - Uleaf World')
                ->setBody($html, 'text/html');
        });
    
        return response()->json(['success' => true, 'message' => 'OTP sent successfully.']);
    }
    
   public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);
    
        $enteredOtp = $request->otp;
        $sessionOtp = Session::get('otp');
        $expiresAt = Session::get('otp_expires_at');
    
        if (!$sessionOtp || now()->greaterThan($expiresAt)) {
            return response()->json(['success' => false, 'message' => 'OTP expired.']);
        }
    
        if ($enteredOtp != $sessionOtp) {
            return response()->json(['success' => false, 'message' => 'Invalid OTP.']);
        }
    
        Session::put('otp_verified', true); // store verification flag
        return response()->json(['success' => true, 'message' => 'OTP verified.']);
    }
    
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);
    
        if (!Session::get('otp_verified')) {
            return response()->json(['success' => false, 'message' => 'OTP not verified.']);
        }
    
        $email = Session::get('otp_email');
        $user = User::where('email', $email)->first();
    
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found.']);
        }
    
        $user->password = Hash::make($request->password);
        $user->save();
    
        // Clear session
        Session::forget(['otp', 'otp_email', 'otp_expires_at', 'otp_verified']);
    
        return response()->json(['success' => true, 'message' => 'Password reset successfully. You can now log in.']);
    }
    
   public function signup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'referral_id' => 'nullable|string'
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ]);
        }
    
        // Check referral ID if provided
        $referrer = null;
        if (!empty($request->referral_id)) {
            $referrer = User::where('referral_code', $request->referral_id)->first();
    
            if (!$referrer) {
                return response()->json([
                    'status' => 'error',
                    'errors' => [
                        'referral_id' => ['Invalid referral ID provided.']
                    ]
                ]);
            }
        }
    
        $otp = rand(100000, 999999);
    
        // Send OTP Email
        Mail::to($request->email)->send(new \App\Mail\SendOtpMail($request->name, $otp));
    
        // Temporarily store user data in session until OTP is verified
        // session([
        //     'signup_user' => [
        //         'name' => $request->name,
        //         'email' => $request->email,
        //         'password' => Hash::make($request->password),
        //         'plain_password'=>$request->password,
        //         'otp' => $otp,
        //         'referral_id' => $referrer ? $referrer->id : null
        //     ]
        // ]);
        
        session([
            'signup_user' => [
                'name'        => $request->name,
                'email'       => $request->email,
                'password'    => Hash::make($request->password),
                'plain_password' => $request->password,
                'otp'         => $otp,
                'referral_id' => $referrer ? $referrer->id : null,
                'side'        => $request->side ?? 'None'
            ]
        ]);

    
        return response()->json([
            'status' => 'success',
            'message' => 'OTP sent to your email address.'
        ]);
    }


    // public function verifyAccountOtp(Request $request)
    // {
    //     $request->validate([
    //         'otp' => 'required|digits:6',
    //     ]);
    
    //     $sessionUser = session('signup_user');
    
    //     if (!$sessionUser || $sessionUser['otp'] != $request->otp) {
    //         return back()->withErrors(['otp' => 'Invalid OTP'])->withInput();
    //     }
    
    //     // Create user with email_verified_at timestamp
    //     $user = User::create([
    //         'name'              => $sessionUser['name'],
    //         'email'             => $sessionUser['email'],
    //         'password'          => $sessionUser['password'],
    //         'role'              => 'agent',
    //         'email_verified_at' => now(),
    //     ]);
        
       
    
    //     // Send welcome email
    //     Mail::to($user->email)->send(new WelcomeAgentMail($user, $sessionUser['plain_password']));
    
    //     // Clear session
    //     session()->forget('signup_user');
    
    //     // Auto-login user
    //     //Auth::login($user);
    
    //     //return redirect()->route('login')->with('success', 'Account created successfully!');
    //     return response()->json(['status' => 'success', 'message' => 'Account created successfully!']);
    // }
    private function findPlacement($nodeId, $side)
    {
        // Check if this side already has a member
        $exists = User::where('parent_id', $nodeId)
                      ->where('side', $side)
                      ->first();
    
        if (!$exists) {
            // Free slot found, return this node as parent
            return $nodeId;
        }
    
        // Otherwise, go deeper under this child
        return $this->findPlacement($exists->id, $side);
    }

   public function verifyAccountOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);
    
        $sessionUser = session('signup_user');
    
        if (!$sessionUser || $sessionUser['otp'] != $request->otp) {
            return back()->withErrors(['otp' => 'Invalid OTP'])->withInput();
        }
    
        $sponsor_id = $sessionUser['referral_id'] ?? null;
        $finalSide  = $sessionUser['side'] ?? 'Left'; // default Left if nothing given
        $parent_id  = null;
    
        if ($sponsor_id) {
            $referrer = User::find($sponsor_id);
    
            if ($referrer) {
                // Recursive placement finder
                $parent_id = $this->findPlacement($referrer->id, $finalSide);
            }
        }
    
        // Create new user
        $user = User::create([
            'name'              => $sessionUser['name'],
            'email'             => $sessionUser['email'],
            'password'          => $sessionUser['password'],
            'role'              => 'agent',
            'email_verified_at' => now(),
            'referral_code'     => strtoupper(substr(md5(uniqid()), 0, 8)),
            'sponsor_id'        => $sponsor_id,  // introducer (fixed)
            'parent_id'         => $parent_id,   // where placed in binary tree
            'side'              => $finalSide,
        ]);
    
        // Send welcome email
        Mail::to($user->email)->send(new WelcomeAgentMail($user, $sessionUser['plain_password']));
    
        // Clear session
        session()->forget('signup_user');
    
        return response()->json(['status' => 'success', 'message' => 'Account created successfully!']);
    }
    


    public function resendOtp()
    {
        $user = session('signup_user');
    
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'No signup session found.']);
        }
    
        $newOtp = rand(100000, 999999);
        $user['otp'] = $newOtp;
    
        session(['signup_user' => $user]);
    
        Mail::to($user['email'])->send(new \App\Mail\SendOtpMail($user['name'], $newOtp));
    
        return response()->json(['status' => 'success', 'message' => 'New OTP sent.']);
    }
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();
    
        return redirect()->back()->with('success', 'User status updated successfully.');
    }
    
   public function referral()
    {
        $user = session('user');
    
        if (!$user) {
            return redirect()->route('login')->withErrors(['Please login to access referral page.']);
        }
    
        $referralCode = $user->referral_code;
        return view('referral.index', compact('referralCode'));
    }

   public function userTree()
    {
        $user = session('user'); // Get user from session
    
        if (!$user) {
            return redirect()->route('login')->withErrors(['Please login first.']);
        }
    
        if ($user->role === 'admin') {
            // Admin sees full agent tree
            $agents = Agent::with(['user', 'children.user'])->whereNull('parent_id')->get();
        } elseif ($user->role === 'agent') {
            // Agent sees only their downline tree
            $currentAgent = Agent::where('user_id', $user->id)->first();
    
            if ($currentAgent) {
                $agents = Agent::with(['user', 'children.user'])->where('id', $currentAgent->id)->get();
            } else {
                $agents = collect(); // No agent record
            }
        } else {
            abort(403, 'Unauthorized access');
        }
    
        return view('tree.index', compact('agents'));
    }

}
