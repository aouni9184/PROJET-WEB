
<?php
const APP_NAME   = 'DIGIUP';
const AI_API_URL = '';
const AI_API_KEY = '';
const AI_MODEL   = '';
 
class config
{
    private static ?PDO $pdo = null;
 
    public static function getConnexion(): PDO
    {
        return self::$pdo ??= new PDO(
            'mysql:host=localhost;dbname=digiup;charset=utf8mb4',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
}
 