<?php

class Controller
{
    protected function render($template, $data = [])
    {
        extract($data);

        include template($template);
    }
}