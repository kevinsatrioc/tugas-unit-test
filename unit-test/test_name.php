
<?php
// File: test_name.php
require_once "Validator.php";

// Test Case 1: Nama valid (nama lengkap Anda)
try {
    $result = validateName("Kevin Satrio C");
    echo "PASS: Nama 'Kevin Satrio C' diterima<br>";
} catch (Exception $e) {
    echo "FAIL: Nama 'Kevin Satrio C' tidak diterima. Error: " . $e->getMessage() . "<br>";
}

// Test Case 2: Nama tidak valid (mengandung angka)
try {
    $result = validateName("Kevin456");
    echo "PASS: Nama 'Kevin456' diterima<br>";
} catch (Exception $e) {
    echo "FAIL: Nama 'Kevin456' tidak diterima. Error: " . $e->getMessage() . "<br>";
}

// Test Case 3: Nama kosong
try {
    $result = validateName("");
    echo "PASS: Nama kosong diterima<br>";
} catch (Exception $e) {
    echo "FAIL: Nama kosong tidak diterima. Error: " . $e->getMessage() . "<br>";
}