@extends('layouts.app')

@section('emprestimo')

<div class="flex min-h-screen w-full">
    @include('layouts.navBar')

    <main class="min-w-0 flex-1 pt-14 lg:pt-0">
        @yield('index')
    </main>
</div>
@endsection
