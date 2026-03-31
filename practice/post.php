<?php

class post
{

public string $title;

public string $content;

public string $slug;


public function __construct($title, $content)
{
    $this->title = $title;
    $this->content = $content;
    $this->slug = str_replace(' ', '-', strtolower($title));
}






}