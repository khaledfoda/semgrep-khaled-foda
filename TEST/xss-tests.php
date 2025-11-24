<?php
// ===== POSITIVE TESTS =====
echo $variable;

echo $row->username;
echo $row->firstname;
echo $row->lastname;

$lEncodeOutput = false;

echo "Password: " . $password;
echo $user_password;
echo "Your pass is: " . $row->password;

// ===== NEGATIVE TESTS =====
echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8');

echo $Encoder->encodeForHTML($user_input);

echo "Hello World";
echo 12345;

$lEncodeOutput = true;

$lPassword = '';
echo $lPassword;

echo "<div>Welcome " . htmlspecialchars($name) . "</div>";

$encoded_data = base64_encode($data);
echo $encoded_data;
?>