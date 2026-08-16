<?php

declare(strict_types=1);

namespace App\Core;

final class Validator
{
    private array $errors = [];

    public function required(string $field, mixed $value, string $message): self
    {
        if (!is_string($value) || trim($value) === '') {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function email(string $field, mixed $value, string $message): self
    {
        if (!isset($this->errors[$field]) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function max(string $field, mixed $value, int $length, string $message): self
    {
        if (!isset($this->errors[$field]) && is_string($value) && mb_strlen($value) > $length) {
            $this->errors[$field] = $message;
        }
        return $this;
    }
    public function min(string $field,mixed $value,int $length,string $message): self
    {
        if(!isset($this->errors[$field])&&is_string($value)&&mb_strlen($value)<$length)$this->errors[$field]=$message;
        return $this;
    }

    public function in(string $field, mixed $value, array $allowed, string $message): self
    {
        if (!isset($this->errors[$field]) && !in_array($value, $allowed, true)) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }
}
