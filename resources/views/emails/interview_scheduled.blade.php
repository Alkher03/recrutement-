<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Entretien Programmé</title>
</head>
<body>
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
        <h2 style="color: #10B981;">🎉 Entretien Programmé !</h2>
        
        <p>Bonjour <strong>{{ $application->nom }}</strong>,</p>
        
        <p>Félicitations ! Votre candidature a été acceptée et nous sommes ravis de vous convier à un entretien.</p>
        
        <div style="background-color: #F0F9FF; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #3B82F6;">
            <h3 style="color: #1E40AF; margin-top: 0;">📅 Détails de votre entretien :</h3>
            <p><strong>Date et heure :</strong> {{ \Carbon\Carbon::parse($application->interview_date)->format('d/m/Y à H:i') }}</p>
            <p><strong>Lieu :</strong> Nos bureaux - Tokoin, Lomé</p>
            <p><strong>Contact :</strong> recrutement@entreprise.com / +228 90 12 34 56</p>
        </div>

        <div style="background-color: #FFFBEB; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #F59E0B;">
            <h4 style="color: #92400E; margin-top: 0;">📋 Documents à apporter :</h4>
            <ul>
                <li>Votre CV actualisé</li>
                <li>Pièce d'identité (CNI ou Passeport)</li>
                <li>Copie de vos diplômes et attestations</li>
                <li>Éventuellement vos derniers bulletins de salaire</li>
            </ul>
        </div>

        <p><strong>💡 Important :</strong> Merci de vous présenter 15 minutes avant l'horaire prévu.</p>
        
        <p>Nous avons hâte de faire votre connaissance !</p>
        
        <p>Cordialement,<br>
        <strong>L'équipe de recrutement</strong></p>
        
        <hr style="margin: 30px 0;">
        <p style="color: #6B7280; font-size: 12px;">
            Ceci est un message automatique, merci de ne pas y répondre.
        </p>
    </div>
</body>
</html>