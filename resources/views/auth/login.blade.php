@extends('layouts.app')

@section('title', 'ログイン')

@section('content')
    <h1 class="mb-4 text-xl font-semibold">ログイン</h1>
    <form method="POST" action="{{ route('login.store') }}" class="space-y-4 rounded bg-white p-6">
        @csrf
        <x-input
            name="username"
            :label="__('validation.attributes.username')"
            type="text"
            value="{{ old('username') }}"
            autocomplete="username"
            required
        />
        <x-input
            name="password"
            :label="__('validation.attributes.password')"
            type="password"
            autocomplete="current-password"
            required
        />
        <x-button>ログイン</x-button>
    </form>
@endsection
