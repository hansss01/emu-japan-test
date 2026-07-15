<?php

class View
{
    public static function make($template, $data = [])
    {
        Template::render($template, $data);
    }
}