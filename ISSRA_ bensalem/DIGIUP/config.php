<?php
// =====================================================
// DIGIUP - Configuration de l'application
// =====================================================

const APP_NAME = 'DIGIUP';

// --- Base de données (doit correspondre à database.sql) ---
const DB_HOST    = 'localhost';
const DB_NAME    = 'digiup';      // corrigé (avant : digiup2)
const DB_USER    = 'root';
const DB_PASS    = '';            // votre mot de passe MySQL si nécessaire
const DB_CHARSET = 'utf8mb4';

// --- Assistant IA (AI Career Assistant) ---
const AI_API_URL = '';   // ex : 'https://api.openai.com/v1/chat/completions'
const AI_API_KEY = '';   // votre clé API (ne jamais la publier sur GitHub)
const AI_MODEL   = '';   // ex : 'gpt-4o-mini'

class config
{
    private static ?PDO $pdo = null;

    public static function getConnexion(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                error_log('Erreur de connexion à la base de données : ' . $e->getMessage());
                die('Impossible de se connecter à la base de données. Vérifiez que MySQL est démarré et que la base "' . DB_NAME . '" a été importée (database.sql).');
            }
        }

        return self::$pdo;
    }
}