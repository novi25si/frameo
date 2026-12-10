
@extends('layouts.admin.app')

@section('title', 'FRAMEO - Login Admin')

@section('content')

<style>
    .login-wrapper {
        min-height: 75vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 30px 15px;
    }

    .login-card {
        width: 100%;
        max-width: 420px;
        background: #fffaf3;
        padding: 35px;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(80, 50, 25, 0.10);
        border: 1px solid #f3e4d3;
    }

    .login-logo {
        width: 65px;
        height: 65px;
        background: #f5dfc7;
        color: #b96832;
        border-radius: 18px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 30px;
        margin: 0 auto 18px;
    }

    .login-title {
        text-align: center;
        color: #573c2b;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .login-subtitle {
        text-align: center;
        color: #927b69;
        font-size: 13px;
        margin-bottom: 28px;
    }

    .login-group {
        margin-bottom: 20px;
    }

    .login-group label {
        display: block;
        color: #614630;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .login-input {
        width: 100%;
        box-sizing: border-box;
        padding: 14px 15px;
        border: 1.5px solid #ead8c5;
        border-radius: 12px;
        background: #fff;
        font-size: 14px;
        color: #493526;
        outline: none;
        transition: 0.3s;
    }

    .login-input:focus {
        border-color: #d9854b;
        box-shadow: 0 0 0 4px rgba(217, 133, 75, 0.12);
    }

    .login-input::placeholder {
        color: #b9a99b;
    }

    .login-button {
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 12px;
        background: #c97943;
        color: white;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: 1px;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 8px;
    }

    .login-button:hover {
        background: #a95e30;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(169, 94, 48, 0.2);
    }

    .login-error {
        background: #fff0ed;
        color: #bd4938;
        padding: 12px;
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 20px;
        border: 1px solid #f5d0c9;
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 25px 20px;
        }
    }
</style>

<div class="login-wrapper">
    <div class="login-card">

        <div class="login-logo">📸</div>

        <h1 class="login-title">WELCOME BACK!</h1>

        <p class="login-subtitle">
            Masuk ke akun Admin FRAMEO untuk mengelola studio.
        </p>

        @if ($errors->any())
            <div class="login-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" autocomplete="off">
            @csrf

            <div class="login-group">
                <label>Email Admin</label>
                <input
                    type="email"
                    name="email"
                    class="login-input"
                    placeholder="Masukkan email admin"
                    autocomplete="off"
                    required>
            </div>

            <div class="login-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    class="login-input"
                    placeholder="Masukkan password"
                    autocomplete="new-password"
                    required>
            </div>

            <button type="submit" class="login-button">
                MASUK SEKARANG →
            </button>
        </form>

    </div>
</div>

@endsection
