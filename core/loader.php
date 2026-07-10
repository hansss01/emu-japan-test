<?php

class loader
{

    public static function component($name)
    {

        include component($name);

    }

    public static function template($name)
    {

        include template($name);

    }

    public static function home($name)
    {

        include home($name);

    }

}