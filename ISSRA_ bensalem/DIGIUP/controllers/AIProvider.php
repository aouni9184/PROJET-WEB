<?php
/**
 * Architecture d'assistant : une interface + deux implémentations.
 *  - DemoProvider : réponses prédéfinies par mots-clés (PAS une vraie IA).
 *  - HttpProvider : appelle une API "chat completions" (format OpenAI) configurée dans config/database.php.
 * AIProvider::make() choisit automatiquement : API si configurée, sinon démo.
 */
interface AIProvider
{
    /** @param array $history [['sender'=>'user|bot','content'=>'...'], ...] */
    public function reply(string $message, array $history = []): string;
    public function isDemo(): bool;
}

class DemoProvider implements AIProvider
{
    public function isDemo(): bool { return true; }

    public function reply(string $message, array $history = []): string
    {
        $m = mb_strtolower($message);
        $has = fn(array $w) => (bool)array_filter($w, fn($x) => str_contains($m, $x));

        if ($has(['métier', 'metier', 'carrière', 'carriere', 'job', 'travail'])) {
            $careers = class_exists('CareerController') ? (new CareerController())->getCareerNames() : [
                ['title' => 'Développeur Full Stack', 'demand_level' => 'very_high'],
                ['title' => 'Data Analyst', 'demand_level' => 'high'],
                ['title' => 'UX/UI Designer', 'demand_level' => 'high'],
                ['title' => 'Spécialiste Cybersécurité', 'demand_level' => 'very_high'],
                ['title' => 'Créateur de contenu / Community Manager', 'demand_level' => 'medium'],
                ['title' => 'Ingénieur Cloud & DevOps', 'demand_level' => 'very_high'],
            ];
            $lines = array_map(fn($c) => '• ' . $c['title'] . ' (demande : ' . label($c['demand_level']) . ')', $careers);
            return "Voici les métiers du numérique présents sur DIGIUP :\n" . implode("\n", $lines) . "\n\nOuvrez « Future Jobs Explorer » pour voir les descriptions et les compétences de chacun.";
        }
        if ($has(['compétence', 'competence', 'apprendre', 'skill', 'formation', 'cours'])) {
            return "Pour choisir vos compétences : 1) visez un métier précis, 2) apprenez ses bases (ex. HTML/CSS/JS puis PHP/MySQL pour le web), 3) pratiquez avec les challenges XP de « Learn & Grow », 4) montrez le résultat dans un portfolio.";
        }
        if ($has(['cv', 'curriculum', 'lettre', 'portfolio'])) {
            return "Conseils CV : tenez-le sur une page, placez en haut un titre clair (ex. « Développeur web junior »), listez 3 à 5 réalisations avec un résultat concret, ajoutez les liens GitHub/portfolio et adaptez-le à chaque offre.";
        }
        if ($has(['freelance', 'freelancing', 'client', 'tarif', 'prix', 'mission'])) {
            return "Freelancing : définissez une offre précise, publiez un service clair dans la « Freelance Zone », montrez 2 ou 3 exemples, fixez un tarif de départ réaliste puis augmentez-le avec vos avis. Répondez vite aux projets ouverts avec une proposition personnalisée.";
        }
        if ($has(['bonjour', 'salut', 'hello', 'bonsoir'])) {
            return "Bonjour ! Je peux vous parler des métiers du numérique, des compétences à développer, du freelancing et de votre CV. Que voulez-vous savoir ?";
        }
        return "Je n'ai pas de réponse précise à cette question. Essayez de me demander des informations sur les métiers, les compétences à développer, le freelancing ou votre CV.";
    }
}

class HttpProvider implements AIProvider
{
    public function isDemo(): bool { return false; }

    public function reply(string $message, array $history = []): string
    {
        $msgs = [['role' => 'system', 'content' => 'Tu es l’assistant carrière de DIGIUP. Réponds en français, de façon concise, sur les métiers du numérique, les compétences, le freelancing et les CV.']];
        foreach (array_slice($history, -10) as $h) {
            $msgs[] = ['role' => $h['sender'] === 'user' ? 'user' : 'assistant', 'content' => $h['content']];
        }
        $msgs[] = ['role' => 'user', 'content' => $message];

        $ch = curl_init(AI_API_URL);
        curl_setopt_array($ch, [
            CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . AI_API_KEY],
            CURLOPT_POSTFIELDS => json_encode(['model' => AI_MODEL, 'messages' => $msgs]),
        ]);
        $out = curl_exec($ch);
        $data = is_string($out) ? json_decode($out, true) : null;
        $text = $data['choices'][0]['message']['content'] ?? null;
        if (!$text) return (new DemoProvider())->reply($message, $history); // repli si l'API échoue
        return trim($text);
    }
}

class AIFactory
{
    public static function make(): AIProvider
    {
        return (AI_API_URL !== '' && AI_API_KEY !== '' && function_exists('curl_init')) ? new HttpProvider() : new DemoProvider();
    }
}
