<?php

class HomeController 
{

    public function index()
    {
        $title = 'Mis cursos'; 
        require __DIR__ . '/../../resources/home.template.php';
    }
}
