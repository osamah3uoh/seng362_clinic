<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

$base = isset($argv[1]) ? $argv[1] : 'http://127.0.0.1:8000/index.php';
$cookieA = sys_get_temp_dir() . '/audit_a.txt';
$cookieB = sys_get_temp_dir() . '/audit_b.txt';
$cookieGuest = sys_get_temp_dir() . '/audit_g.txt';
foreach (array($cookieA, $cookieB, $cookieGuest) as $c) {
    @unlink($c);
}

$conn->query("DELETE FROM appointments WHERE patient_name LIKE 'Audit %'");
$conn->query("DELETE FROM users WHERE email LIKE 'audit%@test.com'");

function req($url, $method, $data, $cookie)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    }
    $body = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $final = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    curl_close($ch);
    return array('body' => $body, 'status' => $status, 'url' => $final);
}

function has($r, $needle)
{
    return strpos($r['body'], $needle) !== false;
}

function rec($name, $pass, $actual)
{
    global $results;
    $results[] = array('name' => $name, 'pass' => $pass, 'actual' => $actual);
}

function shortUrl($r)
{
    $query = parse_url($r['url'], PHP_URL_QUERY);
    return 'HTTP ' . $r['status'] . ' ' . basename(parse_url($r['url'], PHP_URL_PATH)) . '?' . ($query ? $query : '');
}

$results = array();

$r = req('http://127.0.0.1:8000/css/style.css', 'GET', array(), $cookieGuest);
rec('Static CSS loads', $r['status'] === 200 && has($r, 'body'), shortUrl($r) . ', bytes ' . strlen($r['body']));

$r = req('http://127.0.0.1:8000/js/validation.js', 'GET', array(), $cookieGuest);
rec('Static JavaScript loads', $r['status'] === 200 && has($r, 'checkLogin'), shortUrl($r) . ', bytes ' . strlen($r['body']));

$r = req($base . '?page=doesnotexist', 'GET', array(), $cookieGuest);
rec('Unknown page returns 404 view', $r['status'] === 404 && has($r, 'Page Not Found'), shortUrl($r));

$r = req($base . '?page=login', 'POST', array('email' => 'test@clinic.test', 'password' => 'test123'), $cookieA);
rec('Owner login works', has($r, 'Welcome, Test User'), shortUrl($r));

$r = req($base . '?page=dashboard', 'GET', array(), $cookieA);
rec('Dashboard is protected and loads', has($r, 'Welcome, Test User') && has($r, 'appointment(s)'), shortUrl($r));

$r = req($base . '?page=appointments', 'GET', array(), $cookieA);
rec('Appointment list loads for owner', has($r, 'Annual checkup') && has($r, 'Tooth pain'), shortUrl($r));

$r = req($base . '?page=appointments&action=add', 'GET', array(), $cookieA);
rec('Add form loads with four doctors', has($r, 'New Appointment') && substr_count($r['body'], '<option value="') >= 5, shortUrl($r) . ', option tags: ' . substr_count($r['body'], '<option'));

$stmt = $conn->prepare("SELECT id FROM appointments WHERE reason = ? LIMIT 1");
$needle = 'Annual checkup';
$stmt->bind_param('s', $needle);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
$sampleId = $row ? (int)$row['id'] : 0;

$r = req($base . '?page=appointments&action=edit&id=' . $sampleId, 'GET', array(), $cookieA);
rec('Edit form loads saved values', has($r, 'Edit Appointment') && has($r, 'Annual checkup'), shortUrl($r));

$r = req($base . '?page=appointments&action=delete&id=' . $sampleId, 'GET', array(), $cookieA);
rec('Delete confirmation loads saved values', has($r, 'Delete Appointment') && has($r, 'Annual checkup'), shortUrl($r));

$r = req($base . '?page=appointments&action=edit&id=999999', 'GET', array(), $cookieA);
rec('Edit missing id shows error', has($r, 'Appointment not found.') && has($r, 'My Appointments'), shortUrl($r));

$r = req($base . '?page=appointments&action=delete&id=999999', 'GET', array(), $cookieA);
rec('Delete missing id shows error', has($r, 'Appointment not found.') && has($r, 'My Appointments'), shortUrl($r));

