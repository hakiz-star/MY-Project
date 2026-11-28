<?php
declare(strict_types=1);
namespace App\Services;

final class ProjectValidator {
    public static function validate(array $in): array {
        $data = [
            'title'       => trim((string)($in['title']       ?? '')),
            'student'     => trim((string)($in['student']     ?? '')),
            'status'      => (string)($in['status']           ?? 'pending'),
            'description' => trim((string)($in['description'] ?? '')),
        ];
        $errors = [];

        if (mb_strlen($data['title']) < 3)
            $errors['title'] = 'Title must be at least 3 characters.';
        if (mb_strlen($data['student']) < 3)
            $errors['student'] = 'Student name must be at least 3 characters.';
        if (mb_strlen($data['description']) < 10)
            $errors['description'] = 'Description must be at least 10 characters.';
        if (!in_array($data['status'], ['pending','active','completed'], true))
            $errors['status'] = 'Invalid status.';

        return [$data, $errors];
    }
}