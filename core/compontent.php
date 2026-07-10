<?php

class Component
{
    public static function load($component)
    {
        include component($component);
    }
}