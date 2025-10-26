@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto mt-10">
    <h2 class="text-2xl font-bold mb-4">Login</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-2 mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" class="border w-full p-2 rounded">
        </div>
        <div class="mb-3">
            <label>Password:</label>
            <input type="password" name="password" class="border w-full p-2 rounded">
        </div>
        <div class="mb-3 flex items-center">
            <input type="checkbox" name="remember" id="remember" class="mr-2">
            <label for="remember">Remember Me</label>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Login</button>
        <p class="mt-2">
            <a href="{{ route('password.request') }}" class="text-blue-500">Forgot your password?</a>
        </p>

        <p class="mt-3">Don’t have an account? <a href="{{ route('register') }}" class="text-blue-500">Register here</a></p>
    </form>
</div>
@endsection
