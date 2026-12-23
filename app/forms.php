<?php
function field(string $name, int $limit = 10000, bool $required = false): string {
    $value = $_POST[$name] ?? '';
    if (!is_string($value) || strlen($value) > $limit || ($required && trim($value) === '')) {
        throw new InvalidArgumentException('Please check the ' . str_replace('_', ' ', $name) . ' field.');
    }
    return trim($value);
}

function phoneField(string $name): string {
    $phone = field($name, 20, true);
    if (!preg_match('/^[0-9 +().-]+$/D', $phone) || strlen(preg_replace('/\D/', '', $phone)) < 7) {
        throw new InvalidArgumentException('Please enter a valid phone number.');
    }
    return $phone;
}

function emailField(string $name): string {
    $email = field($name, 100);
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Please enter a valid email address.');
    }
    return $email;
}

function saveApplication(mysqli $conn): void {
    $limits = [
        'email'=>100, 'candidate_name'=>150, 'mobile'=>20, 'whatsapp'=>20, 'email_id'=>100,
        'gender'=>10, 'dob'=>10, 'current_age'=>3, 'aadhar_number'=>20, 'pan_number'=>20,
        'marital_status'=>20, 'permanent_address'=>10000, 'current_address'=>10000, 'qualification'=>10000,
        'institute_name'=>150, 'institute_rep_number'=>50, 'year_higher_education'=>10, 'computer_courses'=>255,
        'other_achievements'=>10000, 'total_experience'=>20, 'notice_period'=>20, 'department_looking'=>100,
        'field_looking'=>100, 'current_job_profile'=>100, 'current_company'=>100, 'key_responsibilities'=>10000,
        'current_job_location'=>100, 'preferred_location'=>100, 'current_ctc'=>50, 'expected_salary'=>50,
        'reference_by'=>100, 'reference_contact'=>20, 'father_husband_name'=>100, 'father_occupation'=>100,
        'father_mobile'=>20, 'mother_wife_name'=>100, 'mother_occupation'=>100, 'mother_mobile'=>20,
        'siblings_name'=>255, 'sibling_number'=>9, 'sibling_education'=>10000, 'feedback'=>10000,
        'suggestion'=>10000, 'confirm_info'=>10
    ];
    $values = [];
    foreach ($limits as $name => $limit) {
        $value = field($name, $limit, $name === 'candidate_name');
        $values[$name] = $value === '' ? null : $value;
    }
    $values['mobile'] = phoneField('mobile');
    emailField('email');
    emailField('email_id');
    foreach (['current_age','sibling_number'] as $name) {
        if (isset($values[$name]) && !ctype_digit($values[$name])) {
            throw new InvalidArgumentException('Please enter a whole number for ' . str_replace('_', ' ', $name) . '.');
        }
    }
    if ($values['dob'] !== null) {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $values['dob']);
        if (!$date || $date->format('Y-m-d') !== $values['dob']) throw new InvalidArgumentException('Please check the date of birth.');
    }
    $conn->begin_transaction();
    try {
        $values['resume'] = storeUpload($conn, $_FILES['resume'] ?? [], 'resume');
        $columns = implode(', ', array_keys($values));
        $placeholders = implode(', ', array_fill(0, count($values), '?'));
        $conn->execute_query("INSERT INTO job_applications ($columns) VALUES ($placeholders)", array_values($values));
        $conn->commit();
    } catch (Throwable $error) {
        $conn->rollback();
        throw $error;
    }
}
