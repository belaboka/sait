<?php

require "post.php";
require "posts.php";

$post1 = new Post('Title 1', '1Lorem ipsum dolor, sit amet consectetur adipisicing elit. Error officiis obcaecati veniam. Expedita cum nihil officia, obcaecati qui quas et delectus voluptates facere nesciunt animi rerum, aspernatur quibusdam tempora dolorum!');

$post2 = new Post('Title 2', '2Lorem ipsum dolor, sit amet consectetur adipisicing elit. Error officiis obcaecati veniam. Expedita cum nihil officia, obcaecati qui quas et delectus voluptates facere nesciunt animi rerum, aspernatur quibusdam tempora dolorum!');

$post3 = new Post('Title 3', '3Lorem ipsum dolor, sit amet consectetur adipisicing elit. Error officiis obcaecati veniam. Expedita cum nihil officia, obcaecati qui quas et delectus voluptates facere nesciunt animi rerum, aspernatur quibusdam tempora dolorum!');

$post4 = new Post('Title 4', '4Lorem ipsum dolor, sit amet consectetur adipisicing elit. Error officiis obcaecati veniam. Expedita cum nihil officia, obcaecati qui quas et delectus voluptates facere nesciunt animi rerum, aspernatur quibusdam tempora dolorum!');

$post5 = new Post('Title 5', '5Lorem ipsum dolor, sit amet consectetur adipisicing elit. Error officiis obcaecati veniam. Expedita cum nihil officia, obcaecati qui quas et delectus voluptates facere nesciunt animi rerum, aspernatur quibusdam tempora dolorum!');


    $posts = new Posts();
    $posts->add($post1)->add($post2)->add($post3)->add($post4)->add($post5);



require "About.tpl.php";

?>


