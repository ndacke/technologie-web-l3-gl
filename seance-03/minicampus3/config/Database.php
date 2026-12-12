<?php
class Database
{
    public static function connexion()
    {
        return new PDO("mysql:host=localhost;dbname=minicampus;charset=utf8mb4", "root", "");
    }
}
