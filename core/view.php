<?php

class View
{
    public static function page($page)
    {
        include ROOT_PATH . '/pages/' . $page;
    }
}