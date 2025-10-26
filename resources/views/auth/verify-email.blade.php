@extends('layouts.app')

@section('title', 'Verify Email')

@section('content')
<div class="max-w-md mx-auto mt-10 text-center">
    <h2 class="text-2xl font-bold mb-4">Verify Your Email</h2>
    <p class="mb-4">
        A verification link has been sent to your email address.
        Please check your inbox before proceeding.
    </p>

    @if (session('message'))
        <div class="bg-green-100 text-green-700 p-2 mb-4">
            {{ session('message') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            Resend Verification Email
        </button>
    </form>

    <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf
        <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded">Logout</button>
    </form>
</div>
@endsection
