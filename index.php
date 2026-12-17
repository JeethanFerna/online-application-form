<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Online Application Form</title><link rel="stylesheet" href="css/style.css"></head><body>
<header><a class="brand" href="index.php">Application<span>.</span></a><nav><a class="active" href="index.php">Registration Form</a></nav></header><main><p class="eyebrow">ONLINE REGISTRATION</p><h1>Student Application Form</h1><p class="lead">Enter the required details and submit your application.</p>
<form class="form-card" id="applicationForm" action="process.php" method="POST"><div class="fields">
<label>Full Name *<input name="full_name" required minlength="3" maxlength="80" placeholder="Enter full name"></label>
<label>Email Address *<input type="email" name="email" required placeholder="name@example.com"></label>
<label>Mobile Number *<input type="tel" name="phone" required pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile number"></label>
<label>Date of Birth *<input type="date" name="dob" required></label>
<label>Course / Programme *<select name="course" required><option value="">Select course</option><option>B.E. Computer Science</option><option>B.E. Information Science</option><option>B.E. Electronics</option><option>BCA</option><option>BSc</option><option>Other</option></select></label>
<label>Gender *<select name="gender" required><option value="">Select</option><option>Male</option><option>Female</option><option>Prefer not to say</option></select></label>
<label class="wide">Address *<textarea name="address" rows="3" required minlength="8" placeholder="Enter complete address"></textarea></label>
<label class="wide">Reason for Applying *<textarea name="reason" rows="4" required minlength="10" placeholder="Briefly state the reason for your application"></textarea></label></div>
<label class="agree"><input type="checkbox" name="declaration" value="yes" required> I declare that the information provided is correct.</label>
<button class="btn" type="submit">Submit Application</button></form></main><footer>Online Student Application</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="js/script.js"></script></body></html>