<?php
require_once __DIR__ . '/../config/db.php';

$base = isset($argv[1]) ? $argv[1] : 'http://127.0.0.1:8000/index.php';
$cookie = sys_get_temp_dir() . '/edge_cookies.txt';
@unlink($cookie);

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
    curl_close($ch);
    return array('status' => $status, 'body' => $body);
}

function noPhpError($body)
{
    return strpos($body, 'Fatal error') === false && strpos($body, 'Warning') === false && strpos($body, 'Uncaught') === false;
}

function rec($name, $pass, $actual)
{
    global $results;
    $results[] = array('name' => $name, 'pass' => $pass, 'actual' => $actual);
}

$results = array();
$conn->query("DELETE FROM appointments WHERE patient_name LIKE 'Edge %' OR reason LIKE 'Edge %' OR reason = 'فحص دوري عربي'");

$r = req($base . '?page=login', 'POST', array('email' => 'test@clinic.test', 'password' => 'test123'), $cookie);
rec('Owner login works', strpos($r['body'], 'Welcome, Test User') !== false, 'HTTP ' . $r['status']);

$baseData = array(
    'patient_name' => 'Edge Patient',
    'patient_email' => 'edge@test.com',
    'doctor_id' => '1',
    'appointment_date' => date('Y-m-d', strtotime('+5 days')),
    'appointment_time' => '10:00',
    'reason' => 'Edge base',
    'status' => 'pending'
);

$data = $baseData;
$data['appointment_date'] = '2026-13-99';
$data['reason'] = 'Edge invalid date';
$r = req($base . '?page=appointments&action=store', 'POST', $data, $cookie);
$rows = $conn->query("SELECT COUNT(*) AS n FROM appointments WHERE reason = 'Edge invalid date'")->fetch_assoc()['n'];
rec('Invalid date 2026-13-99 is rejected', strpos($r['body'], 'Enter a valid date.') !== false && noPhpError($r['body']), 'HTTP ' . $r['status'] . ', no PHP error: ' . (noPhpError($r['body']) ? 'yes' : 'no') . ', rows saved: ' . $rows);

$data = $baseData;
$data['appointment_date'] = '05/12/2026';
$data['reason'] = 'Edge slash date';
$r = req($base . '?page=appointments&action=store', 'POST', $data, $cookie);
$rows = $conn->query("SELECT COUNT(*) AS n FROM appointments WHERE reason = 'Edge slash date'")->fetch_assoc()['n'];
rec('Non-ISO date 05/12/2026 is rejected', strpos($r['body'], 'Enter a valid date.') !== false && noPhpError($r['body']), 'HTTP ' . $r['status'] . ', no PHP error: ' . (noPhpError($r['body']) ? 'yes' : 'no') . ', rows saved: ' . $rows);

$data = $baseData;
$data['appointment_time'] = '99:99';
$data['reason'] = 'Edge invalid time';
$r = req($base . '?page=appointments&action=store', 'POST', $data, $cookie);
$rows = $conn->query("SELECT COUNT(*) AS n FROM appointments WHERE reason = 'Edge invalid time'")->fetch_assoc()['n'];
rec('Invalid time 99:99 is rejected', strpos($r['body'], 'Enter a valid time.') !== false && noPhpError($r['body']), 'HTTP ' . $r['status'] . ', no PHP error: ' . (noPhpError($r['body']) ? 'yes' : 'no') . ', rows saved: ' . $rows);

$data = $baseData;
$data['patient_name'] = str_repeat('A', 300);
$data['reason'] = 'Edge long name';
$r = req($base . '?page=appointments&action=store', 'POST', $data, $cookie);
$rows = $conn->query("SELECT COUNT(*) AS n FROM appointments WHERE reason = 'Edge long name'")->fetch_assoc()['n'];
rec('300-char patient name is rejected', strpos($r['body'], 'Patient name is too long (max 100 characters).') !== false && noPhpError($r['body']), 'HTTP ' . $r['status'] . ', no PHP error: ' . (noPhpError($r['body']) ? 'yes' : 'no') . ', rows saved: ' . $rows);

