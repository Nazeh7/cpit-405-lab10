<?php
// Student ID: YOUR_STUDENT_ID
// Student Name: Nazeh Kattan
// Lab 10 - Task 1: Power Function

function power($base, $exponent) {
    if ($exponent == 0) {
        return 1;
    }
    if ($exponent < 0) {
        return 1 / power($base, -$exponent);
    }
    return $base * power($base, $exponent - 1);
}

// Demo usage
echo "2^5 = " . power(2, 5) . "\n";
echo "3^4 = " . power(3, 4) . "\n";
echo "5^0 = " . power(5, 0) . "\n";
echo "2^-2 = " . power(2, -2) . "\n";
?>
