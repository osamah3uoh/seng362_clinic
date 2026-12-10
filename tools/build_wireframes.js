const fs = require('fs');
const path = require('path');

const base = path.resolve(__dirname, '..');
const outDir = path.join(base, 'docs', 'wireframes');
const svgDir = path.join(outDir, 'svg');
const pngDir = path.join(outDir, 'png');
fs.mkdirSync(svgDir, { recursive: true });
fs.mkdirSync(pngDir, { recursive: true });

const C = {
    page: '#f5f7fa',
    navy: '#1f2d3d',
    nav: '#c7ced6',
    text: '#222222',
    muted: '#5f6368',
    border: '#dde3ea',
    input: '#aab2bd',
    blue: '#2563a6',
    blueDark: '#1c4d82',
    danger: '#b3261e',
    head: '#eef2f7',
    white: '#ffffff'
};

function esc(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function rect(x, y, w, h, fill, stroke = 'none', rx = 0, sw = 1) {
    return '<rect x="' + x + '" y="' + y + '" width="' + w + '" height="' + h + '" rx="' + rx + '" fill="' + fill + '" stroke="' + stroke + '" stroke-width="' + sw + '"/>';
}

function text(x, y, value, size = 16, color = C.text, weight = 'normal', anchor = 'start', extra = '') {
    return '<text x="' + x + '" y="' + y + '" font-family="Arial, Helvetica, sans-serif" font-size="' + size + '" font-weight="' + weight + '" fill="' + color + '" text-anchor="' + anchor + '"' + (extra ? ' ' + extra : '') + '>' + esc(value) + '</text>';
}

function line(x1, y1, x2, y2, color = C.border, sw = 1) {
    return '<line x1="' + x1 + '" y1="' + y1 + '" x2="' + x2 + '" y2="' + y2 + '" stroke="' + color + '" stroke-width="' + sw + '"/>';
}

function header(auth, active) {
    const guest = [
        ['Home', 1021],
        ['Login', 1104],
        ['Register', 1170]
    ];
    const member = [
        ['Home', 654],
        ['Dashboard', 718],
        ['Appointments', 817],
        ['Add Appointment', 936],
        ['Logout (Test User)', 1075]
    ];
    const links = auth ? member : guest;
    let out = rect(0, 0, 1440, 72, C.navy);
    out += text(230, 44, 'Clinic Booking', 20, C.white, 'bold');
    for (const [label, x] of links) {
        const isActive = label === active;
        out += text(x, 44, label, 15, isActive ? C.white : C.nav, 'normal', 'start', isActive ? 'text-decoration="underline"' : '');
    }
    return out;
}

function footer() {
    return rect(0, 840, 1440, 60, C.navy) +
        text(720, 876, 'Clinic Appointment Booking - SENG 362', 13, C.nav, 'normal', 'middle');
}

function field(x, y, w, label, value, opts = {}) {
    const h = opts.h || 40;
    const color = opts.muted ? '#7a828c' : C.text;
    let out = text(x, y + 13, label, 14, C.text, 'bold');
    out += rect(x, y + 20, w, h, C.white, C.input, 4);
    if (opts.textarea) {
        out += text(x + 12, y + 45, value, 14, color);
    } else {
        out += text(x + 12, y + 45, value, 14, color);
    }
    if (opts.select) {
        out += '<polygon points="' + (x + w - 22) + ',' + (y + 38) + ' ' + (x + w - 12) + ',' + (y + 38) + ' ' + (x + w - 17) + ',' + (y + 45) + '" fill="#5f6368"/>';
    }
    return out;
}

function button(x, y, w, label, kind = 'primary') {
    const map = {
        primary: [C.blue, C.blue, C.white],
        secondary: [C.white, '#8c8c8c', '#595959'],
        danger: [C.danger, C.danger, C.white]
    };
    const [fill, stroke, color] = map[kind];
    return rect(x, y, w, 44, fill, stroke, 4) +
        text(x + w / 2, y + 28, label, 15, color, 'bold', 'middle');
}

function authLogin() {
    const x = 400;
    const y = 150;
    const cx = 432;
    const cw = 576;
    let out = rect(x, y, 640, 410, C.white, C.border, 6);
    out += text(cx, 202, 'Login', 28, C.text, 'bold');
    out += field(cx, 232, cw, 'Email', 'name@example.com', { muted: true });
    out += field(cx, 302, cw, 'Password', '••••••••', { muted: true });
    out += button(cx, 378, 160, 'Log in');
    out += text(cx, 454, 'No account? ', 14, C.muted);
    out += text(cx + 82, 454, 'Register here', 14, C.blue);
    out += text(cx, 480, 'Test account: test@clinic.test / test123', 14, C.muted);
    return out;
}

function authRegister() {
    const x = 400;
    const y = 100;
    const cx = 432;
    const cw = 576;
    let out = rect(x, y, 640, 510, C.white, C.border, 6);
    out += text(cx, 152, 'Create Account', 28, C.text, 'bold');
    out += field(cx, 182, cw, 'Full name', 'Test User');
    out += field(cx, 254, cw, 'Email', 'test@clinic.test');
    out += field(cx, 326, cw, 'Password (at least 6 characters)', '••••••••', { muted: true });
    out += field(cx, 398, cw, 'Confirm password', '••••••••', { muted: true });
    out += button(cx, 478, 170, 'Register');
    out += text(cx, 550, 'Already have an account?', 14, C.muted);
    out += text(cx + 172, 550, 'Log in here', 14, C.blue);
    return out;
}

function dashboard() {
    let out = text(230, 165, 'Welcome, Test User', 28, C.text, 'bold');
    out += text(230, 205, 'You have 2 appointment(s) booked.', 16, C.text);
    out += button(230, 235, 190, 'View Appointments');
    out += button(436, 235, 190, 'Add Appointment', 'secondary');
    return out;
}

function statusPill(x, y, label, kind) {
    const colors = {
        confirmed: ['#e6f4ea', '#1b5e20'],
        pending: ['#fff4e5', '#8a5a00']
    };
    const [bg, fg] = colors[kind];
    return rect(x, y, 86, 28, bg, 'none', 14) +
        text(x + 43, y + 19, label, 13, fg, 'bold', 'middle');
}

function appointmentsList() {
    let out = text(230, 155, 'My Appointments', 28, C.text, 'bold');
    out += button(1030, 118, 180, 'Add Appointment');
    const top = 190;
    const rowH = 82;
    out += rect(230, top, 980, 46 + rowH * 2, C.white, C.border, 6);
    out += rect(230, top, 980, 46, C.head, 'none', 6);
    out += rect(230, top + 35, 980, 11, C.head);
    const cols = [
        ['Doctor', 230, 230],
        ['Date', 460, 150],
        ['Time', 610, 110],
        ['Reason', 720, 250],
        ['Status', 970, 120],
        ['Actions', 1090, 120]
    ];
    for (const [label, x] of cols) {
        out += text(x + 14, top + 29, label, 14, C.text, 'bold');
    }
    const rows = [
        ['Dr. Ahmed Khan', 'General Practice', '2026-12-20', '09:30', 'Annual checkup', 'confirmed'],
        ['Dr. Sara Ali', 'Dentistry', '2026-12-22', '14:00', 'Tooth pain', 'pending']
    ];
    rows.forEach((row, i) => {
        const y = top + 46 + i * rowH;
        out += line(230, y, 1210, y);
        out += text(244, y + 31, row[0], 15, C.text, 'bold');
        out += text(244, y + 51, row[1], 12, C.muted);
        out += text(474, y + 40, row[2], 14, C.text);
        out += text(624, y + 40, row[3], 14, C.text);
        out += text(734, y + 40, row[4], 14, C.text);
        out += statusPill(980, y + 26, row[5], row[5]);
        out += text(1104, y + 40, 'Edit', 14, C.blue);
        out += text(1152, y + 40, 'Delete', 14, C.blue);
    });
    out += line(230, top + 46, 1210, top + 46);
    out += line(230, top + 46 + rowH, 1210, top + 46 + rowH);
    return out;
}

function appointmentForm(edit) {
    const x = 230;
    const y = 100;
    const cx = 254;
    const cw = 592;
    const values = edit
        ? ['Test User', 'test@clinic.test', 'Dr. Ahmed Khan - General Practice', '2026-12-20', '09:30', 'Annual checkup', 'Confirmed']
        : ['Test User', 'test@clinic.test', 'Choose a doctor', '2026-12-22', '14:00', 'Tooth pain and sensitivity', 'Pending'];
    let out = rect(x, y, 640, 620, C.white, C.border, 6);
    out += text(cx, 142, edit ? 'Edit Appointment' : 'New Appointment', 28, C.text, 'bold');
    out += field(cx, 168, cw, 'Patient name', values[0]);
    out += field(cx, 236, cw, 'Patient email', values[1]);
    out += field(cx, 304, cw, 'Doctor', values[2], { select: true });
    out += field(cx, 372, 288, 'Date', values[3]);
    out += field(cx + 304, 372, 288, 'Time', values[4]);
    out += field(cx, 440, cw, 'Reason for visit', values[5], { h: 76, textarea: true });
    out += field(cx, 544, cw, 'Status', values[6], { select: true });
    out += button(cx, 620, edit ? 210 : 190, edit ? 'Update Appointment' : 'Save Appointment');
    out += button(cx + (edit ? 226 : 206), 620, 110, 'Cancel', 'secondary');
    out += text(1220, 700, '', 1, C.white);
    return out;
}

function deletePage() {
    const x = 230;
    const y = 150;
    let out = rect(x, y, 640, 320, C.white, C.border, 6);
    out += text(254, 202, 'Delete Appointment', 28, C.text, 'bold');
    out += text(254, 246, 'Are you sure you want to delete this appointment?', 16, C.text);
    out += text(254, 282, 'Dr. Ahmed Khan', 16, C.text, 'bold');
    out += text(382, 282, '- 2026-12-20 at 09:30', 16, C.text);
    out += text(254, 312, 'Annual checkup', 14, C.muted);
    out += button(254, 350, 160, 'Yes, delete', 'danger');
    out += button(430, 350, 110, 'Cancel', 'secondary');
    return out;
}

function frameContent(auth, active, inner) {
    return rect(0, 0, 1440, 900, C.page) +
        header(auth, active) +
        inner +
        footer();
}

function frameSVG(auth, active, inner) {
    return '<svg xmlns="http://www.w3.org/2000/svg" width="1440" height="900" viewBox="0 0 1440 900">' +
        frameContent(auth, active, inner) +
        '</svg>';
}

function mobileHeader() {
    let out = rect(0, 0, 390, 120, C.navy);
    out += text(20, 38, 'Clinic Booking', 20, C.white, 'bold');
    out += text(20, 72, 'Home', 12, C.nav);
    out += text(72, 72, 'Dashboard', 12, C.nav);
    out += text(164, 72, 'Appointments', 12, C.nav);
    out += text(20, 98, 'Add Appointment', 12, C.nav);
    out += text(146, 98, 'Logout (Test User)', 12, C.nav);
    return out;
}

function mobileFooter() {
    return rect(0, 780, 390, 64, C.navy) +
        text(195, 816, 'SENG 362 - Clinic Booking', 11, C.nav, 'normal', 'middle');
}

function mobileDashboard() {
    let out = mobileHeader();
    out += text(20, 190, 'Welcome, Test User', 24, C.text, 'bold');
    out += text(20, 224, 'You have 2 appointment(s) booked.', 15, C.text);
    out += button(20, 250, 250, 'View Appointments');
    out += button(20, 306, 200, 'Add Appointment', 'secondary');
    out += mobileFooter();
    return out;
}

function mobileList() {
    let out = mobileHeader();
    out += text(20, 170, 'My Appointments', 24, C.text, 'bold');
    out += button(20, 190, 350, 'Add Appointment');
    const top = 258;
    const rowH = 86;
    out += '<clipPath id="mobileTableClip"><rect x="20" y="' + top + '" width="350" height="270" rx="6"/></clipPath>';
    out += '<g clip-path="url(#mobileTableClip)">';
    out += rect(20, top, 500, 44 + rowH * 2, C.white, C.border, 6);
    out += rect(20, top, 500, 44, C.head, 'none', 6);
    out += rect(20, top + 34, 500, 10, C.head);
    out += text(34, top + 28, 'Doctor', 13, C.text, 'bold');
    out += text(174, top + 28, 'Date', 13, C.text, 'bold');
    out += text(284, top + 28, 'Time', 13, C.text, 'bold');
    out += text(386, top + 28, 'Status', 13, C.text, 'bold');
    const rows = [
        ['Dr. Ahmed Khan', 'General Practice', '2026-12-20', '09:30', 'confirmed'],
        ['Dr. Sara Ali', 'Dentistry', '2026-12-22', '14:00', 'pending']
    ];
    rows.forEach((row, i) => {
        const y = top + 44 + i * rowH;
        out += line(20, y, 490, y);
        out += text(34, y + 32, row[0], 13, C.text, 'bold');
        out += text(34, y + 50, row[1], 11, C.muted);
        out += text(174, y + 40, row[2], 12, C.text);
        out += text(284, y + 40, row[3], 12, C.text);
        out += statusPill(386, y + 24, row[4], row[4]);
    });
    out += '</g>';
    out += rect(20, top + 270, 350, 12, '#e6eaf0', 'none', 6);
    out += rect(35, top + 273, 120, 6, '#aab2bd', 'none', 3);
    out += text(20, top + 308, 'Swipe the table sideways to see every column.', 11, C.muted);
    out += mobileFooter();
    return out;
}

function mobileSVG(inner) {
    return '<svg xmlns="http://www.w3.org/2000/svg" width="390" height="844" viewBox="0 0 390 844">' +
        rect(0, 0, 390, 844, C.page) +
        inner +
        '</svg>';
}

function responsiveSVG() {
    const left = '<svg x="25" y="60" width="390" height="844" viewBox="0 0 390 844">' +
        rect(0, 0, 390, 844, C.page) + mobileDashboard() + '</svg>';
    const right = '<svg x="465" y="60" width="390" height="844" viewBox="0 0 390 844">' +
        rect(0, 0, 390, 844, C.page) + mobileList() + '</svg>';
    return '<svg xmlns="http://www.w3.org/2000/svg" width="880" height="940" viewBox="0 0 880 940">' +
        rect(0, 0, 880, 940, '#e9edf3') +
        text(25, 34, 'Mobile dashboard - 390 x 844', 14, C.text, 'bold') +
        text(465, 34, 'Mobile appointment list - 390 x 844', 14, C.text, 'bold') +
        left + right +
        '</svg>';
}

function figmaBoard(items) {
    const cols = 3;
    const cellW = 1440;
    const cellH = 900;
    const gapX = 80;
    const gapY = 80;
    const labelH = 36;
    const margin = 80;
    const width = margin * 2 + cols * cellW + (cols - 1) * gapX;
    const rows = Math.ceil(items.length / cols);
    const height = margin * 2 + 50 + rows * (labelH + cellH) + (rows - 1) * gapY;
    let out = '<svg xmlns="http://www.w3.org/2000/svg" width="' + width + '" height="' + height + '" viewBox="0 0 ' + width + ' ' + height + '">' +
        rect(0, 0, width, height, '#eef1f5') +
        text(margin, margin - 10, 'Clinic Appointment Booking - Wireframes', 34, C.navy, 'bold') +
        text(margin, margin + 24, 'SENG 362 - Web Engineering - Osamah Abdulaziz Al-Anzi (s202102130)', 18, C.muted);
    items.forEach((item, i) => {
        const col = i % cols;
        const row = Math.floor(i / cols);
        const x = margin + col * (cellW + gapX);
        const y = margin + 70 + row * (labelH + cellH + gapY);
        out += text(x, y + 24, item.label, 20, C.text, 'bold');
        const inner = item.mobile
            ? rect(0, 0, 390, 844, C.page) + item.inner
            : item.inner;
        const w = item.mobile ? 390 : 1440;
        const h = item.mobile ? 844 : 900;
        out += '<svg x="' + x + '" y="' + (y + labelH) + '" width="' + w + '" height="' + h + '" viewBox="0 0 ' + w + ' ' + h + '">' + inner + '</svg>';
    });
    out += '</svg>';
    return out;
}

const screens = [
    { name: '01-login', label: '01 - Login (1440 x 900)', auth: false, active: 'Login', inner: authLogin() },
    { name: '02-register', label: '02 - Register (1440 x 900)', auth: false, active: 'Register', inner: authRegister() },
    { name: '03-dashboard', label: '03 - Dashboard (1440 x 900)', auth: true, active: 'Dashboard', inner: dashboard() },
    { name: '04-appointments', label: '04 - Appointment list (1440 x 900)', auth: true, active: 'Appointments', inner: appointmentsList() },
    { name: '05-add-appointment', label: '05 - Add appointment (1440 x 900)', auth: true, active: 'Add Appointment', inner: appointmentForm(false) },
    { name: '06-edit-appointment', label: '06 - Edit appointment (1440 x 900)', auth: true, active: 'Add Appointment', inner: appointmentForm(true) },
    { name: '07-delete-appointment', label: '07 - Delete confirmation (1440 x 900)', auth: true, active: 'Appointments', inner: deletePage() }
];

for (const screen of screens) {
    fs.writeFileSync(path.join(svgDir, screen.name + '.svg'), frameSVG(screen.auth, screen.active, screen.inner), 'utf8');
}

fs.writeFileSync(path.join(svgDir, '08-mobile-dashboard.svg'), mobileSVG(mobileDashboard()), 'utf8');
fs.writeFileSync(path.join(svgDir, '09-mobile-appointments.svg'), mobileSVG(mobileList()), 'utf8');
fs.writeFileSync(path.join(svgDir, 'responsive.svg'), responsiveSVG(), 'utf8');

const boardItems = screens.map((s) => ({ label: s.label, inner: frameContent(s.auth, s.active, s.inner), mobile: false })).concat([
    { label: '08 - Mobile dashboard (390 x 844)', inner: mobileDashboard(), mobile: true },
    { label: '09 - Mobile appointment list (390 x 844)', inner: mobileList(), mobile: true }
]);
fs.writeFileSync(path.join(svgDir, 'figma-board.svg'), figmaBoard(boardItems), 'utf8');

console.log('Wireframe SVGs written to ' + svgDir);
console.log('Screens: ' + screens.length + ' desktop, 2 mobile, 1 board');
