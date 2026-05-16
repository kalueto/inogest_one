<?php

namespace App\Services\Workflow;

class RuleEvaluationService
{
    /**
     * Evaluate a set of conditions against a context/data
     */
    public function evaluate(array $conditions, array $data): bool
    {
        if (empty($conditions)) {
            return true;
        }

        $logic = $conditions['logic'] ?? 'AND';
        $rules = $conditions['rules'] ?? [];

        if (empty($rules)) {
            return true;
        }

        $results = [];
        foreach ($rules as $rule) {
            $results[] = $this->evaluateRule($rule, $data);
        }

        if ($logic === 'OR') {
            return in_array(true, $results, true);
        }

        return !in_array(false, $results, true);
    }

    /**
     * Evaluate a single rule
     */
    protected function evaluateRule(array $rule, array $data): bool
    {
        $field = $rule['field'] ?? null;
        $operator = $rule['operator'] ?? '==';
        $value = $rule['value'] ?? null;

        if (!$field) {
            return false;
        }

        // Handle nested data (dot notation)
        $currentValue = data_get($data, $field);

        return match ($operator) {
            '==' => $currentValue == $value,
            '===' => $currentValue === $value,
            '!=' => $currentValue != $value,
            '!==' => $currentValue !== $value,
            '>' => $currentValue > $value,
            '>=' => $currentValue >= $value,
            '<' => $currentValue < $value,
            '<=' => $currentValue <= $value,
            'in' => is_array($value) && in_array($currentValue, $value),
            'not_in' => is_array($value) && !in_array($currentValue, $value),
            'contains' => str_contains((string)$currentValue, (string)$value),
            'starts_with' => str_starts_with((string)$currentValue, (string)$value),
            'ends_with' => str_ends_with((string)$currentValue, (string)$value),
            default => false,
        };
    }
}