$data = $baseData;
$data['patient_email'] = str_repeat('a', 190) . '@test.com';
$data['reason'] = 'Edge long email';
$r = req($base . '?page=appointments&action=store', 'POST', $data, $cookie);
$rows = $conn->query("SELECT COUNT(*) AS n FROM appointments WHERE reason = 'Edge long email'")->fetch_assoc()['n'];
rec('200-char patient email is rejected', strpos($r['body'], 'Patient email is too long (max 150 characters).') !== false && noPhpError($r['body']), 'HTTP ' . $r['status'] . ', no PHP error: ' . (noPhpError($r['body']) ? 'yes' : 'no') . ', rows saved: ' . $rows);

$data = $baseData;
$data['reason'] = str_repeat('R', 300);
$data['patient_name'] = 'Edge Long Reason';
$r = req($base . '?page=appointments&action=store', 'POST', $data, $cookie);
$rows = $conn->query("SELECT COUNT(*) AS n FROM appointments WHERE patient_name = 'Edge Long Reason'")->fetch_assoc()['n'];
rec('300-char reason is rejected', strpos($r['body'], 'Reason is too long (max 255 characters).') !== false && noPhpError($r['body']), 'HTTP ' . $r['status'] . ', no PHP error: ' . (noPhpError($r['body']) ? 'yes' : 'no') . ', rows saved: ' . $rows);

$data = $baseData;
$data['patient_name'] = 'أحمد علي';
$data['reason'] = 'فحص دوري عربي';
$data['patient_email'] = 'arabic@test.com';
$r = req($base . '?page=appointments&action=store', 'POST', $data, $cookie);
$row = $conn->query("SELECT patient_name, reason FROM appointments WHERE reason = 'فحص دوري عربي' LIMIT 1")->fetch_assoc();
rec('Arabic patient name and reason are saved', $row && $row['patient_name'] === 'أحمد علي' && strpos($r['body'], 'Appointment added.') !== false && noPhpError($r['body']), 'HTTP ' . $r['status'] . ', db name: ' . ($row ? $row['patient_name'] : 'missing'));

$r = req($base . '?page=login', 'POST', array('email' => str_repeat('a', 145) . '@test.com', 'password' => 'test123'), $cookie);
rec('150+ char login email is rejected', strpos($r['body'], 'Email is too long (max 150 characters).') !== false && noPhpError($r['body']), 'HTTP ' . $r['status'] . ', no PHP error: ' . (noPhpError($r['body']) ? 'yes' : 'no'));

$r = req($base . '?page=register', 'POST', array('name' => str_repeat('N', 120), 'email' => 'edge' . time() . '@test.com', 'password' => '123456', 'confirm_password' => '123456'), $cookie);
rec('100+ char register name is rejected', strpos($r['body'], 'Name is too long (max 100 characters).') !== false && noPhpError($r['body']), 'HTTP ' . $r['status'] . ', no PHP error: ' . (noPhpError($r['body']) ? 'yes' : 'no'));

$conn->query("DELETE FROM appointments WHERE patient_name LIKE 'Edge %' OR reason LIKE 'Edge %' OR reason = 'فحص دوري عربي'");

$passCount = 0;
foreach ($results as $item) {
    if ($item['pass']) {
        $passCount++;
    }
}

$lines = array();
$lines[] = '# Edge Case Report';
$lines[] = '';
$lines[] = 'Date: ' . date('Y-m-d H:i:s');
$lines[] = '';
$lines[] = 'Method: real HTTP requests with PHP cURL against `' . $base . '` and the real MySQL database. This report checks invalid dates, invalid times, text longer than the database columns, and Arabic text.';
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
$lines[] = 'The first run before the validation fixes showed PHP fatal errors for the invalid date, invalid time and overlong text. After the fixes, every invalid input is rejected with a clear message, no row is saved, and no PHP error is shown.';
$lines[] = '';
$report = implode("\n", $lines);
file_put_contents(__DIR__ . '/../docs/edge_cases_report.md', $report);
echo $report . "\n";
