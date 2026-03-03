<?php
class Movie
{
    public $id;
    public $title;
    public $year;
    public $category;
    public $description;
    public $user_id;
    public $image;

    private function query($where, $params)
    {
        $DB = new Database(config('database'));
        return $DB->query(
            query: "SELECT
                *
                FROM
                   movies movie
               WHERE
                    $where
            ",
            class: self::class,
            params: $params
        );
    }

    public static function all($filtro = '')
    {
        return (new self)->query('movie.title like :filtro', ['filtro' => "%$filtro%"])->fetchAll();
    }

    public static function getByUserId($user_id)
    {
        return (new self)->query('movie.user_id = :user_id', compact('user_id'))->fetchAll();
    }
   
}
