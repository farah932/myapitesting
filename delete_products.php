<?php
// 1. Set the Content-Type header to JSON
header("Content-Type: application/json");


// 2. Database credentials
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "myapitesting";


// 3. Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);


// 4. Check connection
if (!$conn) {
    echo json_encode(["error" => "Connection failed: " . mysqli_connect_error()]);
    exit();
}


// 5. Accept only DELETE/POST requests
if ($_SERVER["REQUEST_METHOD"] !== "DELETE" && $_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status"  => "error",
        "message" => "Only DELETE or POST method is allowed"
    ]);
    mysqli_close($conn);
    exit();
}


// 6. Read and decode the incoming JSON body
$input = json_decode(file_get_contents("php://input"), true);


// 7. Validate required fields
if (!isset($input["id"]) || $input["id"] === "") {
    echo json_encode([
        "status"  => "error",
        "message" => "Feild is missing: id"
    ]);
    mysqli_close($conn);
    exit();
}


// 8. Sanitize inputs
$id = (int) $input["id"];


// 9. SQL query to delete the product
$sql = "DELETE FROM products WHERE id = $id";


$result = mysqli_query($conn, $sql);


// 10. Check if delete was successful and respond
if ($result) {
    $affected_rows = mysqli_affected_rows($conn);
    if ($affected_rows > 0) {
        echo json_encode([
            "status"  => "success",
            "message" => "Product deleted successfully",
            "rows_deleted" => $affected_rows
        ], JSON_PRETTY_PRINT);
    } else {
        echo json_encode([
            "status"  => "error",
            "message" => "Product not found with id: $id"
        ]);
    }
} else {
    echo json_encode([
        "status"  => "error",
        "message" => "Failed to delete product: " . mysqli_error($conn)
    ]);
}


// 11. Close connection
mysqli_close($conn);
?>
