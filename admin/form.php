<?php
ob_start();
include 'common/db_connection.php';
include 'comman/header.php';
?>

<style>
    .mt-5 {
        margin-top: 5rem !important;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

    .resume-link {
        display: flex;
        gap: 0.5rem;
    }

    .container {
        max-width: 95%;
    }
</style>

<div class="container mt-5">

    <h2>Job Applications</h2>
    <hr>

    <div class="card mb-4">
        <div class="card-body">
            <p>This panel displays all the job applications submitted by candidates.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Timestamp</th>
                    <th>Candidate Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>WhatsApp</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>Current Age</th>
                    <th>Aadhar</th>
                    <th>Pan</th>
                    <th>Marital Status</th>
                    <th>Permanent Address</th>
                    <th>Current Address</th>
                    <th>Qualification</th>
                    <th>Institute Name</th>
                    <th>Institute Rep No.</th>
                    <th>Year of Higher Education</th>
                    <th>Computer Courses</th>
                    <th>Other Achievements</th>
                    <th>Total Experience</th>
                    <th>Notice Period</th>
                    <th>Department Looking</th>
                    <th>Field Looking</th>
                    <th>Current Job Profile</th>
                    <th>Current Company</th>
                    <th>Key Responsibilities</th>
                    <th>Current Job Location</th>
                    <th>Preferred Location</th>
                    <th>Current CTC</th>
                    <th>Expected Salary</th>
                    <th>Resume</th>
                    <th>Reference By</th>
                    <th>Reference Contact</th>
                    <th>Father/Husband Name</th>
                    <th>Father Occupation</th>
                    <th>Father Mobile</th>
                    <th>Mother/Wife Name</th>
                    <th>Mother Occupation</th>
                    <th>Mother Mobile</th>
                    <th>Siblings Name</th>
                    <th>Sibling Number</th>
                    <th>Sibling Education</th>
                    <th>Feedback</th>
                    <th>Suggestion</th>
                    <th>Confirm Info</th>
                </tr>
            </thead>
            <tbody>
                <?php
        $res = $conn->query("SELECT * FROM job_applications ORDER BY id DESC");
        if ($row = $res->fetch()) {
            do {
                echo "<tr>";
                echo "<td>".htmlspecialchars((string)($row['id'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['timestamp'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['candidate_name'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['email'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['mobile'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['whatsapp'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['gender'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['dob'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['current_age'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['aadhar_number'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['pan_number'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['marital_status'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['permanent_address'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['current_address'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['qualification'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['institute_name'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['institute_rep_number'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['year_higher_education'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['computer_courses'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['other_achievements'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['total_experience'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['notice_period'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['department_looking'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['field_looking'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['current_job_profile'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['current_company'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['key_responsibilities'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['current_job_location'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['preferred_location'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['current_ctc'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['expected_salary'] ?? ''))."</td>";
                echo "<td>";
                if (!empty($row['resume'])) {
                    echo '<a class="btn btn-sm btn-success" href="resume.php?id=' . (int)$row['id'] . '">Download resume</a>';
                } else {
                    echo "No Resume";
                }
                echo "</td>";
                echo "<td>".htmlspecialchars((string)($row['reference_by'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['reference_contact'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['father_husband_name'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['father_occupation'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['father_mobile'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['mother_wife_name'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['mother_occupation'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['mother_mobile'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['siblings_name'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['sibling_number'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['sibling_education'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['feedback'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['suggestion'] ?? ''))."</td>";
                echo "<td>".htmlspecialchars((string)($row['confirm_info'] ?? ''))."</td>";
                echo "</tr>";
            } while ($row = $res->fetch());
        } else {
            echo "<tr><td colspan='50' class='text-center'>No applications found</td></tr>";
        }
        ?>
            </tbody>
        </table>
    </div>

</div>

<?php
include 'comman/footer.php';
ob_end_flush();
?>