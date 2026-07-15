<?php

class LevelModel extends Model
{
    protected string $table = 'levels';

    public function all()
    {
        return $this->allQuery(

            "SELECT * FROM levels"

        );
    }
}