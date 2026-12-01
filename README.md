# DataForge Consulting — Corporate Website

Single-file enterprise website + PHP form backend for Hostinger hosting.
**Contact:** info@dataforgenigeria.com

## Deploy to Hostinger (hPanel)
1. Upload package contents to `public_html` (zip + Extract is fastest).
2. Install the free SSL (Security → SSL); `.htaccess` redirects to HTTPS.
3. Test the consultation form: success message, email to info@dataforgenigeria.com,
   new row in `data/submissions.csv`.

## Features
- Dark/light mode, interactive industry solutions, architecture diagrams
- Full insights articles in an on-page reader + syllabus modals for all 8 academy tracks
- PHP form handler (CSV + email) with honeypot; localStorage outbox + email fallback
- Security headers, robots.txt, sitemap.xml, branded 404

To use Web3Forms/Formspree instead of PHP, change `FORM_BACKEND.endpoint` in index.html.
The PHP handler only runs on real hosting, not GitHub Pages.
