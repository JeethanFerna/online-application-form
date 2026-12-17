<?php
function safe($value) { return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8'); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$fields = ['full_name','email','phone','dob','course','gender','address','reason'];
foreach ($fields as $field) {
    if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
        http_response_code(400); exit('Please complete all required fields.');
    }
}
$email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
$phone = preg_match('/^[0-9]{10}$/', trim($_POST['phone']));
if (!$email || !$phone || !isset($_POST['declaration'])) {
    http_response_code(400); exit('Invalid submission. Please check your details and try again.');
}
$details = [
 'Full Name' => safe($_POST['full_name']),
 'Email Address' => safe($_POST['email']),
 'Mobile Number' => safe($_POST['phone']),
 'Date of Birth' => safe($_POST['dob']),
 'Course / Programme' => safe($_POST['course']),
 'Gender' => safe($_POST['gender']),
 'Address' => safe($_POST['address']),
 'Reason for Applying' => safe($_POST['reason'])
];
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Application Submitted</title><link rel="stylesheet" href="css/style.css"></head><body>
<header><a class="brand" href="index.php">Application<span>.</span></a><nav><a href="index.php">New Application</a></nav></header><main class="result"><div class="success">✓</div><p class="eyebrow" style="text-align:center">SUBMISSION SUCCESSFUL</p><h1 style="text-align:center">Application Submitted</h1><p class="lead" style="text-align:center;margin:auto">Your submitted information is shown below.</p><section class="form-card"><h2>Application Details</h2><table><?php foreach ($details as $label => $value): ?><tr><th><?= $label ?></th><td><?= nl2br($value) ?></td></tr><?php endforeach; ?></table></section><div class="actions" style="justify-content:center"><button class="btn" onclick="window.print()">Print Application</button><a class="btn secondary" href="index.php">Submit Another</a></div></main><footer>Online Student Application</footer></body></html>