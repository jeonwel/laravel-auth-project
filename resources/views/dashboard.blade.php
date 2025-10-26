@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-lg mx-auto mt-10 text-center">
    <h2 class="text-2xl font-bold mb-4">Welcome, {{ Auth::user()->name }}!</h2>
    <p>You are logged in.</p>
    <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf
        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Logout</button>
    </form>
</div>
@endsection
