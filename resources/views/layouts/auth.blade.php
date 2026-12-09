@extends('layouts.app')

@section('content')
    <main class="grid min-h-screen place-items-center p-6">
        <div class="w-full max-w-md rounded-xl border border-slate-200 bg-white p-8">
            <p class="mb-2 text-sm font-semibold text-blue-800">quick memo</p>
            <h1 class="mb-6 text-2xl font-bold">@yield('title')</h1>
            @yield('form')
        </div>
    </main>
@endsection
