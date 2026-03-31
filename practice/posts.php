<?php


class Posts
{

public $posts = [];

public function add(Post $post): static
{
    $this->posts[] = $post;
    return $this;
}






}