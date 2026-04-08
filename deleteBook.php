<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "books_db");
if ($conn->connect_error) die(json_encode(["status" => "KO"]));

$id = $_POST["id"];

$sql = "DELETE FROM books WHERE id=$id";
if ($conn->query($sql)) {
    echo json_encode(["status" => "OK"]);
} else {
    echo json_encode(["status" => "KO"]);
}