$future = date('Y-m-d', strtotime('+4 days'));
$baseData = array(
    'patient_name' => 'Audit Patient',
    'patient_email' => 'audit@test.com',
    'doctor_id' => '1',
    'appointment_date' => $future,
    'appointment_time' => '11:00',
    'reason' => 'Audit normal visit',
    'status' => 'pending'
);
$r = req($base . '?page=appointments&action=store', 'POST', $baseData, $cookieA);
rec('Create normal appointment', has($r, 'Audit normal visit'), shortUrl($r));

$xss = $baseData;
$xss['reason'] = '<script>alert("x")</script>';
$r = req($base . '?page=appointments&action=store', 'POST', $xss, $cookieA);
$rawXss = has($r, '<script>alert("x")</script>');
$escapedXss = has($r, '&lt;script&gt;alert');
rec('Stored XSS is escaped on output', $escapedXss && !$rawXss, 'escaped: ' . ($escapedXss ? 'yes' : 'no') . ', raw script: ' . ($rawXss ? 'yes' : 'no'));

$inj = $baseData;
$inj['reason'] = "Audit '; DROP TABLE appointments; --";
$r = req($base . '?page=appointments&action=store', 'POST', $inj, $cookieA);
$table = $conn->query("SHOW TABLES LIKE 'appointments'");
$tableOk = $table && $table->num_rows === 1;
rec('SQL injection in reason is stored as text and table survives', $tableOk && has($r, 'DROP TABLE appointments'), 'table exists: ' . ($tableOk ? 'yes' : 'no') . ', literal text shown: ' . (has($r, 'DROP TABLE appointments') ? 'yes' : 'no'));

$past = $baseData;
$past['appointment_date'] = date('Y-m-d', strtotime('-1 day'));
$past['reason'] = 'Audit past date';
$r = req($base . '?page=appointments&action=store', 'POST', $past, $cookieA);
rec('Past date is rejected', has($r, 'Date cannot be in the past.'), shortUrl($r));

$badStatus = $baseData;
$badStatus['status'] = 'hacked';
$badStatus['reason'] = 'Audit bad status';
$r = req($base . '?page=appointments&action=store', 'POST', $badStatus, $cookieA);
rec('Invalid status is rejected', has($r, 'Choose a valid status.'), shortUrl($r));

$badDoctor = $baseData;
$badDoctor['doctor_id'] = '999';
$badDoctor['reason'] = 'Audit bad doctor';
$r = req($base . '?page=appointments&action=store', 'POST', $badDoctor, $cookieA);
rec('Fake doctor id is rejected', has($r, 'Choose a valid doctor.'), shortUrl($r));

$stale = $baseData;
$stale['patient_name'] = 'Stale Check';
$stale['patient_email'] = 'bad-email';
$stale['reason'] = 'Audit stale';
$r = req($base . '?page=appointments&action=store', 'POST', $stale, $cookieA);
$r2 = req($base . '?page=appointments&action=add', 'GET', array(), $cookieA);
$staleShown = has($r2, 'value="Stale Check"');
rec('Old form values are cleared after leaving the form', !$staleShown, 'value="Stale Check" present: ' . ($staleShown ? 'yes' : 'no'));

$emailB = 'audituser' . time() . '@test.com';
User::create('Audit User', $emailB, password_hash('audit123', PASSWORD_DEFAULT));
$r = req($base . '?page=login', 'POST', array('email' => $emailB, 'password' => 'audit123'), $cookieB);
rec('Second user login works', has($r, 'Welcome, Audit User'), shortUrl($r));

$r = req($base . '?page=appointments&action=edit&id=' . $sampleId, 'GET', array(), $cookieB);
rec('Second user cannot open owner edit form', has($r, 'Appointment not found.'), shortUrl($r));

$stmt = $conn->prepare("SELECT reason FROM appointments WHERE id = ?");
$stmt->bind_param('i', $sampleId);
$stmt->execute();
$before = $stmt->get_result()->fetch_assoc();
$stmt->close();

$tamper = $baseData;
$tamper['id'] = $sampleId;
$tamper['reason'] = 'Audit hacked update';
$r = req($base . '?page=appointments&action=update', 'POST', $tamper, $cookieB);

