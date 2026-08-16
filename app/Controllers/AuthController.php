<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Validator;
use App\Core\RateLimiter;

final class AuthController extends Controller
{
    public function create(): void
    {
        $this->view('auth.login', ['title' => 'Đăng nhập']);
    }

    public function store(): never
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $validator = (new Validator())
            ->required('email', $email, 'Email không được để trống.')
            ->email('email', $email, 'Email không đúng định dạng.')
            ->max('email',$email,150,'Email tối đa 150 ký tự.')
            ->required('password', $password, 'Mật khẩu không được để trống.')
            ->max('password',$password,255,'Mật khẩu không hợp lệ.');

        if ($validator->fails()) {
            with_form_errors($validator->errors(), ['email' => $email]);
            $this->redirect('login');
        }

        $rateKey='login:'.hash('sha256',mb_strtolower($email).'|'.($_SERVER['REMOTE_ADDR']??'cli'));
        if(RateLimiter::tooManyAttempts($rateKey,5,300)){with_form_errors(['email'=>'Bạn đã đăng nhập sai quá nhiều lần. Vui lòng thử lại sau '.RateLimiter::availableIn($rateKey,300).' giây.'],['email'=>$email]);$this->redirect('login');}
        if (!Auth::attempt($email, $password)) {
            RateLimiter::hit($rateKey,300);
            with_form_errors(['email' => 'Email, mật khẩu hoặc trạng thái tài khoản không hợp lệ.'], ['email' => $email]);
            $this->redirect('login');
        }

        RateLimiter::clear($rateKey);
        Csrf::regenerate();
        flash('success', 'Đăng nhập thành công.');
        $this->redirect(dashboard_path());
    }

    public function destroy(): never
    {
        Auth::logout();
        $this->redirect('login');
    }
}
