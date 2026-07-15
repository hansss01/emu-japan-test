<?php

class Loader
{
    public static function component($component, $data = [])
    {
        Component::render($component, $data);
    }

    public static function template($template, $data = [])
    {
        Template::render($template, $data);
    }
}