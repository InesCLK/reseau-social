<?php

class Post extends PostRepository
{

    private int $iduser;
    private string $auteur;
    private string $titre;

    public function __construct(int $id_user, string $_auteur, string $_titre)
    {
        $this->iduser = $id_user;
        $this->auteur = $_auteur;
        $this->titre = $_titre;
    }

    public function getIdUser()
    {
        return $this->iduser;
    }

    public function setIdUser($_iduser)
    {
        $this->iduser = $_iduser;
    }


    public function getAuteur()
    {
        return $this->auteur;
    }

    public function setAuteur($_auteur)
    {
        $this->auteur = $_auteur;
    }

    public function getTitre()
    {
        return $this->titre;
    }
    public function setTitre($_titre)
    {
        $this->titre = $_titre;
    }
}
