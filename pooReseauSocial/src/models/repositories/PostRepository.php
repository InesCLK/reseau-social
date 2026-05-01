<?php

class PostRepository extends Db
{
    public static function createPost($contenu, $titre, $iduser)
    {

        $sql = self::getInstance()->prepare(
            "INSERT INTO post (contenu,titre, iduser) VALUES (:contenu, :titre, :iduser)"
        );

        $sql->execute([
            "contenu" => $contenu,
            "iduser" => $iduser,
            "titre" => $titre

        ]);
    }

    public static function getPosts()
    {
        $sql = self::getInstance()->prepare(
            "SELECT * FROM post ORDER BY id DESC"
        );

        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function deletePost($id)
    {

        $sql = self::getInstance()->prepare(
            "DELETE FROM post WHERE id = :id "
        );

        $sql->execute([
            "id" => $id
        ]);
    }

    public static function updatePost($id, $contenu, $titre)
    {
        $sql = self::getInstance()->prepare(
            "UPDATE post
            SET contenu = :contenu, titre = :titre
            WHERE id = :id 
        "
        );

        $sql->execute([

            'id' => $id,
            'contenu' => $contenu,
            'titre' => $titre,

        ]);
    }
}
