@extends('layouts.app')

@section('title', 'Postuler - Notre Entreprise')

@section('content')
<div class="min-h-screen bg-white py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête simple -->
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-3">Postuler chez nous</h1>
            <p class="text-gray-600">
                Vous souhaitez nous rejoindre ? Remplissez ce formulaire et nous étudierons votre candidature.
            </p>
        </div>

        <!-- Carte du formulaire -->
        <div class="bg-white border border-gray-300 rounded-lg shadow-sm">
            
            <!-- En-tête sobre -->
            <div class="bg-blue-600 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Votre candidature</h2>
            </div>

            <!-- Corps du formulaire -->
            <div class="p-6">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border border-green-400 rounded-lg">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-green-800">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-100 border border-red-400 rounded-lg">
                        <div class="flex items-center mb-2">
                            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-red-800 font-medium">Quelques erreurs à corriger :</span>
                        </div>
                        <ul class="text-red-700 text-sm list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- FORMULAIRE AVEC PROTECTION CSRF RENFORCÉE -->
                <form action="{{ route('applications.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="applicationForm">
                    @csrf
                    
                    <!-- Token CSRF manuel en plus -->
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                    <!-- Informations personnelles -->
                    <div class="space-y-4">
                        <!-- Nom complet -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                Nom complet *
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}"
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                                   placeholder="Votre nom et prénom">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                Email *
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}"
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror"
                                   placeholder="votre@email.com">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Téléphone -->
                        <div>
                            <label for="telephone" class="block text-sm font-medium text-gray-700 mb-1">
                                Téléphone *
                            </label>
                            <input type="tel" 
                                   id="telephone" 
                                   name="telephone" 
                                   value="{{ old('telephone') }}"
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('telephone') border-red-500 @enderror"
                                   placeholder="Votre numéro">
                            @error('telephone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Lettre de motivation -->
                    <div>
                        <label for="lettre" class="block text-sm font-medium text-gray-700 mb-1">
                            Lettre de motivation *
                        </label>
                        <textarea id="lettre" 
                                  name="lettre" 
                                  rows="5"
                                  required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('lettre') border-red-500 @enderror"
                                  placeholder="Pourquoi souhaitez-vous nous rejoindre ?">{{ old('lettre') }}</textarea>
                        @error('lettre')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Upload CV -->
                    <div>
                        <label for="cv" class="block text-sm font-medium text-gray-700 mb-2">
                            Votre CV (PDF) *
                        </label>
                        <div class="border border-gray-300 rounded-md p-4 bg-gray-50">
                            <div class="text-center">
                                <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p class="text-sm text-gray-600 mb-2">Glissez votre fichier ici ou</p>
                                <label for="cv" class="cursor-pointer bg-white border border-gray-300 rounded-md px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Choisir un fichier
                                    <input id="cv" name="cv" type="file" accept=".pdf" required class="sr-only">
                                </label>
                                <p class="text-xs text-gray-500 mt-2">PDF - 2MB maximum</p>
                            </div>
                        </div>
                        @error('cv')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Boutons d'action -->
                    <div class="pt-4 flex gap-3">
                        <!-- Bouton Retour Accueil -->
                        <a href="{{ url('/') }}" 
                           class="flex-1 bg-gray-600 text-white py-3 px-6 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 font-medium text-center">
                            ← Retour à l'accueil
                        </a>
                        
                        <!-- Bouton Soumettre -->
                        <button type="submit" 
                                class="flex-1 bg-blue-600 text-white py-3 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 font-medium"
                                id="submitBtn">
                            Envoyer ma candidature
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <!-- Informations complémentaires -->
        <div class="mt-8 text-center">
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                <p class="text-sm text-gray-600">
                    Après envoi, vous recevrez un lien unique pour suivre l'avancement de votre candidature.
                </p>
                <p class="text-sm text-gray-600 mt-1">
                    Questions ? <a href="mailto:recrutement@entreprise.com" class="text-blue-600 hover:text-blue-500">recrutement@entreprise.com</a>
                </p>
            </div>
        </div>

    </div>
</div>

<script>
// Protection contre les doubles clics
document.getElementById('applicationForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Envoi en cours...';
});
</script>
@endsection