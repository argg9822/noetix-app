<?php

class CategoryController
{
    public function index(array $errors = [])
    {
        $db = new Database();
        $title = 'Categorías';
        $categories = $db->query('SELECT * FROM categories')->get();
        require __DIR__ . '/../../resources/categories/index.template.php';
    }

    public function edit ()
    {
        $title = 'Editar categoría';
        $db = new Database();

        $category = $db->query('SELECT * FROM categories WHERE id = :id', [
            'id' => $_GET['id']
        ])->firstOrFail();

        require __DIR__ . '/../../resources/categories/edit.template.php';
    }

    public function store ()
    {
        $validator = new Validator($_POST, [
            'name'        => 'required|min:3|max:45',
            'description' => 'nullable|max:255'
        ]);

        if($validator->passed()){
            $db = new Database();
            $db->query('INSERT INTO categories (name, description, slug, user_id, created_at) VALUES (:name, :description, :slug, :user_id, :created_at)', [
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description']),
                'slug' => str_replace(' ', '-', strtolower(trim($_POST['name']))),
                'user_id' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            header('Location: /categories');
            exit;
        }

        $errors = $validator->errors();
        $this->index($errors);
    }

    public function destroy ()
    {
        $db = new Database();
        $db->query('DELETE FROM categories WHERE id = :id', [
            'id' => $_POST['id']
        ]);

        header('Location: /categories');
        exit;
    }
}