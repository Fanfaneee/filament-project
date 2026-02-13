<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ShowEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'emails:show {--last=1 : Numéro de l\'email à afficher (1 = le plus récent)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Afficher les emails capturés localement';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $logFile = storage_path('logs/laravel.log');
        
        if (!file_exists($logFile)) {
            $this->error('Aucun fichier de log trouvé.');
            return 1;
        }

        $content = file_get_contents($logFile);
        
        // Diviser en emails par la balise <html>
        $emails = preg_split('/<html/', $content);
        
        if (count($emails) < 2) {
            $this->warn('Aucun email trouvé dans les logs.');
            return 0;
        }

        // Enlever le premier élément (avant le premier email)
        array_shift($emails);
        
        // Obtenir le dernier email
        $lastIndex = (int)$this->option('last');
        
        if ($lastIndex > count($emails) || $lastIndex < 1) {
            $this->error("Email #{$lastIndex} non trouvé. Il y a " . count($emails) . " email(s) disponible(s).");
            return 1;
        }

        $emailContent = '<html' . $emails[count($emails) - $lastIndex];
        
        // Extraire juste le HTML de l'email (entre <html> et </html>)
        if (preg_match('/<html.*?<\/html>/is', $emailContent, $matches)) {
            $emailContent = $matches[0];
        }

        $this->info("\n📧 EMAIL #" . (count($emails) - $lastIndex + 1) . "\n");
        $this->line(str_repeat("=", 80));
        
        // Afficher le HTML brut
        $this->line($emailContent);
        
        $this->line(str_repeat("=", 80));
        $this->info("\n💾 Sauvegardé dans: " . $logFile);
        $this->info("📊 Total: " . count($emails) . " email(s) disponible(s)");
        $this->info("💡 Utilise: php artisan emails:show --last=2 (pour l'avant-dernier), etc.\n");
        
        return 0;
    }
}
