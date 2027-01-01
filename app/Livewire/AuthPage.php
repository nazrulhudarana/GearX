<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Mail\SendOtpMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AuthPage extends Component
{
    public $mode = 'login'; // login, register, otp_verify, forgot_password, reset_password

    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $agree_terms = false;
    public $remember_me = false;

    public $otp_code;
    public $new_password;

    public function switchMode($mode)
    {
        $this->mode = $mode;
        $this->resetValidation();
        $this->reset(['name', 'password', 'password_confirmation', 'agree_terms', 'otp_code', 'new_password']);
    }

    public function submit()
    {
        if ($this->mode === 'login') {
            $this->validate([
                'email' => 'required',
                'password' => 'required'
            ]);

            $throttleKey = Str::transliterate(Str::lower($this->email) . '|' . request()->ip());

            if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
                $seconds = RateLimiter::availableIn($throttleKey);
                $minutes = ceil($seconds / 60);

                $this->addError('email', __('Too many login attempts. Please try again in :minutes minutes.', ['minutes' => $minutes]));
                return;
            }

            $loginInput = trim($this->email);

            $user = User::where('email', $loginInput)
                        ->orWhere('phone', $loginInput)
                        ->first();

            if (!$user) {
                RateLimiter::hit($throttleKey, 60);
                $this->addError('email', __('Account not found. Please enter a valid email or phone number.'));
                return;
            }

            if (Hash::check($this->password, $user->password)) {
                if ($user->is_admin) {
                    RateLimiter::hit($throttleKey, 60);
                    $this->addError('email', __('This is the customer panel. Admins, please use /admin/login.'));
                    return;
                }

                if (empty($user->email_verified_at)) {
                    $user->email_verified_at = Carbon::now();
                    $user->save();
                }

                RateLimiter::clear($throttleKey);

                Auth::login($user, (bool) $this->remember_me);
                session()->regenerate();
                session()->flash('success', __('Successfully logged in!'));
                return redirect()->to(route('user.dashboard'));
            } else {
                RateLimiter::hit($throttleKey, 60);
                $this->addError('email', __('Incorrect password.'));
            }

        } elseif ($this->mode === 'register') {
            $this->validate([
                'name' => 'required|string|min:3|max:50',
                'email' => 'required|email',
                'password' => 'required|min:6|confirmed',
                'agree_terms' => 'accepted'
            ]);

            $user = User::where('email', $this->email)->first();

            if ($user) {
                if (!empty($user->email_verified_at)) {
                    $this->addError('email', __('This email is already verified. Please login.'));
                    return;
                } else {
                    $user->name = $this->name;
                    $user->password = Hash::make($this->password);
                    $user->save();

                    $this->generateAndSendOtp($user);
                }
            } else {
                $user = new User();
                $user->name = $this->name;
                $user->email = $this->email;
                $user->password = Hash::make($this->password);
                $user->is_admin = false;
                $user->save();

                $this->generateAndSendOtp($user);
            }

            $this->email = $user->email;
            session(['verify_email' => $user->email]);
            $this->mode = 'otp_verify';
            session()->flash('success', __('An OTP has been sent to your email.'));
        }
    }

    public function verifyOtp()
    {
        $this->validate([
            'otp_code' => 'required|numeric|digits:6'
        ]);

        $targetEmail = $this->email ?: session('verify_email');
        $throttleKey = 'otp_verify|' . Str::lower($targetEmail) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $this->addError('otp_code', __('Too many attempts. Please try again later.'));
            return;
        }

        $user = User::where('email', $targetEmail)->first();

        if (!$user) {
            RateLimiter::hit($throttleKey, 60);
            $this->addError('otp_code', __('User not found. Please sign up again.'));
            return;
        }

        $dbOtp = trim((string) $user->otp_code);
        $inputOtp = trim((string) $this->otp_code);

        if ($dbOtp !== '' && $dbOtp === $inputOtp) {
            RateLimiter::clear($throttleKey);

            $user->email_verified_at = Carbon::now();
            $user->otp_code = null;
            $user->otp_expires_at = null;
            $user->save();

            session()->forget('verify_email');
            Auth::login($user, true);
            session()->regenerate();
            session()->flash('success', __('Account successfully verified and created!'));
            return redirect()->to(route('user.dashboard'));
        } else {
            RateLimiter::hit($throttleKey, 60);
            $this->addError('otp_code', __('Invalid OTP code provided.'));
        }
    }

    public function sendForgotPasswordOtp()
    {
        $this->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $this->email)->first();

        if (!$user) {
            $this->addError('email', __('No account found with this email.'));
            return;
        }

        $this->generateAndSendOtp($user);

        $this->email = $user->email;
        session(['verify_email' => $user->email]);

        $this->mode = 'reset_password';
        session()->flash('success', __('Password reset code has been sent to your email.'));
    }

    public function resetPassword()
    {
        $this->validate([
            'otp_code' => 'required|numeric|digits:6',
            'new_password' => 'required|min:6'
        ]);

        $targetEmail = $this->email ?: session('verify_email');
        $throttleKey = 'reset_pass|' . Str::lower($targetEmail) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $this->addError('otp_code', __('Too many attempts. Please try again later.'));
            return;
        }

        $user = User::where('email', $targetEmail)->first();

        if (!$user) {
            RateLimiter::hit($throttleKey, 60);
            $this->addError('otp_code', __('User session not found. Please try again.'));
            return;
        }

        if (trim((string) $user->otp_code) === trim((string) $this->otp_code)) {
            RateLimiter::clear($throttleKey);

            $user->update([
                'password' => Hash::make($this->new_password),
                'otp_code' => null,
                'otp_expires_at' => null,
                'email_verified_at' => $user->email_verified_at ?? Carbon::now(),
            ]);

            session()->forget('verify_email');
            $this->mode = 'login';
            session()->flash('success', __('Password successfully changed. Please login now.'));
        } else {
            RateLimiter::hit($throttleKey, 60);
            $this->addError('otp_code', __('Invalid OTP code provided.'));
        }
    }

    private function generateAndSendOtp($user)
    {
        $otp = (string) rand(100000, 999999);
        $user->otp_code = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(15);
        $user->save();

        try {
            Mail::to($user->email)->send(new SendOtpMail($otp));
        } catch (\Exception $e) {}
    }

    public function render()
    {
        return view('livewire.auth-page')->layout('components.layouts.app', [
            'title' => __('Account') . ' | GearX',
            'canonical' => route('account'),
            'noindex' => true,
        ]);
    }
}