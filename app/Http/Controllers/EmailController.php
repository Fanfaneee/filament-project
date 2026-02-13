<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmailController extends Controller
{
    public function index()
    {
        $logFile = storage_path('logs/laravel.log');
        
        if (!file_exists($logFile)) {
            return view('emails.index', ['emails' => [], 'message' => 'Aucun email capturé.']);
        }

        $content = file_get_contents($logFile);
        
        // Diviser en emails par la balise <html>
        $emailChunks = preg_split('/<html/', $content);
        array_shift($emailChunks); // Enlever le premier élément
        
        $emails = [];
        foreach (array_reverse($emailChunks) as $index => $chunk) {
            $emailHtml = '<html' . $chunk;
            
            // Extraire le contenu entre <html> et </html>
            if (preg_match('/<html.*?<\/html>/is', $emailHtml, $matches)) {
                // Extraire l'email destinataire
                $emailTo = 'Unknown';
                if (preg_match('/<p style="font-size: 12px;">Cet email a été envoyé à (.*?)<\/p>/is', $matches[0], $toMatch)) {
                    $emailTo = $toMatch[1];
                }
                
                // Extraire le sujet/titre
                $title = 'Email #' . (count($emails) + 1);
                if (preg_match('/<h1[^>]*>([^<]+)<\/h1>/i', $matches[0], $titleMatch)) {
                    $title = trim($titleMatch[1]);
                }
                
                $emails[] = [
                    'id' => count($emails),
                    'to' => $emailTo,
                    'title' => $title,
                    'html' => $matches[0],
                ];
            }
        }
        
        return view('emails.index', ['emails' => $emails]);
    }

    public function show($id)
    {
        $logFile = storage_path('logs/laravel.log');
        
        if (!file_exists($logFile)) {
            abort(404, 'Aucun email trouvé.');
        }

        $content = file_get_contents($logFile);
        $emailChunks = preg_split('/<html/', $content);
        array_shift($emailChunks);
        
        // Obtenir le email en ordre inverse
        $emailChunks = array_reverse($emailChunks);
        
        if (!isset($emailChunks[$id])) {
            abort(404, 'Email non trouvé.');
        }
        
        $emailHtml = '<html' . $emailChunks[$id];
        
        if (preg_match('/<html.*?<\/html>/is', $emailHtml, $matches)) {
            return view('emails.show', ['html' => $matches[0]]);
        }
        
        abort(404, 'Email non valide.');
    }
}
