<?php

class Validator 
{
    private $errors;

    public function __construct(
        protected array $data,
        protected array $rules = []
    )
    {
        $this->validate();
    }

    private function validate()
    {
        foreach ($this->rules as $field => $rule) {
            $rules = explode('|', $rule);
            $value = trim($this->data[$field]);

            foreach ($rules as $rule) {
                [$ruleName, $param] = array_pad(explode(':', $rule), 2, null);

                $error = $this->hasError($ruleName, $field, $value, $param);
                if($error) {
                    $this->errors[] = $error;
                    break;
                }
            }
        }
    }

    private function hasError(string $ruleName, string $field, $value, ?string $param): ?string
    {
        return match ($ruleName) {
            'required' => $this->validateRequired($field, $value),
            'min' => strlen($value) < $param ? "El campo $field debe tener al menos $param caracteres" : null,
            'max' => strlen($value) > $param ? "El campo $field no puede tener más de $param caracteres" : null,
            'url' => !filter_var($value, FILTER_VALIDATE_URL) ? "El campo $field debe ser una URL válida" : null,
            'exists' => !$this->validateExists($param, $value) ? "El campo $field no es válido" : null,
            'nullable' => null,
            default => null
        };
    }

    private function validateRequired(string $field, mixed $value): ?string
    {
        return ($value === '' || $value === null) ? "El campo $field es requerido" : null;
    }

    private function validateExists(string $param, mixed $value): bool
    {
        [$table, $column] = explode(',', $param);
        $db = new Database();
        $result = $db->query("SELECT COUNT(*) as count FROM $table WHERE $column = :value", ['value' => $value])->get();
        return $result[0]['count'] > 0;
    }

    public function passed()
    {
        return empty($this->errors);
    }

    public function errors()
    {
        return $this->errors;
    }
}