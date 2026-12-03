<?php

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function fieldError(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '';
    }
    return '<span class="text-danger small ms-1">' . e($errors[$field]) . '</span>';
}

function isValidDateString(string $date): bool
{
    $dt = DateTime::createFromFormat('!Y-m-d', $date);
    return $dt && $dt->format('Y-m-d') === $date;
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf'] ?? '') . '">';
}