$stmt = $conn->prepare("SELECT reason FROM appointments WHERE id = ?");
$stmt->bind_param('i', $sampleId);
$stmt->execute();
$after = $stmt->get_result()->fetch_assoc();
$stmt->close();
rec('Second user cannot change owner appointment', $before['reason'] === $after['reason'], 'reason before: "' . $before['reason'] . '", after: "' . $after['reason'] . '"');
rec('Update missing appointment shows error, not success', has($r, 'Appointment not found.') && !has($r, 'Appointment updated.'), shortUrl($r) . ', says updated: ' . (has($r, 'Appointment updated.') ? 'yes' : 'no'));

$r = req($base . '?page=appointments&action=destroy', 'POST', array('id' => $sampleId), $cookieB);
$stmt = $conn->prepare("SELECT COUNT(*) AS n FROM appointments WHERE id = ?");
$stmt->bind_param('i', $sampleId);
$stmt->execute();
$still = (int)$stmt->get_result()->fetch_assoc()['n'];
$stmt->close();
rec('Second user cannot delete owner appointment', $still === 1, 'row still exists: ' . ($still === 1 ? 'yes' : 'no'));
rec('Delete missing appointment shows error, not success', has($r, 'Appointment not found.') && !has($r, 'Appointment deleted.'), shortUrl($r) . ', says deleted: ' . (has($r, 'Appointment deleted.') ? 'yes' : 'no'));

$r = req($base . '?page=appointments&action=destroy&id=' . $sampleId, 'GET', array(), $cookieA);
$stmt = $conn->prepare("SELECT COUNT(*) AS n FROM appointments WHERE id = ?");
$stmt->bind_param('i', $sampleId);
$stmt->execute();
$stillGet = (int)$stmt->get_result()->fetch_assoc()['n'];
$stmt->close();
rec('GET request cannot delete an appointment', $stillGet === 1, 'row still exists: ' . ($stillGet === 1 ? 'yes' : 'no'));

$r = req($base . '?page=register', 'POST', array('name' => 'Dup User', 'email' => 'test@clinic.test', 'password' => '123456', 'confirm_password' => '123456'), $cookieGuest);
rec('Duplicate email registration is rejected', has($r, 'That email is already registered.'), shortUrl($r));

$r = req($base . '?page=register', 'POST', array('name' => 'Short Pass', 'email' => 'short' . time() . '@test.com', 'password' => '123', 'confirm_password' => '123'), $cookieGuest);
rec('Short password registration is rejected', has($r, 'Password must be at least 6 characters.'), shortUrl($r));

$r = req($base . '?page=logout', 'GET', array(), $cookieB);
$r2 = req($base . '?page=appointments', 'GET', array(), $cookieB);
rec('Logout destroys the session', has($r2, 'Login') && !has($r2, 'My Appointments'), shortUrl($r) . ' then ' . shortUrl($r2));

$conn->query("DELETE FROM appointments WHERE patient_name LIKE 'Audit %'");
$conn->query("DELETE FROM users WHERE email LIKE 'audit%@test.com'");

$passCount = 0;
foreach ($results as $item) {
    if ($item['pass']) {
        $passCount++;
    }
}

$lines = array();
$lines[] = '# Extended Audit Report';
$lines[] = '';
$lines[] = 'Date: ' . date('Y-m-d H:i:s');
$lines[] = '';
$lines[] = 'Method: real HTTP requests with PHP cURL against `' . $base . '` and the real MySQL database. This audit checks edge cases, access control, XSS, SQL injection, static files and error messages.';
$lines[] = '';
$lines[] = 'Total checks: ' . count($results) . '. Passed: ' . $passCount . '. Failed: ' . (count($results) - $passCount) . '.';
$lines[] = '';
$lines[] = '| # | Check | Actual result | Result |';
$lines[] = '| --- | --- | --- | --- |';
$number = 1;
foreach ($results as $item) {
    $actual = str_replace('|', '\\|', $item['actual']);
    $lines[] = '| ' . $number . ' | ' . $item['name'] . ' | ' . $actual . ' | ' . ($item['pass'] ? 'PASS' : 'FAIL') . ' |';
    $number++;
}
$lines[] = '';
$lines[] = 'A first run before the fixes gave 25 PASS and 3 FAIL. That output is kept in `audit_report_first_run.md`. Three bugs were found and fixed: stale form values stayed in the session, and update or delete on a missing or foreign appointment showed a success message. `Doctor::all()` was also changed from `query()` to a prepared statement.';
$lines[] = '';
$report = implode("\n", $lines);
file_put_contents(__DIR__ . '/../docs/audit_report.md', $report);
echo $report . "\n";
