<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Candidature Acceptée</title>
</head>
<body>
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
        <h2 style="color: #10B981;">Félicitations ! 🎉</h2>
        
        <p>Bonjour <strong>{{ $application->nom }}</strong>,</p>
        
        <p>Nous sommes ravis de vous informer que votre candidature a été <strong>acceptée</strong> !</p>
        
        <div style="background-color: #F0F9FF; padding: 15px; border-radius: 8px; margin: 20px 0;">
            <p><strong>Détails de votre candidature :</strong></p>
            <ul>
                <li><strong>Nom :</strong> {{ $application->nom }}</li>
                <li><strong>Email :</strong> {{ $application->email }}</li>
                <li><strong>Date :</strong> {{ $application->created_at->format('d/m/Y') }}</li>
            </ul>
        </div>
        
        <p>Nous vous contacterons très prochainement pour la suite du processus.</p>
        
        <p>Cordialement,<br>
        <strong>L'équipe de recrutement</strong></p>
        
        <hr style="margin: 30px 0;">
        <p style="color: #6B7280; font-size: 12px;">
            Ceci est un message automatique, merci de ne pas y répondre.
        </p>
    </div>
</body>
</html>