<?php
declare(strict_types=1);
function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function input(array $source, string $key): string {
    return isset($source[$key]) && is_string($source[$key]) ? trim($source[$key]) : '';
}
function textLength(string $value): int {
    return preg_match_all('/./us', $value, $matches) ?: 0;
}
function grade(int $score): string {
    if ($score < 0 || $score > 100) throw new InvalidArgumentException('Балл 0–100 аралығында болсын.');
    if ($score >= 90) return 'A';
    elseif ($score >= 80) return 'B';
    elseif ($score >= 70) return 'C';
    elseif ($score >= 60) return 'D';
    return 'F';
}
function factorial(int $number): int {
    if ($number < 0 || $number > 20) throw new InvalidArgumentException('Сан 0–20 аралығында болсын.');
    $result = 1; $i = 1;
    while ($i <= $number) { $result *= $i; $i++; }
    return $result;
}
function sampleStudents(): array {
    return [
        ['full_name'=>'Айдана Әли','course'=>1,'average_score'=>88.5],
        ['full_name'=>'Нұрлан Омар','course'=>2,'average_score'=>92],
        ['full_name'=>'Дана Серік','course'=>3,'average_score'=>95.5],
        ['full_name'=>'Аружан Болат','course'=>2,'average_score'=>84],
        ['full_name'=>'Ерасыл Қанат','course'=>4,'average_score'=>79],
    ];
}
function averageScore(array $students): float {
    if (!$students) return 0.0;
    return array_sum(array_column($students, 'average_score')) / count($students);
}
function sortStudents(array $students): array {
    usort($students, fn(array $a, array $b): int => $b['average_score'] <=> $a['average_score']);
    return $students;
}
function bestStudent(array $students): ?array { return sortStudents($students)[0] ?? null; }
function registrationErrors(array $data): array {
    $errors = [];
    foreach (['full_name','email','password','birth_year'] as $key) {
        if (input($data, $key) === '') $errors[$key] = 'Бұл өрісті толтырыңыз.';
    }
    $name = input($data, 'full_name'); $email = input($data, 'email');
    $password = isset($data['password']) && is_string($data['password']) ? $data['password'] : '';
    if ($name !== '' && textLength($name) > 120) $errors['full_name'] = 'Аты-жөні 120 таңбадан аспасын.';
    if ($email !== '' && (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL))) $errors['email'] = 'Email форматы дұрыс емес.';
    if ($password !== '' && (textLength($password) < 8 || strlen($password) > 72)) $errors['password'] = 'Құпиясөз кемінде 8 таңба, ең көбі 72 байт болсын.';
    $year = filter_var(input($data, 'birth_year'), FILTER_VALIDATE_INT);
    if (input($data, 'birth_year') !== '' && ($year === false || $year < 1900 || $year > (int)date('Y'))) $errors['birth_year'] = 'Туған жылын дұрыс енгізіңіз.';
    return $errors;
}
function studentErrors(array $data): array {
    $errors = [];
    $name = input($data, 'full_name');
    if ($name === '' || textLength($name) > 120) $errors[] = 'Аты-жөні 1–120 таңба болсын.';
    $course = filter_var(input($data, 'course'), FILTER_VALIDATE_INT);
    if ($course === false || $course < 1 || $course > 6) $errors[] = 'Курс 1–6 аралығында болсын.';
    $score = input($data, 'average_score');
    if (!preg_match('/^\d{1,3}(?:\.\d{1,2})?$/D', $score) || (float)$score > 100) $errors[] = 'Балл 0–100 аралығында, үтірден кейін ең көбі 2 сан (мысалы, 88.50) болсын.';
    return $errors;
}
