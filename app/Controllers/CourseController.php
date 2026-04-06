<?php 

class CourseController {

    public function index() 
    {
        $db = new Database();
        $courses = $db->query("SELECT courses.*, categories.name AS category_name 
                                FROM courses JOIN categories 
                                ON courses.category_id = categories.id"
                            )->get();
        // echo '<pre>';
        // var_dump($courses);
        // echo '</pre>';

        $title = 'Cursos';
        require __DIR__ . '/../../resources/courses/index.template.php';
    }

    public function create(array $errors = []) 
    {
        $db = new Database();
        $categories = $db->query("SELECT * FROM categories")->get();

        require __DIR__ . '/../../resources/courses/create.template.php';
    }

    public function edit() 
    {
        $db = new Database();
        $categories = $db->query("SELECT * FROM categories")->get();
        $course = $db->query("SELECT * FROM courses WHERE id = :id", [
            'id' => $_GET['id']
        ])->firstOrFail();

        require __DIR__ . '/../../resources/courses/edit.template.php';
    }

    public function store () 
    {
        $validator = new Validator($_POST, [
            'title' => 'required|min:3|max:100',
            'description' => 'required|max:255',
            'category' => 'required|exists:categories,id'
        ]);

        if(!$validator->passed()){
            $errors = $validator->errors();
            $this->create($errors);
            return;
        }

        $db = new Database();
        $db->query("INSERT INTO courses (title, description, category_id, user_id, created_at) VALUES (:title, :description, :category_id, :user_id, :created_at)", [
            'title' => $_POST['title'],
            'description' => $_POST['description'],
            'category_id' => $_POST['category'],
            'user_id' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        header('Location: /courses');
        exit;
    }

    public function destroy()
    {
        $db = new Database();
        $db->query("DELETE FROM courses WHERE id = :id", [
            'id' => $_POST['id']
        ]);

        header('Location: /courses');
        exit;
    }

}