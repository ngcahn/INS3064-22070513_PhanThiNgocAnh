
<?php

require_once __DIR__ . '/../models/ContactModel.php';

class ContactController
{
    private ContactModel $model;

    public function __construct()
    {
        $this->model = new ContactModel();
    }

    public function index(): void
    {
        $search = trim($_GET['search'] ?? '');
        $group = trim($_GET['group'] ?? '');
        $sort = $_GET['sort'] ?? 'name';
        $direction = $_GET['direction'] ?? 'ASC';

        $contacts = $this->model->findAll(
            $search,
            $group,
            $sort,
            $direction
        );

        $pageTitle = 'Contact Manager';

        ob_start();
        require __DIR__ . '/../views/contacts/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }

    public function create(): void
    {
        $pageTitle = 'Add Contact';
        $contact = [];

        ob_start();
        require __DIR__ . '/../views/contacts/create.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
        }

        $data = $_POST;

        if (empty(trim($data['name'] ?? ''))) {
            $_SESSION['message'] = 'Name is required.';
            $_SESSION['message_type'] = 'error';
            $this->redirect('/create');
        }

        $email = trim($data['email'] ?? '');

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['message'] = 'Invalid email address.';
            $_SESSION['message_type'] = 'error';
            $this->redirect('/create');
        }

        try {
            $this->model->create($data);
            $_SESSION['message'] = 'Contact added successfully.';
            $_SESSION['message_type'] = 'success';
            $this->redirect('/');
        } catch (PDOException $e) {
            $_SESSION['message'] = 'Unable to add contact.';
            $_SESSION['message_type'] = 'error';
            $this->redirect('/create');
        }
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $contact = $id ? $this->model->findById($id) : null;

        if (!$contact) {
            $this->redirect('/');
        }

        $pageTitle = 'Edit Contact';

        ob_start();
        require __DIR__ . '/../views/contacts/edit.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $data = $_POST;

        if (!$id || empty(trim($data['name'] ?? ''))) {
            $_SESSION['message'] = 'Invalid contact information.';
            $_SESSION['message_type'] = 'error';
            $this->redirect('/');
        }

        $email = trim($data['email'] ?? '');

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['message'] = 'Invalid email address.';
            $_SESSION['message_type'] = 'error';
            $this->redirect('/edit&id=' . $id);
        }

        try {
            $this->model->update($id, $data);
            $_SESSION['message'] = 'Contact updated successfully.';
            $_SESSION['message_type'] = 'success';
            $this->redirect('/');
        } catch (PDOException $e) {
            $_SESSION['message'] = 'Unable to update contact.';
            $_SESSION['message_type'] = 'error';
            $this->redirect('/edit&id=' . $id);
        }
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $this->model->delete($id);
            $_SESSION['message'] = 'Contact deleted successfully.';
            $_SESSION['message_type'] = 'success';
        }

        $this->redirect('/');
    }

    private function redirect(string $path): void
    {
        $route = trim($path, '/');
        $url = 'index.php';

        if ($route !== '') {
            $parts = explode('&', $route, 2);
            $url .= '?route=' . urlencode($parts[0]);

            if (isset($parts[1])) {
                $url .= '&' . $parts[1];
            }
        }

        header('Location: ' . $url);
        exit;
    }
}
