@extends('layouts.app')

@section('content')

<div class="max-w-md mx-auto mt-20 p-8 bg-[#111115] rounded-2xl shadow-2xl">

    <h2 class="text-3xl font-bold text-center bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
        SocioGram
    </h2>

    <!-- ERROR -->
    @if($errors->any())
        <div class="bg-red-500/20 text-red-400 p-3 rounded-xl mt-4 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}" class="mt-6">
        @csrf

        <input type="text" name="login" placeholder="Email or Username"
               value="{{ old('login') }}"
               class="w-full p-3 mb-3 bg-black/30 rounded-xl border border-white/10 focus:outline-none focus:border-purple-500">

        <input type="password" name="password" placeholder="Password"
               class="w-full p-3 mb-3 bg-black/30 rounded-xl border border-white/10 focus:outline-none focus:border-purple-500">

        <button type="submit"
                class="w-full bg-purple-600 hover:bg-purple-700 p-3 rounded-xl font-semibold transition">
            Log in
        </button>
    </form>

    <p class="text-center mt-4 text-white/50">
        No account?
        <a href="{{ route('register') }}" class="text-purple-400">Sign up</a>
    </p>

</div>

@endsection
