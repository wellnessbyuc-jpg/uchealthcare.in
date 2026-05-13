<?php

header('Content-Type: application/json');

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit;
}

// Get form data
$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validation
$errors = [];

if (empty($name)) {
    $errors['name'][] = "Name is required.";
}

if (empty($phone)) {
    $errors['phone'][] = "Phone number is required.";
}

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'][] = "Invalid email address.";
}

// Return validation errors
if (!empty($errors)) {
    echo json_encode([
        "success" => false,
        "errors" => $errors
    ]);
    exit;
}

// Email settings
$to = "yourmail@example.com"; // Change this to your email
$subject = "New Form Submission";

// Email body
$emailBody = "
New Form Submission Details:

Name: $name
Phone: $phone
Email: $email
Message: $message
";

// Email headers
$headers = "From: noreply@nirmalayurvediclife.in\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send mail
if (mail($to, $subject, $emailBody, $headers)) {

    echo json_encode([
        "success" => true,
        "message" => "Form submitted successfully."
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Failed to send email."
    ]);

}
?>