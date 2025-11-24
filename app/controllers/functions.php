<?php
function formatDateTime($dateString) {
    if (!$dateString) {
        return 'N/A';
    }
    $date = new DateTime($dateString);
    return $date->format('H:i - d/m/Y');
}

?>