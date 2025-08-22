<?php

class Validator
{
    public static function validate($input, $requiredFields): bool
    {
        if (!self::validatePresence($input, $requiredFields)) {
            return false;
        }

        if (is_array($input)) {
            $input = array_map('trim', $input);
            return !empty(array_filter($input));
        }
        
        return !empty(trim($input));
    }

    // validate presence of required fields
    public static function validatePresence(array $data, array $requiredFields): bool
    {
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                return false;
            }
        }
        return true;
    }
}
