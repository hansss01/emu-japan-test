<?php

class Validator
{
    private array $errors = [];

    /**
     * Required
     */
    public function required($field, $value)
    {
        if (trim($value) === '') {

            $this->errors[$field] = "$field wajib diisi.";

        }

        return $this;
    }

    /**
     * Email
     */
    public function email($field, $value)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {

            $this->errors[$field] = "Format email tidak valid.";

        }

        return $this;
    }

    /**
     * Min Length
     */
    public function min($field, $value, $length)
    {
        if (strlen($value) < $length) {

            $this->errors[$field] = "$field minimal $length karakter.";

        }

        return $this;
    }

    /**
     * Check
     */
    public function passes()
    {
        return empty($this->errors);
    }

    /**
     * Errors
     */
    public function errors()
    {
        return $this->errors;
    }
}