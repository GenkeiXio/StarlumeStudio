@extends('layouts.app')

@section('title', 'Auth — Starlume Studio')

<link rel="stylesheet" href="{{ asset('css/login.css') }}">

@section('content')
<div class="login-page">

    <div class="bg-glow"></div>
    <div class="bg-glow glow-2"></div>

    <div class="login-wrap">

        <div class="login-header">
            <div class="login-icon">
                <i data-lucide="sparkles"></i>
            </div>
            <h1>Starlume Studio</h1>
            <p>Sign in or create an account</p>
        </div>

        <!-- ERROR MESSAGE -->
        @if(session('error'))
            <div style="color:red; text-align:center; margin-bottom:10px;">
                {{ session('error') }}
            </div>
        @endif

        <!-- Tabs -->
        <div class="auth-tabs">
            <button class="tab active" data-tab="login">Sign In</button>
            <button class="tab" data-tab="register">Register</button>
            <div class="tab-indicator"></div>
        </div>

        <div class="login-card">

            <!-- LOGIN FORM -->
            <form class="auth-form active" id="loginForm" action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Email</label>
                    <div class="input-wrap">
                        <i data-lucide="mail"></i>
                        <input type="email" name="email" class="form-control"
                               placeholder="your@email.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrap">
                        <i data-lucide="lock"></i>
                        <input type="password" name="password" class="form-control"
                               placeholder="••••••••" required>
                    </div>
                </div>

                <button class="btn-login">Sign In</button>
            </form>

            <!-- REGISTER FORM -->
            <form class="auth-form" id="registerForm" method="POST" action="{{ route('register.post') }}">
                @csrf

                <div class="form-group">
                    <label>Name</label>
                    <div class="input-wrap">
                        <i data-lucide="user"></i>
                        <input type="text" name="name" class="form-control" placeholder="Your name" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <div class="input-wrap">
                        <i data-lucide="mail"></i>
                        <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrap">
                        <i data-lucide="lock"></i>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button class="btn-login">Create Account</button>
            </form>

        </div>

        <a href="/" class="back-home">← Back to home</a>

    </div>
</div>
@endsection

<script src="{{ asset('js/login.js') }}"></script>