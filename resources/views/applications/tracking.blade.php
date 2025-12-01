@extends('layouts.app')

@section('title', 'Suivi de Candidature')

@section('content')
<div class="min-h-screen bg-white py-8">
    <div class="max-w-4xl mx-auto px-4">
        
        <!-- Carte principale -->
        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
            
            <!-- En-tête -->
            <div class="bg-blue-600 px-6 py-4 text-white">
                <h1 class="text-xl font-bold">Suivi de Votre Candidature</h1>
                <p class="text-blue-100 text-sm mt-1">Restez informé de l'évolution de votre dossier</p>
            </div>

            <div class="p-6">
                <!-- STATUT TRÈS VISIBLE -->
                <div class="text-center mb-8">
                    @if($application->status === 'accepted')
                        <!-- ✅ ACCEPTÉ -->
                        <div class="inline-flex items-center px-6 py-4 rounded-lg bg-green-100 border border-green-300 mb-4">
                            <svg class="w-8 h-8 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div class="text-left">
                                <p class="text-green-800 font-bold text-lg"> FÉLICITATIONS !</p>
                                <p class="text-green-700">Votre candidature a été <strong>ACCEPTÉE</strong></p>
                            </div>
                        </div>
                        
                        <!-- MESSAGE IMPORTANT POUR L'ENTRETIEN -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-4">
                            <div class="flex items-start">
                                <div class="bg-blue-100 p-2 rounded-lg mr-4">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-blue-900 mb-2">📅 Votre Entretien est Programmé</h3>
                                    
                                    @if($application->interview_date)
                                        <p class="text-blue-800 mb-2">
                                            <strong>Vous êtes convoqué à un entretien le :</strong>
                                        </p>
                                        <div class="text-blue-700 text-sm space-y-1 mb-3">
                                            <p>• <strong>Date et heure :</strong> 
                                                {{ \Carbon\Carbon::parse($application->interview_date)->format('d/m/Y à H:i') }}
                                            </p>
                                            <p>• <strong>Lieu :</strong> Nos bureaux - Tokoin, Lomé</p>
                                            <p>• <strong>Contact :</strong> recrutement@entreprise.com / +228 90 12 34 56</p>
                                            <p>• <strong>Documents à apporter :</strong> CV, pièce d'identité, diplômes</p>
                                        </div>
                                        <p class="text-blue-600 text-sm font-medium">
                                            💡 <em>Merci de vous présenter 15 minutes avant l'horaire prévu.</em>
                                        </p>
                                    @else
                                        <p class="text-blue-800 mb-2">
                                            <strong>Votre entretien sera programmé prochainement.</strong>
                                        </p>
                                        <p class="text-blue-700 text-sm">
                                            Notre équipe vous contactera dans les plus brefs délais pour convenir d'une date.
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <p class="text-green-600 font-medium">
                            @if($application->interview_date)
                                Nous avons hâte de vous rencontrer lors de votre entretien !
                            @else
                                Notre équipe vous contactera très prochainement pour programmer votre entretien.
                            @endif
                        </p>

                    @elseif($application->status === 'rejected')
                        <!-- ❌ REJETÉ -->
                        <div class="inline-flex items-center px-6 py-4 rounded-lg bg-red-100 border border-red-300 mb-4">
                            <svg class="w-8 h-8 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <div class="text-left">
                                <p class="text-red-800 font-bold text-lg">Candidature non retenue</p>
                                <p class="text-red-700">Votre dossier a été <strong>REJETÉ</strong></p>
                            </div>
                        </div>
                        <p class="text-red-600">
                            Nous vous remercions pour l'intérêt que vous portez à notre entreprise. 
                            Votre profil a été étudié avec attention.
                        </p>

                    @else
                        <!-- ⏳ EN ATTENTE -->
                        <div class="inline-flex items-center px-6 py-4 rounded-lg bg-yellow-100 border border-yellow-300 mb-4">
                            <svg class="w-8 h-8 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div class="text-left">
                                <p class="text-yellow-800 font-bold text-lg">Candidature en cours d'étude</p>
                                <p class="text-yellow-700">Votre dossier est <strong>EN ATTENTE</strong> de décision</p>
                            </div>
                        </div>
                        <p class="text-yellow-600">
                            Votre candidature est actuellement en cours d'examen par notre équipe de recrutement.
                            Vous serez informé dès qu'une décision sera prise.
                        </p>
                    @endif
                </div>

                <!-- Informations candidat -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <h3 class="font-semibold text-gray-900 mb-3">Vos Informations</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Nom :</span>
                                <span class="font-medium">{{ $application->nom }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Email :</span>
                                <span class="font-medium">{{ $application->email }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Téléphone :</span>
                                <span class="font-medium">{{ $application->telephone ?? 'Non renseigné' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <h3 class="font-semibold text-gray-900 mb-3">Détails de la Candidature</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Date de candidature :</span>
                                <span class="font-medium">
                                    @php
                                        // Conversion sécurisée en date
                                        $createdAt = $application->created_at;
                                        if (is_string($createdAt)) {
                                            $createdAt = \Carbon\Carbon::parse($createdAt);
                                        }
                                        echo $createdAt->format('d/m/Y à H:i');
                                    @endphp
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Dernière mise à jour :</span>
                                <span class="font-medium">
                                    @if($application->status_updated_at)
                                        @php
                                            // Conversion sécurisée en date
                                            $updatedAt = $application->status_updated_at;
                                            if (is_string($updatedAt)) {
                                                $updatedAt = \Carbon\Carbon::parse($updatedAt);
                                            }
                                            echo $updatedAt->format('d/m/Y à H:i');
                                        @endphp
                                    @else
                                        En attente
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Référence :</span>
                                <span class="font-medium text-blue-600">{{ $application->token }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timeline du processus -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Progression de Votre Dossier</h3>
                    
                    <div class="space-y-6">
                        <!-- Étape 1 -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-900 font-medium">Candidature reçue</p>
                                <p class="text-gray-600 text-sm">
                                    @php
                                        $createdAt = $application->created_at;
                                        if (is_string($createdAt)) {
                                            $createdAt = \Carbon\Carbon::parse($createdAt);
                                        }
                                        echo $createdAt->format('d/m/Y à H:i');
                                    @endphp
                                </p>
                            </div>
                        </div>

                        <!-- Étape 2 -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded-full 
                                    @if($application->status !== 'pending') bg-green-500
                                    @else bg-gray-300 @endif flex items-center justify-center">
                                    @if($application->status !== 'pending')
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <div class="w-2 h-2 bg-white rounded-full"></div>
                                    @endif
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-900 font-medium">Examen du dossier</p>
                                <p class="text-gray-600 text-sm">
                                    @if($application->status !== 'pending')
                                        Terminé le 
                                        @if($application->status_updated_at)
                                            @php
                                                $updatedAt = $application->status_updated_at;
                                                if (is_string($updatedAt)) {
                                                    $updatedAt = \Carbon\Carbon::parse($updatedAt);
                                                }
                                                echo $updatedAt->format('d/m/Y');
                                            @endphp
                                        @else
                                            Date non disponible
                                        @endif
                                    @else
                                        En cours...
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Étape 3 -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded-full 
                                    @if(in_array($application->status, ['accepted', 'rejected'])) bg-green-500
                                    @else bg-gray-300 @endif flex items-center justify-center">
                                    @if(in_array($application->status, ['accepted', 'rejected']))
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <div class="w-2 h-2 bg-white rounded-full"></div>
                                    @endif
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-900 font-medium">Décision finale</p>
                                <p class="text-gray-600 text-sm">
                                    @if(in_array($application->status, ['accepted', 'rejected']))
                                        <strong class="{{ $application->status === 'accepted' ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $application->status === 'accepted' ? 'Accepté' : 'Non retenu' }}
                                        </strong> 
                                        @if($application->status_updated_at)
                                            - 
                                            @php
                                                $updatedAt = $application->status_updated_at;
                                                if (is_string($updatedAt)) {
                                                    $updatedAt = \Carbon\Carbon::parse($updatedAt);
                                                }
                                                echo $updatedAt->format('d/m/Y à H:i');
                                            @endphp
                                        @endif
                                    @else
                                        En attente
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Étape 4 (seulement si accepté) -->
                        @if($application->status === 'accepted')
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-900 font-medium">Entretien programmé</p>
                                <p class="text-gray-600 text-sm">
                                    @if($application->interview_date)
                                        <strong class="text-blue-600">
                                            Le {{ \Carbon\Carbon::parse($application->interview_date)->format('d/m/Y à H:i') }}
                                        </strong>
                                        <br>
                                        <span class="text-blue-500">✓ Date confirmée</span>
                                    @else
                                        <strong class="text-blue-600">En attente de programmation</strong>
                                        <br>
                                        <span class="text-blue-500">Vous serez contacté prochainement</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Informations importantes -->
                <div class="mt-8 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <h4 class="font-semibold text-blue-900 mb-2">📌 Important</h4>
                    <ul class="text-blue-800 space-y-1 text-sm">
                        <li>• Conservez ce lien pour suivre l'évolution de votre candidature</li>
                        <li>• Les mises à jour sont effectuées en temps réel</li>
                        <li>• Contact : recrutement@entreprise.com en cas de question</li>
                        @if($application->status === 'accepted' && $application->interview_date)
                        <li class="font-semibold text-green-700">• ✅ Votre entretien est programmé le 
                            <strong>{{ \Carbon\Carbon::parse($application->interview_date)->format('d/m/Y à H:i') }}</strong>
                        </li>
                        @elseif($application->status === 'accepted')
                        <li class="font-semibold text-yellow-700">• 📅 Votre entretien sera programmé prochainement</li>
                        @endif
                    </ul>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection