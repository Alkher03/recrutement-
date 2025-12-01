<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Recrutement</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                
                <div class="flex items-center space-x-4">
                    <!-- NOUVEAU BOUTON ACCUEIL -->
                    <a href="/" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                         Accueil
                    </a>
                    <span class="text-gray-700">Bienvenue, Admin</span>
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Cartes statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <!-- Total candidatures -->
                <div class="bg-white shadow-sm rounded-lg border p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Candidatures</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ \App\Models\Application::count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Candidatures acceptées -->
                <div class="bg-white shadow-sm rounded-lg border p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 mr-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Acceptées</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ \App\Models\Application::where('status', 'accepted')->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Candidatures en attente -->
                <div class="bg-white shadow-sm rounded-lg border p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 mr-4">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">En attente</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ \App\Models\Application::where('status', 'pending')->orWhereNull('status')->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Candidatures rejetées -->
                <div class="bg-white shadow-sm rounded-lg border p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-red-100 mr-4">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Rejetées</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ \App\Models\Application::where('status', 'rejected')->count() }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Contenu principal -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Dernières candidatures -->
                <div class="lg:col-span-2 bg-white shadow-sm rounded-lg border p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Dernières Candidatures</h3>
                        <a href="/admin/applications" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Voir tout →
                        </a>
                    </div>

                    <div class="space-y-4">
                        @php
                            $applications = \App\Models\Application::orderBy('created_at', 'desc')->take(5)->get();
                        @endphp

                        @foreach($applications as $application)
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                        <span class="text-blue-600 font-semibold text-sm">
                                            {{ substr($application->name, 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $application->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $application->email }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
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
                                    <a href="/admin/applications/{{ $application->id }}" 
                                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        Voir
                                    </a>
                                </div>
                            </div>
                        @endforeach

                        @if($applications->count() === 0)
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="text-gray-600">Aucune candidature pour le moment</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Actions rapides et statistiques -->
                <div class="space-y-6">

                    <!-- Actions rapides -->
                    <div class="bg-white shadow-sm rounded-lg border p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions Rapides</h3>
                        <div class="space-y-3">
                            <a href="/admin/applications" 
                               class="flex items-center p-3 rounded-lg border border-gray-200 hover:bg-blue-50 hover:border-blue-200 transition-colors duration-200">
                                <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span class="font-medium text-gray-700">Gérer les candidatures</span>
                            </a>
                            
                            <!-- Lien vers /postuler -->
                            <a href="/postuler" 
                               target="_blank"
                               class="flex items-center p-3 rounded-lg border border-gray-200 hover:bg-green-50 hover:border-green-200 transition-colors duration-200">
                                <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <span class="font-medium text-gray-700">Nouvelle candidature</span>
                            </a>

                          
                            <a href="/" 
                               class="flex items-center p-3 rounded-lg border border-gray-200 hover:bg-purple-50 hover:border-purple-200 transition-colors duration-200">
                                <svg class="w-5 h-5 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span class="font-medium text-gray-700">Retour à l'accueil</span>
                            </a>

                            @if(\App\Models\Application::where('status', 'pending')->orWhereNull('status')->count() > 0)
                                <a href="/admin/applications?status=pending" 
                                   class="flex items-center p-3 rounded-lg border border-gray-200 hover:bg-yellow-50 hover:border-yellow-200 transition-colors duration-200">
                                    <svg class="w-5 h-5 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="font-medium text-gray-700">
                                        Candidatures en attente ({{ \App\Models\Application::where('status', 'pending')->orWhereNull('status')->count() }})
                                    </span>
                                </a>
                            @endif
                        </div>
                    </div>

                    
                    <div class="bg-white shadow-sm rounded-lg border p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistiques</h3>
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-sm text-gray-600 mb-1">
                                    <span>Taux d'acceptation</span>
                                    <span class="font-semibold text-gray-900">
                                        @php
                                            $total = \App\Models\Application::count();
                                            $accepted = \App\Models\Application::where('status', 'accepted')->count();
                                            $rate = $total > 0 ? round(($accepted / $total) * 100, 1) : 0;
                                        @endphp
                                        {{ $rate }}%
                                    </span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-600 h-2 rounded-full" style="width: {{ $rate }}%"></div>
                                </div>
                            </div>
                            
                            <div>
                                <div class="flex justify-between text-sm text-gray-600 mb-1">
                                    <span>Candidatures ce mois</span>
                                    <span class="font-semibold text-gray-900">
                                        {{ \App\Models\Application::whereMonth('created_at', now()->month)->count() }}
                                    </span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(100, (\App\Models\Application::whereMonth('created_at', now()->month)->count() / max(1, \App\Models\Application::count())) * 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

</body>
</html>