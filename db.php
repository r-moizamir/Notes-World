<?php
$conn = new mysqli("localhost", "root", "", "notes_world");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
?>