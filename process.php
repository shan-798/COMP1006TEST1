<?php
require "includes/connect.php";

//sanitize each variable
$firstName = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_SPECIAL_CHARS);
$lastName = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, var_name: 'email', filter: FILTER_SANITIZE_EMAIL  );
$phone     = filter_input( INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);


$errors = [];

//validate user input on the server

if ($firstName === null || $firstName === '') {
    $errors[] = "First Name is Required.";
}
if ($lastName === null || $lastName === '') {
    $errors[] = "Last Name is Required.";
}
if ($email === null || $email === '') {
    $errors[] = "Email is Required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email must be valid.";
}
if ($phone === null || $phone === '') {
    $errors[] = "Phone number is required.";
} elseif (!filter_var($phone, FILTER_VALIDATE_REGEXP, [
    'options' => ['regexp' => '/^[0-9\-\+\(\)\s]{7,25}$/']
])) {
    $errors[] = "Phone number is invalid.";
}

// now, insert the info into the database
$sql = "INSERT INTO registrations(first_name, last_name, email, phone) VALUES (:first_name, :last_name, :email, :phone)";

//error message if input is invalid, do not store the record
if (!empty($errors)) {
    foreach ($errors as $error) : ?>
        <li><?php echo $error; ?> </li>
<?php endforeach;
    exit;
}

?>