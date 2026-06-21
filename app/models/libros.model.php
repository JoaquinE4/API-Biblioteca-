<?php
require_once __DIR__ . '/../config/config.php';
class LibrosModel
{
    private $db;

    public function __construct($pdo)
    {

        $this->db = $pdo;
    }

    public function getAll()
    {
        $query = $this->db->prepare('SELECT * FROM libros');
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function get($id)
    {
        $query = $this->db->prepare("SELECT * FROM libros WHERE id = ?");
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    public function insert($titulo, $sinopsis, $anio, $autor, $genero, $img = null)
    {
        $query = $this->db->prepare(
            'INSERT INTO libros (titulo, sinopsis, anio, autor, genero, img) 
            VALUES (?, ?, ?, ?, ?, ?)'
        );
        $query->execute([$titulo, $sinopsis, $anio, $autor, $genero, $img]);
        return $this->db->lastInsertId();
    }

    public function update($id, $titulo, $sinopsis, $anio, $autor, $genero, $img = null)
    {
        $query = $this->db->prepare(
            'UPDATE libros 
            SET titulo = ?, sinopsis = ?, anio = ?, autor = ?, genero = ?, img = ? 
        WHERE id = ?'
        );
        return $query->execute([$titulo, $sinopsis, $anio, $autor, $genero, $img, $id]);
    }

    public function delete($id)
    {
        $query = $this->db->prepare('DELETE FROM libros WHERE id = ?');
        return $query->execute([$id]);
    }

    public function getBy($titulo)
    {
        $query = $this->db->prepare("SELECT 1 FROM libros WHERE titulo = ? LIMIT 1");
        $query->execute([$titulo]);
        return $query->fetch() !== false;
    }
}