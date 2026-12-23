<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'admin/common/db_connection.php';
    saveApplication($conn);
    header('Location: /thankyou.php?form=application', true, 303);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Job Application Form</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5">
<h2 class="mb-4">Job Application Form</h2>
<form method="POST" enctype="multipart/form-data">
<div class="row g-3">

<!-- Candidate Info -->
<div class="col-md-6"><label>Email</label><input type="email" name="email" class="form-control"></div>
<div class="col-md-6"><label>Candidate Name</label><input type="text" name="candidate_name" required class="form-control"></div>
<div class="col-md-6"><label>Mobile Number</label><input type="text" name="mobile" required class="form-control"></div>
<div class="col-md-6"><label>WhatsApp Number</label><input type="text" name="whatsapp" class="form-control"></div>
<div class="col-md-6"><label>Email Id</label><input type="email" name="email_id" class="form-control"></div>
<div class="col-md-6"><label>Gender</label>
<select name="gender" class="form-control"><option>Male</option><option>Female</option><option>Other</option></select></div>
<div class="col-md-4"><label>Date of Birth</label><input type="date" name="dob" class="form-control"></div>
<div class="col-md-4"><label>Current Age</label><input type="number" name="current_age" class="form-control"></div>
<div class="col-md-4"><label>Aadhar Number</label><input type="text" name="aadhar_number" class="form-control"></div>
<div class="col-md-6"><label>PAN Number</label><input type="text" name="pan_number" class="form-control"></div>
<div class="col-md-6"><label>Marital Status</label><input type="text" name="marital_status" class="form-control"></div>
<div class="col-md-6"><label>Permanent Address</label><textarea name="permanent_address" class="form-control"></textarea></div>
<div class="col-md-6"><label>Current Address</label><textarea name="current_address" class="form-control"></textarea></div>

<!-- Education -->
<div class="col-md-6"><label>Qualification</label><input type="text" name="qualification" class="form-control"></div>
<div class="col-md-6"><label>Institute/College Name</label><input type="text" name="institute_name" class="form-control"></div>
<div class="col-md-6"><label>College/Institute Representative Number</label><input type="text" name="institute_rep_number" class="form-control"></div>
<div class="col-md-6"><label>Year of Higher Education</label><input type="text" name="year_higher_education" class="form-control"></div>
<div class="col-md-6"><label>Computer Courses</label><input type="text" name="computer_courses" class="form-control"></div>
<div class="col-md-6"><label>Other Achievements</label><input type="text" name="other_achievements" class="form-control"></div>

<!-- Experience -->
<div class="col-md-6"><label>Total Years of Experience</label><input type="text" name="total_experience" class="form-control"></div>
<div class="col-md-6"><label>Notice Period</label><input type="text" name="notice_period" class="form-control"></div>
<div class="col-md-6"><label>Department Looking For</label><input type="text" name="department_looking" class="form-control"></div>
<div class="col-md-6"><label>Field Looking For</label><input type="text" name="field_looking" class="form-control"></div>
<div class="col-md-6"><label>Current/Last Job Profile</label><input type="text" name="current_job_profile" class="form-control"></div>
<div class="col-md-6"><label>Current/Last Company Name</label><input type="text" name="current_company" class="form-control"></div>
<div class="col-md-12"><label>Key Responsibilities</label><textarea name="key_responsibilities" class="form-control"></textarea></div>
<div class="col-md-6"><label>Current Job Location</label><input type="text" name="current_job_location" class="form-control"></div>
<div class="col-md-6"><label>Preferred Job Location</label><input type="text" name="preferred_location" class="form-control"></div>
<div class="col-md-6"><label>Current CTC</label><input type="text" name="current_ctc" class="form-control"></div>
<div class="col-md-6"><label>Expected Salary</label><input type="text" name="expected_salary" class="form-control"></div>
<div class="col-md-6"><label>Upload Resume (PDF, up to 3 MB)</label><input type="file" name="resume" accept="application/pdf" class="form-control"></div>

<!-- References -->
<div class="col-md-6"><label>Reference By</label><input type="text" name="reference_by" class="form-control"></div>
<div class="col-md-6"><label>Reference Contact</label><input type="text" name="reference_contact" class="form-control"></div>

<!-- Family -->
<div class="col-md-6"><label>Father/Husband Name</label><input type="text" name="father_husband_name" class="form-control"></div>
<div class="col-md-6"><label>Father Occupation</label><input type="text" name="father_occupation" class="form-control"></div>
<div class="col-md-6"><label>Father Mobile</label><input type="text" name="father_mobile" class="form-control"></div>
<div class="col-md-6"><label>Mother/Wife Name</label><input type="text" name="mother_wife_name" class="form-control"></div>
<div class="col-md-6"><label>Mother Occupation</label><input type="text" name="mother_occupation" class="form-control"></div>
<div class="col-md-6"><label>Mother Mobile</label><input type="text" name="mother_mobile" class="form-control"></div>

<!-- Siblings -->
<div class="col-md-6"><label>Siblings Name</label><input type="text" name="siblings_name" class="form-control"></div>
<div class="col-md-6"><label>Sibling Number</label><input type="number" name="sibling_number" class="form-control"></div>
<div class="col-md-12"><label>Sibling Education/Occupation</label><textarea name="sibling_education" class="form-control"></textarea></div>

<!-- Feedback -->
<div class="col-md-6"><label>Feedback</label><input type="text" name="feedback" class="form-control"></div>
<div class="col-md-6"><label>Any Suggestion</label><input type="text" name="suggestion" class="form-control"></div>

<div class="col-md-6"><label>Confirm Your Information</label>
<select name="confirm_info" class="form-control">
<option value="Yes">Yes</option>
<option value="No">No</option>
</select></div>

<div class="col-12 mt-3">
<button type="submit" name="submit" class="btn btn-primary w-100">Submit Application</button>
</div>

</div>
</form>
</div>

</body>
</html>
