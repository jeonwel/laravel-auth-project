@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="max-w-md mx-auto mt-10">
    <h2 class="text-2xl font-bold mb-4">Forgot Password</h2>

    @if (session('status'))
        <div class="bg-green-100 text-green-700 p-2 mb-4">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" class="border w-full p-2 rounded">
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            Send Password Reset Link
        </button>
    </form>

    <p class="mt-4 text-sm">
        <a href="{{ route('login') }}" class="text-blue-500">Back to Login</a>
    </p>
</div>
@endsection
