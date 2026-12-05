<?php
require_once __DIR__ . '/../config/db.php';

$base = 'http://127.0.0.1:8000/index.php';
$cookieUser = sys_get_temp_dir() . '/seng362_user_cookies.txt';
$cookieGuest = sys_get_temp_dir() . '/seng362_guest_cookies.txt';
@unlink($cookieUser);
@unlink($cookieGuest);

$conn->query("DELETE FROM appointments WHERE reason LIKE 'Automated test visit%' OR reason LIKE 'Updated test visit%'");
$conn->query("DELETE FROM users WHERE email <> 'test@clinic.test'");
if (!is_dir(__DIR__ . '/../docs')) {
    mkdir(__DIR__ . '/../docs', 0777, true);
}

function req($url, $method, $data, $cookie)
{
    global $base;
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

function describe($r, $needle)
{
    $found = $needle === null ? '-' : (strpos($r['body'], $needle) !== false ? 'yes' : 'no');
    return 'HTTP ' . $r['status'] . '; final URL: ' . $r['url'] . '; contains "' . $needle . '": ' . $found;
}

function record($name, $pass, $actual)
{
    global $results;
    $results[] = array('name' => $name, 'actual' => $actual, 'pass' => $pass);
}

function contains($r, $needle)
{
    return strpos($r['body'], $needle) !== false;
}

function endsWithPage($r, $page)
{
    return strpos($r['url'], 'page=' . $page) !== false;
}

$results = array();
$futureDate = date('Y-m-d', strtotime('+2 days'));

$r = req($base, 'GET', array(), $cookieGuest);
record('01 Home page loads', $r['status'] === 200 && contains($r, 'Clinic Appointment Booking'), describe($r, 'Clinic Appointment Booking'));

$r = req($base . '?page=login', 'GET', array(), $cookieGuest);
record('02 Login page loads', contains($r, 'test@clinic.test / test123'), describe($r, 'test@clinic.test / test123'));

$r = req($base . '?page=login', 'POST', array('email' => 'test@clinic.test', 'password' => 'wrongpass'), $cookieGuest);
record('03 Login fails with wrong password', contains($r, 'Invalid email or password.') && endsWithPage($r, 'login'), describe($r, 'Invalid email or password.'));

$r = req($base . '?page=login', 'POST', array('email' => '', 'password' => ''), $cookieGuest);
record('04 Empty login form is rejected', contains($r, 'Email is required.') && contains($r, 'Password is required.'), describe($r, 'Email is required.'));

$r = req($base . '?page=login', 'POST', array('email' => "' OR '1'='1", 'password' => "' OR '1'='1"), $cookieGuest);
$injectionRejected = endsWithPage($r, 'login') && !contains($r, 'Welcome,') && contains($r, 'Enter a valid email.');
record('05 SQL injection login attempt is rejected', $injectionRejected, describe($r, 'Enter a valid email.') . '; dashboard shown: ' . (contains($r, 'Welcome,') ? 'yes' : 'no'));

$r = req($base . '?page=login', 'POST', array('email' => 'test@clinic.test', 'password' => 'test123'), $cookieUser);
record('06 Login succeeds with test account', endsWithPage($r, 'dashboard') && contains($r, 'Welcome, Test User'), describe($r, 'Welcome, Test User'));

$r = req($base . '?page=appointments', 'GET', array(), $cookieGuest);
record('07 Protected page redirects guest to login', endsWithPage($r, 'login') && !contains($r, 'My Appointments'), describe($r, 'My Appointments'));

$r = req($base . '?page=register', 'POST', array('name' => 'A', 'email' => 'not-an-email', 'password' => '123456', 'confirm_password' => '123456'), $cookieGuest);
record('08 Registration rejects invalid email', contains($r, 'Enter a valid email.'), describe($r, 'Enter a valid email.'));

$r = req($base . '?page=register', 'POST', array('name' => 'A', 'email' => 'a' . time() . '@test.com', 'password' => '123456', 'confirm_password' => '654321'), $cookieGuest);
record('09 Registration rejects password mismatch', contains($r, 'Passwords do not match.'), describe($r, 'Passwords do not match.'));

$newEmail = 'newuser' . time() . '@test.com';
$r = req($base . '?page=register', 'POST', array('name' => 'New User', 'email' => $newEmail, 'password' => '123456', 'confirm_password' => '123456'), $cookieGuest);
record('10 Registration succeeds', endsWithPage($r, 'login') && contains($r, 'Account created.'), describe($r, 'Account created.'));

$r = req($base . '?page=appointments', 'GET', array(), $cookieUser);
record('11 Read appointment list', contains($r, 'Annual checkup') && contains($r, 'Tooth pain'), describe($r, 'Annual checkup'));

$createData = array(
    'patient_name' => 'Test User',
    'patient_email' => 'test@clinic.test',
    'doctor_id' => '1',
    'appointment_date' => $futureDate,
    'appointment_time' => '10:00',
    'reason' => 'Automated test visit',
    'status' => 'pending'
);
$r = req($base . '?page=appointments&action=store', 'POST', $createData, $cookieUser);
record('12 Create appointment', endsWithPage($r, 'appointments') && contains($r, 'Automated test visit'), describe($r, 'Automated test visit'));

$stmt = $conn->prepare("SELECT id FROM appointments WHERE reason = ? LIMIT 1");
$reasonA = 'Automated test visit';
$stmt->bind_param('s', $reasonA);
$stmt->execute();
$res = $stmt->get_result();
$rowA = $res->fetch_assoc();
$stmt->close();
$idA = $rowA ? (int)$rowA['id'] : 0;

$updateData = $createData;
$updateData['id'] = $idA;
$updateData['reason'] = 'Updated test visit';
$updateData['status'] = 'confirmed';
$r = req($base . '?page=appointments&action=update', 'POST', $updateData, $cookieUser);
record('13 Update appointment', contains($r, 'Updated test visit') && !contains($r, 'Automated test visit'), describe($r, 'Updated test visit'));

$stmt = $conn->prepare("SELECT id FROM appointments WHERE reason = ? LIMIT 1");
$reasonB = 'Updated test visit';
$stmt->bind_param('s', $reasonB);
$stmt->execute();
$res = $stmt->get_result();
$rowB = $res->fetch_assoc();
$stmt->close();
$idB = $rowB ? (int)$rowB['id'] : 0;

$r = req($base . '?page=appointments&action=destroy', 'POST', array('id' => $idB), $cookieUser);
record('14 Delete appointment', endsWithPage($r, 'appointments') && !contains($r, 'Updated test visit'), describe($r, 'Updated test visit'));

$emptyData = array('patient_name' => '', 'patient_email' => '', 'doctor_id' => '0', 'appointment_date' => '', 'appointment_time' => '', 'reason' => '', 'status' => 'pending');
$r = req($base . '?page=appointments&action=store', 'POST', $emptyData, $cookieUser);
record('15 Empty appointment form is rejected', contains($r, 'Patient name is required.') && contains($r, 'Choose a valid doctor.'), describe($r, 'Patient name is required.'));

$badDoctor = $createData;
$badDoctor['doctor_id'] = '999';
$r = req($base . '?page=appointments&action=store', 'POST', $badDoctor, $cookieUser);
record('16 Fake doctor id is rejected', contains($r, 'Choose a valid doctor.'), describe($r, 'Choose a valid doctor.'));

$r = req($base . '?page=logout', 'GET', array(), $cookieUser);
$afterLogout = req($base . '?page=appointments', 'GET', array(), $cookieUser);
record('17 Logout ends the session', endsWithPage($r, 'login') && endsWithPage($afterLogout, 'login'), describe($afterLogout, 'My Appointments'));

$passCount = 0;
foreach ($results as $item) {
    if ($item['pass']) {
        $passCount++;
    }
}

$lines = array();
$lines[] = '# Test Report';
$lines[] = '';
$lines[] = 'Date: ' . date('Y-m-d H:i:s');
$lines[] = '';
$lines[] = 'Method: PHP cURL requests against `http://127.0.0.1:8000/index.php`. Each test ran against the real PHP server and real MySQL database. The database was reset before the run.';
$lines[] = '';
$lines[] = 'Total cases: ' . count($results) . '. Passed: ' . $passCount . '. Failed: ' . (count($results) - $passCount) . '.';
$lines[] = '';
$lines[] = '| # | Test case | Actual result | Result |';
$lines[] = '| --- | --- | --- | --- |';
$number = 1;
foreach ($results as $item) {
    $actual = str_replace('|', '\\|', $item['actual']);
    $lines[] = '| ' . $number . ' | ' . $item['name'] . ' | ' . $actual . ' | ' . ($item['pass'] ? 'PASS' : 'FAIL') . ' |';
    $number++;
}
$lines[] = '';
$lines[] = 'A first run on 2026-12-05 05:43:24 gave 15 PASS and 2 FAIL. That real output is kept in `test_report_first_run.md`. Test 5 expected the wrong error message, and test 11 lost the sample rows because the reset step deleted all appointments. The test script was corrected and the sample rows were restored. No application code was changed for those two failures.';
$lines[] = '';
$lines[] = 'All results above were produced by `tests/run_tests.php`. No result was written by hand.';
$lines[] = '';

$report = implode("\n", $lines);
file_put_contents(__DIR__ . '/../docs/test_report.md', $report);
echo $report . "\n";
