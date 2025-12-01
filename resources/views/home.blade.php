@extends('layouts.app')

@section('title', 'Accueil - ' . config('app.name'))

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Hero Section -->
        <div class="text-center py-16">
            <h1 class="text-5xl font-bold text-gray-900 mb-6">
                Bienvenue sur 
                <span class="text-blue-600">{{ config('app.name', 'Recrutement') }}</span>
            </h1>
            <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                Votre plateforme de recrutement moderne et efficace. 
                Trouvez les meilleurs talents ou postulez pour rejoindre notre équipe dynamique.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('applications.create') }}" 
                   class="bg-blue-600 text-white px-8 py-4 rounded-lg shadow-lg hover:bg-blue-700 transition-colors text-lg font-semibold">
                    🚀 Postuler maintenant
                </a>
                @auth
                    
                @else
                    <a href="{{ route('login') }}" 
                       class="bg-gray-600 text-white px-8 py-4 rounded-lg shadow-lg hover:bg-gray-700 transition-colors text-lg font-semibold">
                        🔐 Espace Admin
                    </a>
                @endauth
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">
                    {{ \App\Models\Application::count() }}
                </div>
                <div class="text-gray-600">Candidatures reçues</div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-green-600 mb-2">
                    {{ \App\Models\Application::where('status', 'accepted')->count() }}
                </div>
                <div class="text-gray-600">Candidatures acceptées</div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-purple-600 mb-2">
                    {{ \App\Models\User::count() }}
                </div>
                <div class="text-gray-600">Utilisateurs actifs</div>
            </div>
        </div>

        <!-- Features -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-blue-600 text-4xl mb-4">📋</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Postulation Simplifiée</h3>
                <p class="text-gray-600">
                    Postulez en quelques minutes avec notre formulaire intuitif. 
                    Téléchargez votre CV et votre lettre de motivation facilement.
                </p>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-green-600 text-4xl mb-4">⚡</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Traitement Rapide</h3>
                <p class="text-gray-600">
                    Notre équire traite rapidement chaque candidature. 
                    Suivez l'évolution de votre dossier en temps réel.
                </p>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-purple-600 text-4xl mb-4">🔒</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Sécurité des Données</h3>
                <p class="text-gray-600">
                    Vos informations sont sécurisées et confidentielles. 
                    Nous respectons strictement la protection des données personnelles.
                </p>
            </div>
        </div>

        <!-- Processus de recrutement -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-16">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">
                Comment ça marche ?
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">📝</span>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">1. Postulez</h3>
                    <p class="text-gray-600 text-sm">Remplissez le formulaire en ligne</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">📨</span>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">2. Soumettez</h3>
                    <p class="text-gray-600 text-sm">Envoyez votre candidature</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">👀</span>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">3. Évaluation</h3>
                    <p class="text-gray-600 text-sm">Notre équipe étudie votre profil</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">✅</span>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">4. Réponse</h3>
                    <p class="text-gray-600 text-sm">Recevez une réponse sous 48h</p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-12 text-white">
            <h2 class="text-3xl font-bold mb-4">Prêt à nous rejoindre ?</h2>
            <p class="text-xl mb-8 opacity-90">
                Postulez dès maintenant et démarrez votre nouvelle aventure professionnelle.
            </p>
            <a href="{{ route('applications.create') }}" 
               class="bg-white text-blue-600 px-8 py-4 rounded-lg shadow-lg hover:bg-gray-100 transition-colors text-lg font-semibold inline-block">
                Commencer ma candidature
            </a>
        </div>

    </div>
</div>
@endsection