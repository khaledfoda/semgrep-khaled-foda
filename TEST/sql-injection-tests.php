<?php
// ===== POSITIVE TESTS =====
$result1 = $SQLQueryHandler->getUserAccount($username, $password);

$user2 = $_REQUEST["username"];
$pass2 = $_REQUEST["password"];

$user3 = $_POST["username"];
$pass3 = $_POST["password"];

$lUsername = $_REQUEST["user"];
$lPassword = $_REQUEST["pass"];
$result4 = $SQLQueryHandler->getUserAccount($lUsername, $lPassword);

$user5 = $_POST["username"];
$result5 = $SQLQueryHandler->getUserAccount($user5, "somepass");

// ===== NEGATIVE TESTS =====
$result6 = $SQLQueryHandler->getUserAccount("admin", "password123");

$local_user = "testuser";
$local_pass = "testpass";
$result7 = $SQLQueryHandler->getUserAccount($local_user, $local_pass);

$result8 = $SQLQueryHandler->getSafeUserAccount($username, $password);

$stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();

$filtered_user = filter_var($username, FILTER_SANITIZE_STRING);
$result10 = $SQLQueryHandler->getUserAccount($filtered_user, $password);
?>