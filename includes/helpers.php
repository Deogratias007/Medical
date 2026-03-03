<?php

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function is_valid_date(string $date, string $format = 'Y-m-d'): bool
{
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

function safe_error_message(): string
{
    return 'Une erreur technique est survenue. Veuillez reessayer.';
}

function record_exists(PDO $pdo, string $table, string $idField, int $id): bool
{
    if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $table) || !preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $idField)) {
        return false;
    }

    $sql = sprintf('SELECT COUNT(*) FROM %s WHERE %s = :id', $table, $idField);
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return (int)$stmt->fetchColumn() > 0;
}
