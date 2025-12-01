@extends('layouts.app')

@section('title', 'Gestion des Candidatures')

@section('content')
<div class="min-h-screen bg-gray-50 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête compact -->
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Candidatures</h1>
                <p class="text-gray-600 text-sm mt-1">{{ $applications->total() }} candidature(s)</p>
            </div>
            <button onclick="window.print()" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Exporter
            </button>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-md bg-green-50 p-3 border border-green-200">
                <div class="flex items-center">
                    <svg class="h-4 w-4 text-green-400 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Statistiques compactes -->
        <div class="grid grid-cols-4 gap-3 mb-6">
            <div class="bg-white rounded-lg border border-gray-200 p-3 text-center cursor-pointer hover:bg-gray-50" onclick="window.location='?status=all'">
                <div class="text-lg font-bold text-gray-900">{{ $stats['all'] }}</div>
                <div class="text-xs text-gray-600">Total</div>
            </div>
            <div class="bg-white rounded-lg border border-yellow-200 p-3 text-center cursor-pointer hover:bg-yellow-50" onclick="window.location='?status=pending'">
                <div class="text-lg font-bold text-yellow-600">{{ $stats['pending'] }}</div>
                <div class="text-xs text-yellow-600">En attente</div>
            </div>
            <div class="bg-white rounded-lg border border-green-200 p-3 text-center cursor-pointer hover:bg-green-50" onclick="window.location='?status=accepted'">
                <div class="text-lg font-bold text-green-600">{{ $stats['accepted'] }}</div>
                <div class="text-xs text-green-600">Acceptées</div>
            </div>
            <div class="bg-white rounded-lg border border-red-200 p-3 text-center cursor-pointer hover:bg-red-50" onclick="window.location='?status=rejected'">
                <div class="text-lg font-bold text-red-600">{{ $stats['rejected'] }}</div>
                <div class="text-xs text-red-600">Rejetées</div>
            </div>
        </div>

        <!-- Filtres horizontaux simplifiés -->
        <div class="bg-white rounded-lg border border-gray-200 mb-6">
            <div class="p-4">
                <form method="GET" action="{{ route('admin.applications.index') }}">
                    <div class="flex flex-col sm:flex-row gap-4 items-end">
                        <!-- Recherche par nom -->
                        <div class="flex-1">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Nom</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <input type="text" 
                                       name="search_name" 
                                       value="{{ request('search_name') }}"
                                       placeholder="Rechercher par nom..."
                                       class="block w-full pl-8 pr-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <!-- Recherche par email -->
                        <div class="flex-1">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <input type="text" 
                                       name="search_email" 
                                       value="{{ request('search_email') }}"
                                       placeholder="Rechercher par email..."
                                       class="block w-full pl-8 pr-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <!-- Statut -->
                        <div class="sm:w-40">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Statut</label>
                            <select name="status" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Tous les statuts</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Acceptées</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejetées</option>
                            </select>
                        </div>

                        <!-- Boutons -->
                        <div class="flex gap-2">
                            <a href="{{ route('admin.applications.index') }}" 
                               class="px-4 py-2 text-sm border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                Réinitialiser
                            </a>
                            <button type="submit" 
                                    class="px-4 py-2 text-sm border border-transparent rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                                Appliquer
                            </button>
                        </div>
                    </div>

                    <!-- Filtres actifs -->
                    @if(request()->anyFilled(['search_name', 'search_email', 'status']))
                    <div class="mt-3 pt-3 border-t border-gray-200">
                        <p class="text-xs font-medium text-gray-700 mb-2">Filtres actifs :</p>
                        <div class="flex flex-wrap gap-1">
                            @if(request('search_name'))
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-blue-100 text-blue-800">
                                Nom: "{{ request('search_name') }}"
                                <a href="{{ request()->fullUrlWithQuery(['search_name' => null]) }}" class="ml-1 text-blue-600 hover:text-blue-800">×</a>
                            </span>
                            @endif
                            @if(request('search_email'))
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-blue-100 text-blue-800">
                                Email: "{{ request('search_email') }}"
                                <a href="{{ request()->fullUrlWithQuery(['search_email' => null]) }}" class="ml-1 text-blue-600 hover:text-blue-800">×</a>
                            </span>
                            @endif
                            @if(request('status') && request('status') !== 'all')
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-blue-100 text-blue-800">
                                Statut: {{ ucfirst(request('status')) }}
                                <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}" class="ml-1 text-blue-600 hover:text-blue-800">×</a>
                            </span>
                            @endif
                        </div>
                    </div>
                    @endif
                </form>
            </div>
        </div>

        <!-- Liste des candidatures compacte -->
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 bg-gray-50 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-sm font-semibold text-gray-900">
                        Liste des candidatures
                    </h3>
                    <span class="text-xs text-gray-600">
                        {{ $applications->firstItem() ?? 0 }}-{{ $applications->lastItem() ?? 0 }} sur {{ $applications->total() }}
                    </span>
                </div>
            </div>

            <div class="divide-y divide-gray-200">
                @forelse($applications as $application)
                <div class="p-4 hover:bg-gray-50 transition-colors duration-150">
                    <div class="flex items-center justify-between">
                        <!-- Informations principales -->
                        <div class="flex items-center space-x-3 flex-1 min-w-0">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-white font-semibold text-sm uppercase">
                                    {{ substr($application->nom, 0, 1) }}
                                </span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center space-x-2">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $application->nom }}</p>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium 
                                        @if($application->status === 'accepted') bg-green-100 text-green-800
                                        @elseif($application->status === 'rejected') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        @if($application->status === 'accepted') ✓
                                        @elseif($application->status === 'rejected') ✕
                                        @else ⏳ @endif
                                    </span>
                                </div>
                                <p class="text-xs text-gray-600 truncate">{{ $application->email }}</p>
                                <p class="text-xs text-gray-500">{{ $application->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>

                        <!-- Actions et flèche -->
                        <div class="flex items-center space-x-2">
                            <!-- Actions rapides -->
                            @if($application->status === 'pending')
                            <div class="flex space-x-1">
                                <form method="POST" action="{{ route('admin.applications.accept', $application->id) }}" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="p-1 text-green-600 hover:text-green-800 rounded"
                                            onclick="return confirm('Accepter cette candidature ?')"
                                            title="Accepter">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.applications.reject', $application->id) }}" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="p-1 text-red-600 hover:text-red-800 rounded"
                                            onclick="return confirm('Rejeter cette candidature ?')"
                                            title="Rejeter">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                            @endif

                            <!-- Bouton détails avec flèche -->
                            <button onclick="toggleDetails({{ $application->id }})" 
                                    class="p-1 text-gray-400 hover:text-gray-600 transition-colors"
                                    title="Voir les détails">
                                <svg id="arrow-{{ $application->id }}" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Détails cachés -->
                    <div id="details-{{ $application->id }}" class="hidden mt-3 pt-3 border-t border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <div class="space-y-2">
                                    @if($application->telephone)
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        {{ $application->telephone }}
                                    </div>
                                    @endif
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        Postulé le {{ $application->created_at->format('d/m/Y à H:i') }}
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.applications.show', $application->id) }}" 
                                       class="inline-flex items-center px-3 py-1 text-xs border border-gray-300 rounded text-gray-700 bg-white hover:bg-gray-50">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Détails
                                    </a>
                                    @if($application->cv_path)
                                    <a href="{{ asset('storage/' . $application->cv_path) }}" 
                                       target="_blank"
                                       class="inline-flex items-center px-3 py-1 text-xs border border-gray-300 rounded text-gray-700 bg-white hover:bg-gray-50">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        CV
                                    </a>
                                    @endif
                                </div>
                                @if($application->status !== 'pending')
                                <div class="mt-2 text-xs text-gray-600">
                                    @if($application->status === 'accepted')
                                    <span class="text-green-600">✓ Acceptée 
                                        @if($application->status_updated_at)
                                        le {{ \Carbon\Carbon::parse($application->status_updated_at)->format('d/m/Y') }}
                                        @endif
                                    </span>
                                    @else
                                    <span class="text-red-600">✕ Rejetée 
                                        @if($application->status_updated_at)
                                        le {{ \Carbon\Carbon::parse($application->status_updated_at)->format('d/m/Y') }}
                                        @endif
                                    </span>
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-gray-500 text-sm">Aucune candidature trouvée</p>
                    @if(request()->anyFilled(['search_name', 'search_email', 'status']))
                    <p class="text-gray-400 text-xs mt-1">Modifiez vos critères de recherche</p>
                    @endif
                </div>
                @endforelse
            </div>

            <!-- Pagination compacte -->
            @if($applications->hasPages())
            <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
                {{ $applications->links() }}
            </div>
            @endif
        </div>

    </div>
</div>

<script>
function toggleDetails(applicationId) {
    const details = document.getElementById('details-' + applicationId);
    const arrow = document.getElementById('arrow-' + applicationId);
    
    if (details.classList.contains('hidden')) {
        details.classList.remove('hidden');
        arrow.classList.add('rotate-180');
    } else {
        details.classList.add('hidden');
        arrow.classList.remove('rotate-180');
    }
}
</script>

<style>
.rotate-180 {
    transform: rotate(180deg);
}
</style>
@endsection