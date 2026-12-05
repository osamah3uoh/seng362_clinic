# Lighthouse Results

These numbers came from a real run of the Lighthouse CLI with headless Chrome on the local PHP server.

Command used for both runs:

```
lighthouse http://127.0.0.1:8000/index.php --output=json --output-path=before-home.json --chrome-flags="--headless=new --no-sandbox --disable-gpu" --only-categories=performance,accessibility,best-practices,seo
```

The `CHROME_PATH` environment variable pointed to `C:\Program Files\Google\Chrome\Application\chrome.exe`.

## Scores

| Category | Before | After |
| --- | --- | --- |
| Performance | 100 | 100 |
| Accessibility | 94 | 100 |
| Best Practices | 96 | 100 |
| SEO | 90 | 100 |

Before run: `docs/lighthouse/before-home.json`. After run: `docs/lighthouse/after-home.json`.

## What failed in the before run

- `color-contrast`: the secondary button text used `#777777` on white, ratio 4.47, below 4.5.
- `meta-description`: the page had no meta description.
- `errors-in-console`: the browser asked for `/favicon.ico` and got a 404.

## The changes made

1. Added `<meta name="description" ...>` to `views/header.php`. This fixed the SEO finding.
2. Changed the secondary button text to `#595959` and the muted text and small text to `#5f6368` in `public/css/style.css`. This fixed the contrast finding.
3. Added `<link rel="icon" href="data:,">` to `views/header.php`. This removed the favicon 404 console error.

After these changes, all four categories reached 100. Performance was already 100 before the changes, so it did not move.

## How to run Lighthouse yourself in Chrome

1. Start the app with XAMPP or with `php -S 127.0.0.1:8000 -t public` from the project folder.
2. Open Chrome and go to `http://127.0.0.1:8000/index.php`.
3. Press `Ctrl+Shift+I` to open DevTools.
4. Click the `Lighthouse` tab. If it is not visible, click the `>>` icon and choose it.
5. Select Performance, Accessibility, Best Practices and SEO.
6. Choose Mobile or Desktop and click `Analyze page load`.
7. Chrome writes a report and shows the four scores. You can save it as JSON or PDF.
