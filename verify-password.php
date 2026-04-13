<?php
/**
 * Password Verification Test
 */

$passwordHash = '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36DRZlG2';
$testPassword = 'password';

echo "Password Verification Test\n";
echo "==========================\n\n";

echo "Hash: " . substr($passwordHash, 0, 20) . "...\n";
echo "Test Password: " . $testPassword . "\n";
echo "Result: ";

if (password_verify($testPassword, $passwordHash)) {
    echo "✅ VERIFIED - Password matches hash\n";
} else {
    echo "❌ FAILED - Password does not match hash\n";
}

// Also test creating a new hash for password
echo "\nTesting new hash generation:\n";
$newHash = password_hash('password', PASSWORD_BCRYPT);
echo "New Hash: " . $newHash . "\n";
echo "Verify new hash: ";
echo password_verify('password', $newHash) ? "✅ OK\n" : "❌ FAILED\n";
?>
