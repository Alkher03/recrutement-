<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Candidature - Mise à jour</title>
</head>
<body>
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
        <h2 style="color: #EF4444;">Mise à jour de votre candidature</h2>
        
        <p>Bonjour <strong>{{ $application->nom }}</strong>,</p>
        
        <p>Nous vous remercions pour l'intérêt que vous avez porté à notre entreprise.</p>
        
        <p>Après examen attentif de votre profil, nous regrettons de vous informer que votre candidature n'a pas été retenue pour ce poste.</p>
        
        <div style="background-color: #FEF2F2; padding: 15px; border-radius: 8px; margin: 20px 0;">
            <p><strong>Détails de votre candidature :</strong></p>
            <ul>
                <li><strong>Nom :</strong> {{ $application->nom }}</li>
                <li><strong>Email :</strong> {{ $application->email }}</li>
                <li><strong>Date :</strong> {{ $application->created_at->format('d/m/Y') }}</li>
            </ul>
        </div>
        
        <p>Nous conservons votre CV dans notre base de données et ne manquerons pas de vous recontacter si une opportunité correspondant à votre profil se présente.</p>
        
        <p>Nous vous souhaitons beaucoup de succès dans vos recherches futures.</p>
        
        <p>Cordialement,<br>
        <strong>L'équipe de recrutement</strong></p>
        
        <hr style="margin: 30px 0;">
        <p style="color: #6B7280; font-size: 12px;">
            Ceci est un message automatique, merci de ne pas y répondre.
        </p>
    </div>
</body>
</html>