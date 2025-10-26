@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="max-w-md mx-auto mt-10">
    <h2 class="text-2xl font-bold mb-4">Register</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-2 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <div class="mb-3">
            <label>Name:</label>
            <input type="text" name="name" value="{{ old('name') }}" class="border w-full p-2 rounded">
        </div>
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" class="border w-full p-2 rounded">
        </div>
        <div class="mb-3">
            <label>Password:</label>
            <input type="password" name="password" class="border w-full p-2 rounded">
        </div>
        <div class="mb-3">
            <label>Confirm Password:</label>
            <input type="password" name="password_confirmation" class="border w-full p-2 rounded">
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Register</button>
        <p class="mt-3">Already have an account? <a href="{{ route('login') }}" class="text-blue-500">Login here</a></p>
    </form>
</div>
@endsection
