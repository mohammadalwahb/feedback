<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Student Feedback — User Guide</title>
    <style>
        @page { margin: 48px 42px 56px 42px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            line-height: 1.45;
            color: #1e293b;
        }
        h1 { font-size: 22px; color: #1e1b4b; margin: 0 0 8px; }
        h2 {
            font-size: 15px;
            color: #312e81;
            margin: 22px 0 8px;
            padding-bottom: 4px;
            border-bottom: 1.5px solid #c7d2fe;
            page-break-after: avoid;
        }
        h3 {
            font-size: 12px;
            color: #3730a3;
            margin: 14px 0 6px;
            page-break-after: avoid;
        }
        h4 { font-size: 11px; color: #4338ca; margin: 10px 0 4px; }
        p { margin: 0 0 8px; }
        ul, ol { margin: 0 0 10px 18px; padding: 0; }
        li { margin-bottom: 3px; }
        .cover {
            text-align: center;
            padding: 80px 20px 40px;
            page-break-after: always;
        }
        .cover .badge {
            display: inline-block;
            background: #e0e7ff;
            color: #312e81;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 24px;
        }
        .cover h1 { font-size: 28px; margin-bottom: 12px; }
        .cover .subtitle { font-size: 13px; color: #64748b; margin-bottom: 40px; }
        .cover .meta { font-size: 10px; color: #94a3b8; margin-top: 60px; }
        .toc { page-break-after: always; }
        .toc ol { margin-left: 22px; }
        .toc li { margin-bottom: 5px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 14px;
            font-size: 9.5px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 5px 7px;
            text-align: left;
            vertical-align: top;
        }
        th { background: #eef2ff; color: #312e81; font-weight: bold; }
        tr:nth-child(even) td { background: #f8fafc; }
        .note {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            padding: 8px 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .tip {
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            padding: 8px 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .warn {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            padding: 8px 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .label {
            display: inline-block;
            background: #e0e7ff;
            color: #312e81;
            padding: 1px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .muted { color: #64748b; }
        .section { page-break-before: always; }
        .footer-note {
            margin-top: 28px;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }
        .step-num {
            font-weight: bold;
            color: #4338ca;
        }
    </style>
</head>
<body>

{{-- COVER --}}
<div class="cover">
    <div class="badge">University of Zakho</div>
    <h1>Student Feedback</h1>
    <p class="subtitle">Complete User Guide<br>for Students and Administrators</p>
    <p class="muted">How to sign in, evaluate instructors, manage data,<br>build feedback forms, and use reports.</p>
    <p class="meta">
        Document version {{ $version ?? '1.0' }} · {{ $generatedAt ?? now()->format('Y-m-d') }}<br>
        Interface language described: English (EN)<br>
        The system also supports Kurdish (KU) and Arabic (AR).
    </p>
</div>

{{-- TOC --}}
<div class="toc">
    <h2>Contents</h2>
    <ol>
        <li>About this system</li>
        <li>Who can use it (user types)</li>
        <li>Signing in and signing out</li>
        <li>Language (EN / KU / AR)</li>
        <li>Student guide</li>
        <li>Administrator guide — overview</li>
        <li>Administrator — academic structure</li>
        <li>Administrator — people &amp; whitelist</li>
        <li>Administrator — Excel imports</li>
        <li>Administrator — feedback forms</li>
        <li>Administrator — reports &amp; exports</li>
        <li>Administrator — audit log</li>
        <li>Recommended setup workflow</li>
        <li>Common messages &amp; troubleshooting</li>
        <li>Privacy &amp; important rules</li>
    </ol>
</div>

{{-- 1 --}}
<h2>1. About this system</h2>
<p>
    <strong>Student Feedback</strong> is a university web application where students evaluate instructors
    and subjects anonymously (from the reporting side), and administrators prepare the academic structure,
    open evaluation periods, and review participation and results.
</p>
<ul>
    <li>Students sign in with their university Google account and complete questionnaires.</li>
    <li>Administrators manage colleges, departments, semesters, student lists, staff/subjects, forms, and reports.</li>
    <li>A student can evaluate instructors that match their <strong>college</strong>, <strong>department</strong>, and <strong>semester</strong>.</li>
    <li>Reports show aggregated answers; student identity is not shown in report screens.</li>
</ul>

{{-- 2 --}}
<h2>2. Who can use it (user types)</h2>
<p>There are exactly <strong>two</strong> login roles:</p>
<table>
    <thead>
        <tr>
            <th>Role</th>
            <th>Email domain</th>
            <th>Must be registered as</th>
            <th>After login goes to</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Student</strong></td>
            <td><span class="label">@stud.uoz.edu.krd</span></td>
            <td>Students list (whitelist)</td>
            <td>Student Dashboard</td>
        </tr>
        <tr>
            <td><strong>Admin</strong></td>
            <td><span class="label">@uoz.edu.krd</span></td>
            <td>Admin whitelist</td>
            <td>Admin Dashboard</td>
        </tr>
    </tbody>
</table>
<div class="note">
    <strong>Note:</strong> Instructors are not a separate login role. They appear as
    <strong>Staff &amp; subjects</strong> records that students evaluate. Only people on the Admin whitelist
    can open the administration portal.
</div>

{{-- 3 --}}
<h2>3. Signing in and signing out</h2>
<h3>How to sign in</h3>
<ol>
    <li>Open the application login page.</li>
    <li>Click <span class="label">Continue with Google</span>.</li>
    <li>Choose your university Google account.</li>
    <li>If your email domain is allowed <em>and</em> your email exists in the correct whitelist, you enter the system.</li>
</ol>
<p>If sign-in fails, you return to the login page with one of these messages:</p>
<table>
    <thead>
        <tr><th>Message</th><th>Meaning</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>Only university Google accounts are allowed.</td>
            <td>Wrong email domain (not @stud.uoz.edu.krd or @uoz.edu.krd).</td>
        </tr>
        <tr>
            <td>Your student email is not registered. Contact the administration.</td>
            <td>Student domain is correct, but email is missing from Students.</td>
        </tr>
        <tr>
            <td>Your admin email is not registered. Contact IT.</td>
            <td>Admin domain is correct, but email is missing from Admin whitelist.</td>
        </tr>
        <tr>
            <td>Invalid email from Google.</td>
            <td>Google did not return a usable email address.</td>
        </tr>
    </tbody>
</table>
<h3>How to sign out</h3>
<p>Use <span class="label">Sign out</span> in the top header. This ends your session securely.</p>

{{-- 4 --}}
<h2>4. Language (EN / KU / AR)</h2>
<p>
    At the top of the screen you can switch the interface language:
</p>
<ul>
    <li><strong>EN</strong> — English</li>
    <li><strong>KU</strong> — Kurdish</li>
    <li><strong>AR</strong> — Arabic</li>
</ul>
<p>
    Feedback form titles, descriptions, and questions can also be stored in all three languages so
    students see content in their chosen language when available.
</p>

{{-- 5 STUDENT --}}
<div class="section">
<h2>5. Student guide</h2>
<p>
    Students see a simple top navigation with two main areas:
    <span class="label">Dashboard</span> and
    <span class="label">Feedback forms</span>.
</p>

<h3>5.1 Dashboard</h3>
<p>Your home page after login. It typically shows:</p>
<ul>
    <li>A greeting with your display name.</li>
    <li><strong>Your progress</strong> — how many evaluations you completed out of the total for the current form.</li>
    <li><strong>Staff to evaluate</strong> and <strong>Staff evaluated</strong> counts.</li>
    <li>If feedback is running: <em>Feedback is open — you can continue or start your evaluations.</em></li>
    <li>If feedback is not running: <em>Feedback is not open at this time.</em></li>
</ul>

<h3>5.2 Feedback forms</h3>
<p>Open <span class="label">Feedback forms</span> from the top menu. On this page you can:</p>
<ul>
    <li>See the active form title and description.</li>
    <li>See your progress message.</li>
    <li>Select instructors/subjects assigned to your college, department, and semester.</li>
    <li>Items already finished show the badge <span class="label">Evaluated</span> and cannot be selected again.</li>
    <li>Click <span class="label">Start questionnaire</span> after selecting one or more remaining instructors.</li>
</ul>
<div class="tip">
    <strong>Tip:</strong> You may select several instructors at once. The same questions are asked for each selected instructor.
</div>
<p>If no staff rows exist for your college/department/semester, you will see a message asking you to contact an administrator.</p>

<h3>5.3 Questionnaire wizard</h3>
<p>After starting, you answer questions one screen at a time.</p>
<ul>
    <li>Progress is shown as <strong>Question X of Y</strong>.</li>
    <li>Click <span class="label">Next question</span> to continue. Answers are saved as drafts as you progress.</li>
</ul>
<p>Question types you may see:</p>
<table>
    <thead>
        <tr><th>Type</th><th>How you answer</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>Likert 1–5</td>
            <td>Choose a score from 1 to 5. Hint: <em>1 = lowest · 5 = highest</em>.</td>
        </tr>
        <tr>
            <td>Yes / No</td>
            <td>Choose <span class="label">Yes</span> or <span class="label">No</span>.</td>
        </tr>
        <tr>
            <td>Multiple choice</td>
            <td>Choose one of the listed options.</td>
        </tr>
        <tr>
            <td>Text</td>
            <td>Write a short free-text answer.</td>
        </tr>
        <tr>
            <td>Note</td>
            <td>Read-only informational text (not scored).</td>
        </tr>
    </tbody>
</table>
<p>Some questions may include an <span class="label">Optional comment</span> field.</p>

<h3>5.4 Review and final submit</h3>
<ol>
    <li>After the last question you reach <strong>Review your answers</strong>.</li>
    <li>Read the note: you cannot edit after final submission, and student identity is never shown in reports.</li>
    <li>Click <span class="label">Submit all evaluations</span>.</li>
    <li>You should see: <em>Thank you. Your feedback was submitted.</em></li>
</ol>

<h3>5.5 Student rules (what you need to know)</h3>
<ul>
    <li>You can only evaluate instructors linked to <em>your</em> college, department, and semester.</li>
    <li>Each instructor/subject can be submitted only once per form version.</li>
    <li>Feedback must be open: the form status must be Active, the version must be accepting submissions, and any start/end dates must allow it.</li>
    <li>If you already submitted for a selected instructor, the system blocks a duplicate submission.</li>
</ul>
</div>

{{-- 6 ADMIN OVERVIEW --}}
<div class="section">
<h2>6. Administrator guide — overview</h2>
<p>
    Administrators use a left sidebar. Below is every sidebar item and what it is for.
</p>
<table>
    <thead>
        <tr><th>Sidebar tab</th><th>Purpose</th></tr>
    </thead>
    <tbody>
        <tr><td>Dashboard</td><td>Participation summary and quick overview.</td></tr>
        <tr><td>Colleges</td><td>Create and manage colleges.</td></tr>
        <tr><td>Departments</td><td>Create and manage departments under colleges.</td></tr>
        <tr><td>Semesters</td><td>Create and manage academic terms.</td></tr>
        <tr><td>Students</td><td>Whitelist students who may log in.</td></tr>
        <tr><td>Staff &amp; subjects</td><td>Instructors and subjects students can evaluate.</td></tr>
        <tr><td>Admin whitelist</td><td>Staff emails allowed to access the admin portal.</td></tr>
        <tr><td>Import students</td><td>Bulk upload students from Excel/CSV.</td></tr>
        <tr><td>Import staff</td><td>Bulk upload staff &amp; subjects from Excel/CSV.</td></tr>
        <tr><td>Feedback forms</td><td>Build questionnaires, publish versions, open/close feedback.</td></tr>
        <tr><td>Reports</td><td>Participation by college / department / semester / form.</td></tr>
        <tr><td>Results</td><td>Average scores by staff and subject.</td></tr>
        <tr><td>Realtime statistics</td><td>Live evaluation progress vs expected students.</td></tr>
        <tr><td>Download all responses (Excel)</td><td>One-click bulk export of all responses.</td></tr>
        <tr><td>Audit log</td><td>History of important admin actions.</td></tr>
    </tbody>
</table>
<p>Common actions across many admin lists:</p>
<ul>
    <li><span class="label">Add</span> — create a new record</li>
    <li><span class="label">Edit</span> — change an existing record</li>
    <li><span class="label">Delete</span> — soft-delete (trash); confirm with <em>Move this record to trash?</em></li>
    <li><span class="label">Save</span> — store changes</li>
</ul>
</div>

{{-- 7 STRUCTURE --}}
<div class="section">
<h2>7. Administrator — academic structure</h2>

<h3>7.1 Dashboard</h3>
<ul>
    <li>Shows eligible students, students who submitted at least once, and participation ratio.</li>
    <li>Shows staff-to-evaluate vs staff-evaluated style counters.</li>
    <li>Link <span class="label">Filtered participation &amp; exports</span> opens the main Reports page for deeper filters.</li>
</ul>

<h3>7.2 Colleges</h3>
<p>Manage university colleges (names can be multilingual: English / Kurdish / Arabic).</p>
<ul>
    <li>Add, edit, or delete colleges.</li>
    <li>Use <span class="label">Download colleges (Excel)</span> to export the list.</li>
    <li>Student counts may be shown to help you verify setup completeness.</li>
</ul>

<h3>7.3 Departments</h3>
<p>Departments belong to a college.</p>
<ul>
    <li>Add, edit, or delete departments.</li>
    <li>Export with <span class="label">Download departments (Excel)</span>.</li>
    <li>Per department you may also find destructive tools:
        <ul>
            <li><span class="label">Delete responses</span> — permanently removes feedback submissions/drafts for students in that department. Confirm by typing <strong>DELETE RESPONSES</strong>.</li>
            <li><span class="label">Delete students</span> — permanently deletes every student in that department and their feedback data. Confirm by typing <strong>DELETE ALL</strong>.</li>
        </ul>
    </li>
</ul>
<div class="warn">
    <strong>Warning:</strong> Department “Delete responses” / “Delete students” actions are permanent for the related feedback data. Use only when you are certain.
</div>

<h3>7.4 Semesters</h3>
<p>Manage academic terms (multilingual names). Students and staff rows are tied to a semester so evaluations happen in the correct context.</p>
</div>

{{-- 8 PEOPLE --}}
<div class="section">
<h2>8. Administrator — people &amp; whitelist</h2>

<h3>8.1 Students</h3>
<p>This list is the <strong>allow-list</strong> for student login. A Google account with domain @stud.uoz.edu.krd still cannot enter unless the email exists here.</p>
<ul>
    <li>Each student record includes email and college / department / semester.</li>
    <li>Names can be stored in English, Kurdish, and Arabic.</li>
    <li>Use Add / Edit / Delete for individual changes.</li>
    <li><span class="label">Delete all students</span> soft-deletes every student after you type <strong>DELETE ALL</strong>.</li>
</ul>

<h3>8.2 Staff &amp; subjects</h3>
<p>Each row is one evaluatable unit: staff ID, instructor name, subject, college, department, semester.</p>
<ul>
    <li>Students in the same college + department + semester see these rows on their Feedback forms page.</li>
    <li>Use Add / Edit / Delete for individual rows.</li>
    <li><span class="label">Delete all staff</span> soft-deletes all staff rows after typing <strong>DELETE ALL</strong>.</li>
</ul>

<h3>8.3 Admin whitelist</h3>
<p>Controls who may open the admin portal.</p>
<ul>
    <li>Emails must be staff addresses: <span class="label">@uoz.edu.krd</span> (not student addresses).</li>
    <li>Add / Edit / Delete administrators as needed.</li>
    <li>Someone with a correct domain but no whitelist entry will see: <em>Your admin email is not registered. Contact IT.</em></li>
</ul>
</div>

{{-- 9 IMPORTS --}}
<div class="section">
<h2>9. Administrator — Excel imports</h2>

<h3>9.1 Import students</h3>
<ol>
    <li>Open <span class="label">Import students</span>.</li>
    <li>Click <span class="label">Download Excel template</span>.</li>
    <li>Fill the first sheet. Read the Instructions sheet in the workbook for rules.</li>
    <li>Upload the file and click <span class="label">Upload</span>.</li>
</ol>
<p><strong>Expected headers (row 1):</strong> Email, English name, Kurdish name, Arabic name, College, Department, Semester.</p>
<ul>
    <li>Student emails must end with <strong>@stud.uoz.edu.krd</strong>.</li>
    <li>College / department / semester names must match records already in the system.</li>
    <li>Existing emails are updated (for example when semester/year changes).</li>
</ul>
<p>After upload you see counts for: <em>Inserted (new)</em>, <em>Updated (existing)</em>, <em>Skipped rows</em>, and <em>Errors</em>.</p>

<h3>9.2 Import staff</h3>
<ol>
    <li>Open <span class="label">Import staff</span>.</li>
    <li>Download the Excel template, fill it, then upload.</li>
</ol>
<p>Supported layouts:</p>
<ul>
    <li><strong>4 columns:</strong> Combined (<code>StaffID | Name | Subject</code>), College, Department, Semester</li>
    <li><strong>6 columns:</strong> Staff ID, Name, Subject, College, Department, Semester</li>
</ul>
<p>Matching staff + subject + context rows are updated instead of rejected as duplicates.</p>
</div>

{{-- 10 FORMS --}}
<div class="section">
<h2>10. Administrator — feedback forms</h2>
<p>Open <span class="label">Feedback forms</span> to create and control questionnaires.</p>

<h3>10.1 Form list</h3>
<ul>
    <li>Create a form with titles/descriptions in EN / KU / AR.</li>
    <li>Each form shows a status: <strong>draft</strong>, <strong>active</strong>, or <strong>closed</strong>.</li>
    <li>Actions: Edit, Preview, Delete.</li>
</ul>

<h3>10.2 Editing a form (lifecycle &amp; versions)</h3>
<p>On the edit screen you manage:</p>
<ul>
    <li><strong>Lifecycle:</strong> Draft / Active / Closed.</li>
    <li><strong>Version window:</strong> Accepting submissions, Starts, Ends — then Update window.</li>
    <li><strong>Publish new version from current</strong> — creates a new version when you need a new question set or a new evaluation round.</li>
</ul>
<div class="note">
    Students can submit only when the form is <strong>Active</strong>, the current version is accepting submissions,
    and the current date/time falls inside any start/end window you configured.
</div>

<h3>10.3 Questions</h3>
<ul>
    <li>Section title: <strong>Questions (drag to reorder)</strong>.</li>
    <li>Change order, then <span class="label">Save order</span>.</li>
    <li><span class="label">Add question</span> and choose type:
        Likert 1–5, Yes / No, Multiple choice, Text, or Note.</li>
    <li>Mark questions as Required when needed.</li>
</ul>

<h3>10.4 Preview and clearing responses</h3>
<ul>
    <li><span class="label">Preview</span> shows approximately what students will see.</li>
    <li><span class="label">Delete all responses</span> permanently deletes all submissions for that form after typing <strong>DELETE RESPONSES</strong>.</li>
</ul>
</div>

{{-- 11 REPORTS --}}
<div class="section">
<h2>11. Administrator — reports &amp; exports</h2>

<h3>11.1 Reports (participation)</h3>
<p>Sidebar label: <span class="label">Reports</span>.</p>
<ul>
    <li>Title concept: participation by scope (college / department / semester / form version).</li>
    <li>Chart categories include <strong>Submitted</strong> and <strong>Remaining</strong>.</li>
    <li>Use Filter / Apply filter controls to narrow the view.</li>
    <li>Metrics include eligible students, students who submitted at least once, and participation ratio.</li>
</ul>

<h3>11.2 Results</h3>
<p>Sidebar label: <span class="label">Results</span> — evaluation results by staff &amp; subject.</p>
<ul>
    <li>Each numeric question has an average across submissions.</li>
    <li>Overall score is the mean of those question averages (Likert 1–5; Yes/No treated as 1/5; multiple choice spread on 1–5; text questions omitted).</li>
    <li>Filter by college/department/semester/form as available, then <span class="label">Apply filter</span>.</li>
    <li>Export with <span class="label">Export Excel</span>.</li>
</ul>

<h3>11.3 Realtime statistics</h3>
<p>Sidebar label: <span class="label">Realtime statistics</span>.</p>
<ul>
    <li>Live subject-level progress sorted by number of received evaluations.</li>
    <li>Columns include evaluations received and students expected to evaluate.</li>
    <li>Excel export is available from this area.</li>
</ul>

<h3>11.4 Download all responses (Excel)</h3>
<p>
    Sidebar item <span class="label">Download all responses (Excel)</span> starts a bulk Excel download
    of response data for offline analysis.
</p>

<h3>11.5 Advanced report pages (URL / bookmarks)</h3>
<p>These pages exist in the system even if they are not listed in every sidebar build:</p>
<table>
    <thead>
        <tr><th>Page</th><th>What it does</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>Staff analytics</td>
            <td>Pick an instructor/subject and form version, then Run. Compare overall Likert average with the department average; see per-question aggregates.</td>
        </tr>
        <tr>
            <td>Staff / subject summary (anonymous aggregates)</td>
            <td>Filtered anonymous summary table with Excel, PDF, and CSV export buttons.</td>
        </tr>
    </tbody>
</table>
</div>

{{-- 12 AUDIT --}}
<div class="section">
<h2>12. Administrator — audit log</h2>
<p>Open <span class="label">Audit log</span> to review recorded admin activity.</p>
<ul>
    <li>Typical columns: when the action happened, admin email, action name, and target (type + id).</li>
    <li>Use this to investigate who changed structure, deleted data, or published form changes.</li>
</ul>
</div>

{{-- 13 WORKFLOW --}}
<div class="section">
<h2>13. Recommended setup workflow</h2>
<p>Use this order at the start of a semester (or whenever you open a new feedback campaign):</p>
<ol>
    <li><span class="step-num">1.</span> Create / verify <strong>Colleges</strong>.</li>
    <li><span class="step-num">2.</span> Create / verify <strong>Departments</strong> under each college.</li>
    <li><span class="step-num">3.</span> Create the current <strong>Semester</strong>.</li>
    <li><span class="step-num">4.</span> Import or enter <strong>Students</strong> (emails must be @stud.uoz.edu.krd).</li>
    <li><span class="step-num">5.</span> Import or enter <strong>Staff &amp; subjects</strong> for the same college/department/semester contexts.</li>
    <li><span class="step-num">6.</span> Ensure the right people are on the <strong>Admin whitelist</strong>.</li>
    <li><span class="step-num">7.</span> Create or update a <strong>Feedback form</strong>, add questions, Preview it.</li>
    <li><span class="step-num">8.</span> Set lifecycle to <strong>Active</strong>, mark the version as accepting submissions, set Starts/Ends if needed.</li>
    <li><span class="step-num">9.</span> Ask students to sign in and complete evaluations.</li>
    <li><span class="step-num">10.</span> Monitor <strong>Realtime statistics</strong>, <strong>Reports</strong>, and <strong>Results</strong>; download Excel as needed.</li>
    <li><span class="step-num">11.</span> When finished, set the form to <strong>Closed</strong>.</li>
</ol>

<h3>Student evaluation workflow (summary)</h3>
<ol>
    <li>Sign in with Google → Student Dashboard.</li>
    <li>Open Feedback forms → select instructors → Start questionnaire.</li>
    <li>Answer each question → Review your answers → Submit all evaluations.</li>
</ol>
</div>

{{-- 14 TROUBLESHOOTING --}}
<div class="section">
<h2>14. Common messages &amp; troubleshooting</h2>
<table>
    <thead>
        <tr><th>Situation</th><th>What to check</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>Student cannot log in</td>
            <td>Email must be @stud.uoz.edu.krd and present under Students.</td>
        </tr>
        <tr>
            <td>Admin cannot log in</td>
            <td>Email must be @uoz.edu.krd and present under Admin whitelist.</td>
        </tr>
        <tr>
            <td>“Feedback is not open at this time.”</td>
            <td>Form must be Active; version must accept submissions; start/end dates must allow now.</td>
        </tr>
        <tr>
            <td>Student sees no instructors</td>
            <td>Import Staff &amp; subjects for that student’s college, department, and semester.</td>
        </tr>
        <tr>
            <td>“You already submitted for one of the selected instructors.”</td>
            <td>Do not reselect Evaluated items; finish remaining instructors only.</td>
        </tr>
        <tr>
            <td>Import reports many Errors</td>
            <td>College/Department/Semester names must match exactly; student domain must be correct; fix rows shown as errors and re-upload.</td>
        </tr>
        <tr>
            <td>Delete all / Delete responses did nothing</td>
            <td>You must type the confirmation phrase exactly: DELETE ALL or DELETE RESPONSES.</td>
        </tr>
    </tbody>
</table>
</div>

{{-- 15 PRIVACY --}}
<div class="section">
<h2>15. Privacy &amp; important rules</h2>
<ul>
    <li><strong>Anonymity in reports:</strong> Student identity is never shown on report screens. The review page reminds students of this before final submit.</li>
    <li><strong>One evaluation per target:</strong> A student evaluates a given instructor/subject at most once per form version.</li>
    <li><strong>Soft delete vs permanent delete:</strong> Normal Delete usually moves records to trash. Department response/student wipes and form “Delete all responses” are permanent for that feedback data — use the typed confirmation only when intended.</li>
    <li><strong>Domain security:</strong> Only university Google accounts are accepted; frontend checks are never enough — the server enforces whitelist and domain rules.</li>
    <li><strong>Languages:</strong> Switch EN / KU / AR from the header at any time; form content should be prepared in the languages your students need.</li>
</ul>

<div class="tip">
    <strong>Quick reference — destructive confirmations</strong><br>
    Soft-delete everything in a list: type <strong>DELETE ALL</strong>.<br>
    Permanently clear form/department feedback responses: type <strong>DELETE RESPONSES</strong>.
</div>

<p class="footer-note">
    End of guide · Student Feedback User Guide · Generated for University of Zakho administrators and students.
    Keep this document internal if it describes your live environment URLs or operational practices.
</p>
</div>

</body>
</html>
