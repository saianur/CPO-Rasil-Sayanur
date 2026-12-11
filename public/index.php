<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$page = input($_GET, 'page') ?: 'home';
$allowed = ['home','task1','task2','task3','register','login','logout','students','edit','delete'];
if (!in_array($page, $allowed, true)) { http_response_code(404); exit('Бет табылмады.'); }
$errors = []; $values = []; $success = ''; $rows = []; $student = null;
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($isPost && (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf']))) {
    http_response_code(403); exit('Сұрау расталмады. Бетті жаңартыңыз.');
}
try {
    if (in_array($page, ['students','edit','delete'], true)) requireLogin();
    if ($page === 'logout') {
        if (!$isPost) { http_response_code(405); exit('POST сұрауы қажет.'); }
        $_SESSION = []; session_regenerate_id(true); redirect('login');
    }
    if ($page === 'register' && $isPost) {
        $values = $_POST; $errors = array_values(registrationErrors($_POST));
        if (!$errors) {
            try {
                query('INSERT INTO users (full_name,email,password_hash,birth_year) VALUES (?,?,?,?)',
                    [input($_POST,'full_name'), input($_POST,'email'), password_hash($_POST['password'], PASSWORD_BCRYPT), (int)input($_POST,'birth_year')]);
                $success = 'Сәтті тіркелдіңіз! Енді жүйеге кіріңіз.'; $values = [];
            } catch (PDOException $exception) {
                if (($exception->errorInfo[1] ?? null) === 1062) $errors[] = 'Бұл email бұрын тіркелген.';
                else throw $exception;
            }
        }
    }
    if ($page === 'login' && $isPost) {
        $values = $_POST;
        $user = query('SELECT id,full_name,password_hash FROM users WHERE email = ?', [input($_POST,'email')])->fetch();
        $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true); $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['full_name']; $_SESSION['csrf'] = bin2hex(random_bytes(32)); redirect('students');
        }
        $errors[] = 'Email немесе құпиясөз қате.';
    }
    if ($page === 'edit' || $page === 'delete') {
        $id = filter_var(input($_GET,'id'), FILTER_VALIDATE_INT);
        if (!$id || $id < 1) { http_response_code(404); exit('Жазба табылмады.'); }
        $student = query('SELECT * FROM students WHERE id = ?', [$id])->fetch();
        if (!$student) { http_response_code(404); exit('Жазба табылмады.'); }
        $values = $student;
    }
    if (($page === 'students' || $page === 'edit') && $isPost) {
        $values = $_POST; $errors = studentErrors($_POST);
        if (!$errors) {
            $params = [input($_POST,'full_name'), (int)input($_POST,'course'), input($_POST,'average_score')];
            if ($page === 'edit') {
                $params[] = $id; query('UPDATE students SET full_name=?,course=?,average_score=? WHERE id=?', $params);
            } else query('INSERT INTO students (full_name,course,average_score) VALUES (?,?,?)', $params);
            redirect('students');
        }
    }
    if ($page === 'delete' && $isPost) {
        query('DELETE FROM students WHERE id = ?', [$id]); redirect('students');
    }
    if ($page === 'students') {
        $search = input($_GET,'q');
        // Іздеу мәтіні SQL кодынан бөлек беріледі.
        $rows = $search === '' ? query('SELECT * FROM students ORDER BY average_score DESC,id')->fetchAll()
            : query('SELECT * FROM students WHERE LOCATE(?, full_name) > 0 ORDER BY average_score DESC,id', [$search])->fetchAll();
    }
} catch (PDOException $exception) {
    error_log($exception->getMessage()); http_response_code(503);
    $errors[] = 'Дерекқор қолжетімсіз. MySQL қызметі мен қосылым баптауын тексеріңіз.';
}
require __DIR__ . '/../views/layout.php';
