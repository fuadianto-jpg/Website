@extends('layouts.dashboard')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        @php
            $appName = settings('app_name', 'CertiNDT');
            $appLogo = settings('app_logo');
        @endphp
        
        @if($appLogo)
            <img class="mx-auto h-20 w-auto" src="{{ asset('storage/' . $appLogo) }}" alt="{{ $appName }}">
        @else
            <h2 class="mt-6 text-center text-4xl font-extrabold text-gray-900 uppercase tracking-wider" style="font-family: 'Inter', sans-serif;">{{ $appName }}</h2>
        @endif
        
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
            Welcome to {{ $appName }}
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            How would you like to view your dashboard today?
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-2xl">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Mobile View Option -->
                <form action="{{ route('participant.set_view_mode') }}" method="POST">
                    @csrf
                    <input type="hidden" name="mode" value="mobile">
                    <button type="submit" class="w-full text-left group">
                        <div class="border-2 border-outline-variant rounded-xl p-6 hover:border-primary hover:shadow-lg transition-all duration-200 ease-in-out cursor-pointer flex flex-col items-center justify-center text-center h-full">
                            <div class="bg-primary/10 text-primary p-4 rounded-full mb-4 group-hover:scale-110 transition-transform duration-200">
                                <span class="material-symbols-outlined text-[48px]">smartphone</span>
                            </div>
                            <h3 class="text-xl font-headline-sm text-primary mb-2">Mobile View</h3>
                            <p class="text-sm text-on-surface-variant">Optimized for smartphones with bottom navigation and touch-friendly interface.</p>
                        </div>
                    </button>
                </form>

                <!-- Desktop View Option -->
                <form action="{{ route('participant.set_view_mode') }}" method="POST">
                    @csrf
                    <input type="hidden" name="mode" value="desktop">
                    <button type="submit" class="w-full text-left group">
                        <div class="border-2 border-outline-variant rounded-xl p-6 hover:border-secondary hover:shadow-lg transition-all duration-200 ease-in-out cursor-pointer flex flex-col items-center justify-center text-center h-full">
                            <div class="bg-secondary/10 text-secondary p-4 rounded-full mb-4 group-hover:scale-110 transition-transform duration-200">
                                <span class="material-symbols-outlined text-[48px]">computer</span>
                            </div>
                            <h3 class="text-xl font-headline-sm text-primary mb-2">Desktop View</h3>
                            <p class="text-sm text-on-surface-variant">Standard view with side navigation, best for larger screens and detailed forms.</p>
                        </div>
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
