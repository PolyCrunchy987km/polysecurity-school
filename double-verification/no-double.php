<?php
/**
 * Returns true if the given list has no duplicates.
 *
 * @param array $items  The data you want to validate.
 * @return bool         True = no duplicates, False = at least one duplicate.
 */
function isUnique(array $items): bool
{
    // array_unique removes duplicate values; compare counts
    return count($items) === count(array_unique($items, SORT_REGULAR));
}

/* Example usage */
$infos = [
    ['email' => 'alice@example.com'],
    ['email' => 'bob@example.com'],
    ['email' => 'alice@example.com'], // duplicate
];

// Extract the field you care about (e.g., email)
$emails = array_column($infos, 'email');

if (isUnique($emails)) {
    echo "All emails are unique – safe to insert.";
} else {
    echo "Duplicate information found!";
}
?>