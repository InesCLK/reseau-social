<?php

class User extends UserRepository
{
    private int $id;
    private string $email;
    private string $password;

    public function __construct(string $_email, string $_password, int $_id)
    {
        $this->email = $_email;
        $this->password = $_password;
        $this->id = $_id;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($_email)
    {
        $this->email = $_email;
    }


    public function getPassword()
    {
        return $this->password;
    }

    public function setPassword($_password)
    {
        $this->password = $_password;
    }

    public function getId()
    {
        return $this->id;
    }
    public function setId($_id)
    {
        $this->id = $_id;
    }
}
