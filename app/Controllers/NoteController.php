<?php

class NoteController
{
    public function create ()
    {
        $title = 'Notas';
        require __DIR__ . '/../../resources/notes/create.template.php';
    }
}
    
