<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApplicationAccepted;
use App\Mail\ApplicationRejected;
use App\Mail\InterviewScheduled;
use Carbon\Carbon;

class ApplicationController extends Controller
{
    /**
     * Liste admin avec nouveaux filtres
     */
    public function index(Request $request)
    {
        $query = Application::query();
        
        // Filtre par nom
        if ($request->filled('search_name')) {
            $query->where('nom', 'LIKE', "%{$request->search_name}%");
        }
        
        // Filtre par email
        if ($request->filled('search_email')) {
            $query->where('email', 'LIKE', "%{$request->search_email}%");
        }
        
        // Filtre par statut
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        $applications = $query->orderBy('created_at', 'desc')->paginate(10);
        
        // Compter les candidatures par statut pour les badges
        $stats = [
            'all' => Application::count(),
            'pending' => Application::where('status', 'pending')->orWhereNull('status')->count(),
            'accepted' => Application::where('status', 'accepted')->count(),
            'rejected' => Application::where('status', 'rejected')->count(),
        ];
        
        return view('admin.applications.index', compact('applications', 'stats'));
    }

    /**
     * Show admin
     */
    public function show($id)
    {
        $application = Application::findOrFail($id);
        return view('admin.applications.show', compact('application'));
    }

    /**
     * Accepter une candidature + email
     */
    public function accept(Request $request, $id)
    {
        $request->validate([
            'interview_date' => 'required|date|after:now',
        ]);

        $application = Application::findOrFail($id);
        $application->status = 'accepted';
        $application->status_updated_at = now();
        $application->interview_date = $request->interview_date;
        $application->save();

        // Envoi de l'email d'acceptation avec date d'entretien
        try {
            Mail::to($application->email)->send(new InterviewScheduled($application));
            \Log::info('Email d\'entretien envoyé à: ' . $application->email);
            $emailStatus = ' et email d\'entretien envoyé';
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email entretien: ' . $e->getMessage());
            $emailStatus = ' mais erreur envoi email';
        }

        return back()->with('success', 'Candidature acceptée' . $emailStatus . '.');
    }

    /**
     * Rejeter une candidature + email
     */
    public function reject($id)
    {
        $application = Application::findOrFail($id);
        $application->status = 'rejected';
        $application->status_updated_at = now();
        $application->save();

        // Envoi de l'email de refus
        try {
            Mail::to($application->email)->send(new ApplicationRejected($application));
            \Log::info('Email de refus envoyé à: ' . $application->email);
            $emailStatus = ' et email envoyé';
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email refus: ' . $e->getMessage());
            $emailStatus = ' mais erreur envoi email';
        }

        return back()->with('success', 'Candidature rejetée' . $emailStatus . '.');
    }

    /**
     * Formulaire front
     */
    public function create()
    {
        return view('applications.create');
    }

    /**
     * Enregistrer une candidature
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'telephone' => 'nullable|string',
            'lettre' => 'nullable|string',
            'cv' => 'nullable|mimes:pdf|max:2048',
        ]);

        // Upload CV
        $cvPath = null;
        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('cvs', 'public');
        }

        // Créer la candidature
        $application = Application::create([
            'token' => Str::random(32),
            'nom' => $request->name,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'cover_letter_path' => $request->lettre,
            'cv_path' => $cvPath,
            'status' => 'pending',
            'status_updated_at' => null,
        ]);

        return redirect()->route('applications.tracking', ['token' => $application->token])
                        ->with('success', 'Candidature envoyée avec succès !');
    }

    /**
     * Page de suivi pour le candidat
     */
    public function tracking($token)
    {
        $application = Application::where('token', $token)->firstOrFail();
        
        return view('applications.tracking', compact('application'));
    }
}