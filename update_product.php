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


// 5. Accept only PUT/POST requests
if ($_SERVER["REQUEST_METHOD"] !== "PUT" && $_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status"  => "error",
        "message" => "Only PUT or POST method is allowed"
    ]);
    mysqli_close($conn);
    exit();
}


// 6. Read and decode the incoming JSON body
$input = json_decode(file_get_contents("php://input"), true);


// 7. Validate required id field
if (!isset($input["id"]) || $input["id"] === "") {
    echo json_encode([
        "status"  => "error",
        "message" => "Missing required field: id"
    ]);
    mysqli_close($conn);
    exit();
}


// 8. Sanitize and prepare inputs
$id = (int) $input["id"];
$updates = [];


// 9. Check and add fields to update
if (isset($input["name"]) && $input["name"] !== "") {
    $name = mysqli_real_escape_string($conn, trim($input["name"]));
    $updates[] = "name = '$name'";
}

if (isset($input["category"]) && $input["category"] !== "") {
    $category = mysqli_real_escape_string($conn, trim($input["category"]));
    $updates[] = "category = '$category'";
}

if (isset($input["price"]) && $input["price"] !== "") {
    $price = (float) $input["price"];
    $updates[] = "price = $price";
}

if (isset($input["stock_quantity"]) && $input["stock_quantity"] !== "") {
    $stock_quantity = (int) $input["stock_quantity"];
    $updates[] = "stock_quantity = $stock_quantity";
}


// 10. Check if at least one field is provided for update
if (empty($updates)) {
    echo json_encode([
        "status"  => "error",
        "message" => "No fields provided to update. Provide at least one of: name, category, price, stock_quantity"
    ]);
    mysqli_close($conn);
    exit();
}


// 11. Build and execute UPDATE query
$sql = "UPDATE products SET " . implode(", ", $updates) . " WHERE id = $id";


$result = mysqli_query($conn, $sql);


// 12. Check if update was successful and respond
if ($result) {
    $affected_rows = mysqli_affected_rows($conn);
    if ($affected_rows > 0) {
        echo json_encode([
            "status"  => "success",
            "message" => "Product updated successfully",
            "rows_updated" => $affected_rows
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
        "message" => "Failed to update product: " . mysqli_error($conn)
    ]);
}


// 13. Close connection
mysqli_close($conn);
?>
