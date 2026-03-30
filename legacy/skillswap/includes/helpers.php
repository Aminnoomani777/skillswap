<?php

// General helper functions placeholder

function redirect(string $path): void
{
    header("Location: {$path}");
    exit;
}

function sanitize(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

