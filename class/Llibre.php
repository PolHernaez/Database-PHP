<?php

class Llibre
{
    public $isbn;
    public $title;
    public $author;
    public $price;
    private $pdo;

    public function __construct()
    {
        require_once './config/pdo_connect.php';
        $this->pdo = $pdo;
    }

    /**
     * Obtenir el llistat de tots els llibres
     */
    public function index()
    {
        // TODO: Implementar consulta SELECT per obtenir tots els llibres
        $sql = "Select * from llibres";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    /**
     * Obtenir un llibre per ISBN
     */
    public function show($isbn)
    {
        // TODO: Implementar consulta SELECT WHERE per obtenir un llibre per ISBN
        $sql = "Select * from llibres WHERE isbn = :isbn";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':isbn', $isbn);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result;
    }

    /**
     * Inserir un llibre a la taula
     */
    public function store()
    {
        $sql = "INSERT INTO llibres (isbn, title, author, price) 
            VALUES (:isbn, :title, :author, :price)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':isbn', $this->isbn);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':author', $this->author);
        $stmt->bindParam(':price', $this->price);
        return $stmt->execute();
    }

    /**
     * Actualitzar un llibre existentç
     */
    public function update()
    {
        // TODO: Implementar UPDATE per actualitzar title, author, price on isbn = $this->isbn
        $sql = "UPDATE llibres SET title = :title, author = :author, price = :price WHERE isbn = :isbn";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':isbn', $this->isbn);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':author', $this->author);
        $stmt->bindParam(':price', $this->price);
        return $stmt->execute();
    }

    /**
     * Eliminar un llibre per ISBN
     */
    public function destroy($isbn)
    {
        $sql = "DELETE FROM llibres WHERE isbn = :isbn";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':isbn', $isbn);
        return $stmt ->execute();
    }
}
?>