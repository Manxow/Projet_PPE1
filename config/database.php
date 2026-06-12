<?php

class database
{
    // La variable secrète qui va garder la connexion en mémoire
    private static $instance = null;
    private static $dbInfos = [ // config selon le $_SERVER['HTTP_HOST'] reçu par le navigateur
        'localhost' => [
            'dbname' => 'tournoi_five',
            'dbuser' => 'root',
            'dbpass' => '',
            'dbhost' => 'localhost',
            'dbport' => '3306',
        ],
        'tournoifive.m2l.local' => [
            'dbname' => 'ppe1_matthieu',
            'dbuser' => 'matthieu',
            'dbpass' => 'Bonjour123!',
            'dbhost' => 'localhost',
            'dbport' => '3306',
        ],
    ];

    private static function ObtenirInfosDB()
    {
        if (isset($_SERVER) && isset(self::$dbInfos[strtolower($_SERVER['HTTP_HOST'])])) {
            return self::$dbInfos[strtolower($_SERVER['HTTP_HOST'])];
        }
        return null;
    }

    public static function Connexion()
    {
        // Si la connexion n'existe pas encore, on la crée
        if (self::$instance === null) {
            $db = self::ObtenirInfosDB();
            if ($db === null) {
                $db = self::$dbInfos['localhost'];
            }

            try {
                $dsn = "mysql:host=" . $db['dbhost'] . ";dbname=" . $db['dbname'] . ";charset=utf8";
                // On active les erreurs PDO pour faciliter le débogage
                self::$instance = new PDO($dsn, $db['dbuser'], $db['dbpass']);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // récupérer les résultats sous forme de tableau assoc
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die('Erreur de connexion à la base de données : ' . $e->getMessage());
            }
        }
        // On retourne la connexion (nouvelle ou existante)
        return self::$instance;
    }
}
