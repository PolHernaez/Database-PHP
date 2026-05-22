<?php

class Database
{

    private static $pdo;

    public function __construct()
    {
        require_once './config/pdo_connect.php';
        self::$pdo = isset($pdo) ? $pdo : null;
    }

    private static function getConnection()
    {
        if (!self::$pdo) {
            require_once './config/pdo_connect.php';
            self::$pdo = isset($pdo) ? $pdo : null;
        }
        return self::$pdo;
    }

    /**
     * Crear la base de dades dam_llibres
     */
    public function createDatatable()
    {
        $pdo = self::getConnection(); // agafo la connexió que ja existeix

        $sql = "CREATE TABLE IF NOT EXISTS `llibres` (
                `isbn`   char(13)    NOT NULL,
                `author` char(50)    DEFAULT NULL,
                `title`  char(100)   DEFAULT NULL,
                `price`  float(4,2)  DEFAULT NULL,
                PRIMARY KEY (`isbn`)
            )";

        $stmt = $pdo->prepare($sql); // preparo la consulta
        $stmt->execute();            // l'executo
    }
    public function createDatabase()
    {
        $pdo = new PDO('mysql:host=localhost', 'root', '');
        $sql = "CREATE DATABASE IF NOT EXISTS `dam_llibres`";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    }
    /**
     * Crear la taula llibres amb els camps: isbn, author, title, price
     */
    public function populateDatatable()
    {
        $pdo = self::getConnection();
        $sql = "INSERT INTO `llibres` (`isbn`, `title`, `author`, `price`) VALUES
        ('1112', 'XML Developer\'s Guide',                'Gambardella, Matthew', 44.95),
        ('1113', 'Midnight Rain',                         'Ralls, Kim',           5.95),
        ('1114', 'Maeve Ascendant',                       'Corets, Eva',          5.95),
        ('1115', 'Oberon\'s Legacy',                      'Corets, Eva',          5.95),
        ('1116', 'The Sundered Grail',                    'Corets, Eva',          5.95),
        ('1117', 'Lover Birds',                           'Randall, Cynthia',     4.95),
        ('1118', 'Splish Splash',                         'Thurman, Paula',       4.95),
        ('1119', 'Creepy Crawlies',                       'Knorr, Stefan',        4.95),
        ('1120', 'Paradox Lost',                          'Kress, Peter',         6.95),
        ('1121', 'Microsoft .NET: The Programming Bible', 'O\'Brien, Tim',        36.95),
        ('1122', 'MSXML3: A Comprehensive Guide',         'O\'Brien, Tim',        36.95),
        ('1123', 'Visual Studio 7: A Comprehensive Guide','Galos, Mike',          49.95)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    }


    // TODO: Implementar CREATE TABLE IF NOT EXISTS llibres amb estructura adient    /**
    // Omplir la taula amb dades inicials



    /**
     * Verificar si la base de dades existeix
     */
    public function existDatabase()
    {
        // TODO: Verificar si dam_llibres existeix
        $sql = "SELECT SCHEMA_NAME FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = 'dam_llibres'";
        $pdo = new PDO('mysql:host=localhost', 'root', '');
        if (!$pdo)
            return false;
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        if ($result == true) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Verificar si la taula llibres existeix
     */
    public function existDatatable()
    {
        // TODO: Verificar si existeix la taula llibres
        $sql = "SELECT TABLE_NAME FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = 'dam_llibres' AND TABLE_NAME = 'llibres'";
        $pdo = self::getConnection();
        if (!$pdo)
            return false;
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        if ($result == true) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Verificar si hi ha dades a la taula
     */
    public function existData()
    {
        $pdo = self::getConnection();
        if (!$pdo)
            return false;
        try {
            $sql = "SELECT COUNT(*) as total FROM llibres";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}




?>