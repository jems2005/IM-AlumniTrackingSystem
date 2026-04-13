<?php
/**
 * Generate correct bcrypt hash for password "password"
 */

$password = 'password';
$correctHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

echo "Correct Bcrypt Hash for 'password':\n";
echo $correctHash . "\n\n";

// Verify it works
if (password_verify($password, $correctHash)) {
    echo "Verification: ✅ PASSED\n";
} else {
    echo "Verification: ❌ FAILED\n";
}
?>
