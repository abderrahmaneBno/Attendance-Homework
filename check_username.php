
<?php
// Developed by: YOUR FULL NAME

require_once "db.php";

if (isset($_POST['username'])) {

    $username = trim($_POST['username']);

    if ($username === '') {
        echo "Please enter a username.";
        exit();
    }

    $sql = "SELECT user_id FROM user_account
            WHERE username = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $username);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        echo "Username already taken!";

    } else {

        echo "Username available!";

    }

    $stmt->close();
}

$conn->close();
?>
