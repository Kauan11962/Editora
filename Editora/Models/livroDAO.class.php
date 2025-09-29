<?php
class livroDAO extends Conexao
{
    public function __construct()
    {
        parent::__construct();
    }

    public function buscar_todos()
    {
        $sql = "SELECT l.titulo, l.sinopse, l.ano, g.descritivo AS genero
                FROM livro l
                INNER JOIN genero g ON l.id_genero = g.id_genero";

        try {
            $stm = $this->db->prepare($sql);
            $stm->execute();
            $this->db = null;
            return $stm->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            $this->db = null;
            return "Problema ao buscar o catálogo";
        }
    }

    public function buscar_por_ano($ano)
    {
        $sql = "SELECT l.titulo, l.sinopse, l.ano, g.descritivo AS genero
                FROM livro l
                INNER JOIN genero g ON l.id_genero = g.id_genero
                WHERE l.ano = :ano";

        try {
            $stm = $this->db->prepare($sql);
            $stm->bindParam(':ano', $ano, PDO::PARAM_INT);
            $stm->execute();
            $this->db = null;
            return $stm->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            $this->db = null;
            return "Problema ao buscar livros por ano";
        }
    }

    public function buscar_por_genero($descritivo)
    {
        $sql = "SELECT l.titulo, l.sinopse, l.ano, g.descritivo AS genero
                FROM livro l
                INNER JOIN genero g ON l.id_genero = g.id_genero
                WHERE g.descritivo LIKE :genero";

        try {
            $genero = "%" . $descritivo . "%";
            $stm = $this->db->prepare($sql);
            $stm->bindParam(':genero', $genero, PDO::PARAM_STR);
            $stm->execute();
            $this->db = null;
            return $stm->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            $this->db = null;
            return "Problema ao buscar livros por gênero";
        }
    }
}
?>
