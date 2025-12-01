@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="min-h-screen bg-gray-50 flex">
    
    <!-- Menu latéral -->
    <div class="bg-white border-r border-gray-200 w-64 flex-shrink-0">
        <div class="p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6">Administration</h2>
            
            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center px-3 py-2 bg-blue-50 text-blue-700 rounded-lg font-medium">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Tableau de bord
                </a>
                
                <a href="{{ route('admin.applications.index') }}" 
                   class="flex items-center px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Candidatures
                </a>
                
                <a href="{{ route('applications.create') }}" 
                   class="flex items-center px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nouvelle candidature
                </a>
                
                <a href="#" 
                   class="flex items-center px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Utilisateurs
                </a>
            </nav>
            
            <!-- Section en attente -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-sm font-medium text-gray-900 mb-3">En attente</h3>
                <a href="{{ route('admin.applications.index') }}?status=pending" 
                   class="flex items-center px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="flex-1">Candidatures à traiter</span>
                    @if($pendingCount = \App\Models\Application::where('status', 'pending')->orWhereNull('status')->count())
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                            {{ $pendingCount }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="flex-1 p-6">
        
        <!-- En-tête -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Tableau de bord</h1>
            <p class="text-gray-600 mt-1">Vue d'ensemble de votre système</p>
        </div>

        <!-- Cartes statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            
            <!-- Total candidatures -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="p-2 rounded-lg bg-blue-100 mr-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total</p>
                        <p class="text-xl font-bold text-gray-900">{{ \App\Models\Application::count() }}</p>
                    </div>
                </div>
            </div>

            <!-- En attente -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="p-2 rounded-lg bg-yellow-100 mr-3">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">En attente</p>
                        <p class="text-xl font-bold text-gray-900">{{ \App\Models\Application::where('status', 'pending')->orWhereNull('status')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Acceptées -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="p-2 rounded-lg bg-green-100 mr-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Acceptées</p>
                        <p class="text-xl font-bold text-gray-900">{{ \App\Models\Application::where('status', 'accepted')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Rejetées -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="p-2 rounded-lg bg-red-100 mr-3">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Rejetées</p>
                        <p class="text-xl font-bold text-gray-900">{{ \App\Models\Application::where('status', 'rejected')->count() }}</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Contenu principal -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Dernières candidatures -->
            <div class="lg:col-span-2 bg-white border border-gray-200 rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Dernières candidatures</h2>
                    <a href="{{ route('admin.applications.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                        Voir tout →
                    </a>
                </div>

                <div class="space-y-3">
                    @foreach(\App\Models\Application::orderBy('created_at', 'desc')->take(5)->get() as $application)
                        <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-blue-600 font-medium text-sm">
                                        {{ substr($application->name, 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 text-sm">{{ $application->name }}</p>
                                    <p class="text-gray-600 text-xs">{{ $application->email }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                    @if($application->status === 'accepted')
                                        bg-green-100 text-green-800
                                    @elseif($application->status === 'rejected')
                                        bg-red-100 text-red-800
                                    @else
                                        bg-yellow-100 text-yellow-800
                                    @endif">
                                    @if($application->status === 'accepted')
                                        Accepté
                                    @elseif($application->status === 'rejected')
                                        Rejeté
                                    @else
                                        En attente
                                    @endif
                                </span>
                                <a href="{{ route('admin.applications.show', $application->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 text-sm">
                                    Voir
                                </a>
                            </div>
                        </div>
                    @endforeach

                    @if(\App\Models\Application::count() === 0)
                        <div class="text-center py-6">
                            <svg class="w-10 h-10 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="text-gray-600 text-sm">Aucune candidature pour le moment</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Statistiques -->
            <div class="space-y-6">

                <!-- Taux d'acceptation -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Taux d'acceptation</h3>
                    <div class="text-center">
                        @php
                            $total = \App\Models\Application::count();
                            $accepted = \App\Models\Application::where('status', 'accepted')->count();
                            $rate = $total > 0 ? round(($accepted / $total) * 100, 1) : 0;
                        @endphp
                        <div class="text-3xl font-bold text-gray-900 mb-2">{{ $rate }}%</div>
                        <p class="text-gray-600 text-sm">{{ $accepted }} sur {{ $total }} candidatures</p>
                    </div>
                </div>

                <!-- Ce mois -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Ce mois</h3>
                    <div class="text-center">
                        @php
                            $thisMonth = \App\Models\Application::whereMonth('created_at', now()->month)->count();
                        @endphp
                        <div class="text-3xl font-bold text-gray-900 mb-2">{{ $thisMonth }}</div>
                        <p class="text-gray-600 text-sm">Nouvelles candidatures</p>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>
@endsection