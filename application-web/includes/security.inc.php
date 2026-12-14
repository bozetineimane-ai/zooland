<?php
function clean_string($value)
{
    return trim($value ?? "");
}

function validate_required($fields)
{
    foreach ($fields as $field) {
        if (!isset($field) || trim($field) === "") {
            return false;
        }
    }
    return true;
}

function validate_min_length($value, $min)
{
    return mb_strlen(trim($value ?? "")) >= $min;
}

function validate_positive_number($value)
{
    return is_numeric($value) && $value >= 0;
}

function validate_date_string($value)
{
    if (empty($value)) {
        return false;
    }

    $d = DateTime::createFromFormat('Y-m-d', $value);
    return $d && $d->format('Y-m-d') === $value;
}
?>
