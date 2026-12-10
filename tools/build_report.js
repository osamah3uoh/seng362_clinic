const fs = require('fs');
const path = require('path');

const base = path.resolve(__dirname, '..');
const read = (p) => fs.readFileSync(path.join(base, p), 'utf8');

function esc(s) {
    return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

function mdToHtml(md) {
    const lines = md.split(/\r?\n/);
    const out = [];
    let inCode = false;
    let inTable = false;
    let inList = false;
    let tableRow = 0;

    for (const line of lines) {
        if (line.startsWith('```')) {
            if (inCode) { out.push('</pre>'); inCode = false; }
            else { out.push('<pre>'); inCode = true; }
            continue;
        }
        if (inCode) { out.push(esc(line)); continue; }

        if (line.startsWith('|')) {
            const cells = line.split('|').slice(1, -1).map((c) => c.trim());
            if (!inTable) {
                out.push('<table>');
                inTable = true;
                tableRow = 0;
                out.push('<tr>' + cells.map((c) => '<th>' + esc(c) + '</th>').join('') + '</tr>');
                tableRow++;
            } else if (!/^[\s:|-]+$/.test(line.replace(/\|/g, ''))) {
                out.push('<tr>' + cells.map((c) => '<td>' + esc(c) + '</td>').join('') + '</tr>');
                tableRow++;
            }
            continue;
        } else if (inTable) {
            out.push('</table>');
            inTable = false;
        }

        const image = line.match(/^!\[([^\]]*)\]\(([^)]+)\)\s*$/);
        if (image) {
            if (inList) { out.push('</ul>'); inList = false; }
            out.push('<figure><img src="' + esc(image[2]) + '" alt="' + esc(image[1]) + '"><figcaption>' + esc(image[1]) + '</figcaption></figure>');
            continue;
        }

        if (/^### /.test(line)) { out.push('<h3>' + esc(line.slice(4)) + '</h3>'); continue; }
        if (/^## /.test(line)) { out.push('<h2>' + esc(line.slice(3)) + '</h2>'); continue; }
        if (/^# /.test(line)) { out.push('<h1>' + esc(line.slice(2)) + '</h1>'); continue; }

        if (/^- /.test(line)) {
            if (!inList) { out.push('<ul>'); inList = true; }
            out.push('<li>' + esc(line.slice(2)) + '</li>');
            continue;
        } else if (inList) {
            out.push('</ul>');
            inList = false;
        }

        if (line.trim() === '') { out.push('<div class="gap"></div>'); continue; }
        out.push('<p>' + esc(line) + '</p>');
    }

    if (inTable) out.push('</table>');
    if (inList) out.push('</ul>');
    if (inCode) out.push('</pre>');
    return out.join('\n');
}

const sections = [
    { title: '1. Project Plan', cls: 'plan', file: 'docs/plan.md' },
    { title: '2. Wireframes', cls: '', file: 'docs/wireframes.md' },
    { title: '3. Test Report', cls: '', file: 'docs/test_report.md' },
    { title: '3b. First Test Run (real output)', cls: '', file: 'docs/test_report_first_run.md' },
    { title: '3c. Extended Audit Report', cls: '', file: 'docs/audit_report.md' },
    { title: '3d. Extended Audit - First Run (real output)', cls: '', file: 'docs/audit_report_first_run.md' },
    { title: '3e. Edge Case Report', cls: '', file: 'docs/edge_cases_report.md' },
    { title: '4. Lighthouse Results', cls: '', file: 'docs/lighthouse.md' }
];

const body = sections.map((s) => {
    let content = mdToHtml(read(s.file));
    if (s.file === 'docs/wireframes.md') {
        content = content.replace(/<h2>([\s\S]*?)<\/h2>\s*(?:<div class="gap"><\/div>\s*)?<figure>[\s\S]*?<\/figure>\s*(?:<div class="gap"><\/div>\s*)?<p>[\s\S]*?<\/p>/g, (block) => '<div class="wire-block">' + block + '</div>');
    }
    return '<section class="section ' + s.cls + '"><h1 class="section-title">' + esc(s.title) + '</h1>' + content + '</section>';
}).join('\n');

const html = `<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SENG362_Project_Report</title>
<style>
@page { size: A4; margin: 14mm; }
body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; line-height: 1.35; color: #222; }
h1 { font-size: 18px; margin: 10px 0 6px; }
h2 { font-size: 13px; margin: 10px 0 4px; color: #1f2d3d; }
h3 { font-size: 11px; margin: 8px 0 3px; }
p { margin: 2px 0; }
ul { margin: 4px 0; padding-left: 18px; }
li { margin: 1px 0; }
.gap { height: 4px; }
pre { font-family: Consolas, monospace; font-size: 9px; white-space: pre-wrap; background: #f2f4f7; border: 1px solid #dde3ea; padding: 6px; margin: 4px 0; }
table { border-collapse: collapse; width: 100%; font-size: 9px; margin: 5px 0; }
th, td { border: 1px solid #999; padding: 3px; text-align: left; vertical-align: top; }
th { background: #e8edf3; }
.cover { text-align: center; margin-top: 90px; page-break-after: always; }
.cover h1 { font-size: 30px; }
.cover p { font-size: 14px; margin: 10px 0; }
.section { page-break-after: always; }
.section:last-child { page-break-after: auto; }
.section-title { border-bottom: 2px solid #2563a6; padding-bottom: 4px; }
.plan { font-size: 9px; line-height: 1.15; }
.plan h1 { font-size: 14px; margin: 4px 0; }
.plan h2 { font-size: 10px; margin: 6px 0 2px; }
.plan p { margin: 1px 0; }
.plan li { margin: 0; }
.plan .gap { height: 2px; }
.plan table { font-size: 7.5px; margin: 3px 0; }
.plan th, .plan td { padding: 2px; }
.plan pre { font-size: 7px; line-height: 1.15; margin: 3px 0; }
figure { margin: 4px 0 8px; page-break-inside: avoid; text-align: center; }
figure img { display: block; width: 88%; margin: 0 auto; border: 1px solid #cfd6df; border-radius: 3px; }
figcaption { font-size: 9px; color: #555; margin-top: 2px; }
.wire-block { break-inside: avoid; page-break-inside: avoid; }
</style>
</head>
<body>
<div class="cover">
<h1>SENG 362 Project Report</h1>
<p>Clinic Appointment Booking</p>
<p>Web Engineering - 2.5 marks</p>
<p>Student: Osamah Abdulaziz Al-Anzi</p>
<p>Student ID: s202102130</p>
<p>Instructor: Dr. Mohammad Abrar</p>
<p>University of Hail</p>
<p>Date: ${new Date().toISOString().slice(0, 10)}</p>
</div>
${body}
</body>
</html>`;

fs.writeFileSync(path.join(base, 'docs', 'SENG362_Project_Report.html'), html, 'utf8');
console.log('Report HTML written.');
