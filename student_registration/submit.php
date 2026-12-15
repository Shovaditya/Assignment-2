
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $dob = $_POST["dob"] ?? "";
    $course = $_POST["course"] ?? "";
    $address = trim($_POST["address"] ?? "");

    // Server-side validation
    if (
        $name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{10}$/", $phone) ||
        !in_array($gender, ["Male", "Female", "Other"]) ||
        !in_array($course, ["BCA", "B.Tech", "B.Sc", "B.Com"]) ||
        $dob === "" ||
        $address === ""
    ) {
        die("Invalid registration details. Please go back and try again.");
    }

    function safe($data) {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }

} else {
    die("Please submit the registration form.");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .result {
            width: 400px;
            margin: 50px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }

        .result h2 {
            color: green;
        }

        .result p {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>

<body>

<div class="result">

    <h2>Registration Successful!</h2>

    <h3>Student Details</h3>

    <p><b>Name:</b> <?php echo safe($name); ?></p>

    <p><b>Email:</b> <?php echo safe($email); ?></p>

    <p><b>Phone:</b> <?php echo safe($phone); ?></p>

    <p><b>Gender:</b> <?php echo safe($gender); ?></p>

    <p><b>Date of Birth:</b> <?php echo safe($dob); ?></p>

    <p><b>Course:</b> <?php echo safe($course); ?></p>

    <p><b>Address:</b> <?php echo safe($address); ?></p>

    <button onclick="window.print()">Print</button>

</div>

</body>
</html>
