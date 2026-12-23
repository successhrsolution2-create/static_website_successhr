CREATE TABLE contact_submissions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT DEFAULT NULL,
    phone TEXT DEFAULT NULL,
    email TEXT DEFAULT NULL,
    qualification TEXT DEFAULT NULL,
    location TEXT DEFAULT NULL,
    message TEXT DEFAULT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE feedback (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    mobile TEXT NOT NULL,
    address TEXT DEFAULT NULL,
    profile TEXT DEFAULT NULL,
    suggestion TEXT DEFAULT NULL,
    rating INTEGER DEFAULT NULL,
    created_at TEXT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE gallery (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    filename TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    category TEXT NOT NULL DEFAULT 'other',
    filetype TEXT CHECK (filetype IN ('image','video')) NOT NULL DEFAULT 'image'
);

CREATE TABLE gallery_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL COLLATE NOCASE UNIQUE
);

CREATE TABLE jobs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    job_no TEXT NOT NULL,
    role_category TEXT CHECK (role_category IN ('On Role','Off Role')) NOT NULL,
    company_industry TEXT NOT NULL,
    job_profile TEXT NOT NULL,
    education TEXT NOT NULL,
    experience TEXT NOT NULL,
    salary_range TEXT NOT NULL,
    gender TEXT NOT NULL,
    job_location TEXT NOT NULL,
    job_timing TEXT NOT NULL,
    facilities TEXT NOT NULL,
    interview_type TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE job_applications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    timestamp TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    email TEXT DEFAULT NULL,
    candidate_name TEXT DEFAULT NULL,
    mobile TEXT DEFAULT NULL,
    whatsapp TEXT DEFAULT NULL,
    email_id TEXT DEFAULT NULL,
    gender TEXT DEFAULT NULL,
    dob TEXT DEFAULT NULL,
    current_age INTEGER DEFAULT NULL,
    aadhar_number TEXT DEFAULT NULL,
    pan_number TEXT DEFAULT NULL,
    marital_status TEXT DEFAULT NULL,
    permanent_address TEXT DEFAULT NULL,
    current_address TEXT DEFAULT NULL,
    qualification TEXT DEFAULT NULL,
    institute_name TEXT DEFAULT NULL,
    institute_rep_number TEXT DEFAULT NULL,
    year_higher_education TEXT DEFAULT NULL,
    computer_courses TEXT DEFAULT NULL,
    other_achievements TEXT DEFAULT NULL,
    total_experience TEXT DEFAULT NULL,
    notice_period TEXT DEFAULT NULL,
    department_looking TEXT DEFAULT NULL,
    field_looking TEXT DEFAULT NULL,
    current_job_profile TEXT DEFAULT NULL,
    current_company TEXT DEFAULT NULL,
    key_responsibilities TEXT DEFAULT NULL,
    current_job_location TEXT DEFAULT NULL,
    preferred_location TEXT DEFAULT NULL,
    current_ctc TEXT DEFAULT NULL,
    expected_salary TEXT DEFAULT NULL,
    resume TEXT DEFAULT NULL,
    reference_by TEXT DEFAULT NULL,
    reference_contact TEXT DEFAULT NULL,
    father_husband_name TEXT DEFAULT NULL,
    father_occupation TEXT DEFAULT NULL,
    father_mobile TEXT DEFAULT NULL,
    mother_wife_name TEXT DEFAULT NULL,
    mother_occupation TEXT DEFAULT NULL,
    mother_mobile TEXT DEFAULT NULL,
    siblings_name TEXT DEFAULT NULL,
    sibling_number INTEGER DEFAULT NULL,
    sibling_education TEXT DEFAULT NULL,
    feedback TEXT DEFAULT NULL,
    suggestion TEXT DEFAULT NULL,
    confirm_info TEXT DEFAULT NULL
);

CREATE TABLE schedule (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    description TEXT DEFAULT NULL,
    date TEXT NOT NULL,
    time TEXT NOT NULL,
    type TEXT CHECK (type IN ('todo','meeting')) NOT NULL,
    status TEXT CHECK (status IN ('Pending','In Progress','Completed')) DEFAULT 'Pending'
);

CREATE TABLE team (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    designation TEXT NOT NULL,
    image TEXT NOT NULL,
    facebook TEXT DEFAULT NULL,
    instagram TEXT DEFAULT NULL,
    linkedin TEXT DEFAULT NULL
);

CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL COLLATE NOCASE UNIQUE,
    number TEXT NOT NULL,
    password TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE site_uploads (
    file_key TEXT PRIMARY KEY, purpose TEXT NOT NULL, mime TEXT NOT NULL, content BLOB NOT NULL
);

CREATE TABLE admin_sessions (
    token_hash TEXT PRIMARY KEY, user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    expires_at TEXT NOT NULL
);
CREATE INDEX admin_sessions_expiration ON admin_sessions(expires_at);
