# Mira Web Studio — Portfolio & Admin CMS

Responsive portfolio starter using HTML, CSS and JavaScript, with PHP REST endpoints and MySQL-powered content management.

## Included
- Portfolio frontend: Home, About, Services, Skills, Projects, Process, Testimonials, Blog, FAQ and Contact.
- Mobile menu, light/dark theme, project filters, copy email, contact form states, cookie notice and back-to-top.
- Admin login at `/admin/` with session protection, CSRF token, secure password hashing and CRUD management.
- Admin-managed Profile fields: professional name, headline, biography, education, skills, email, WhatsApp, social links, CV link, location and availability.
- CRUD: projects, services, testimonials, blog posts; inquiry listing/editing/deletion.
- Public JSON API (`api/content.php`) delivers published portfolio content for the frontend.
- Contact API (`api/contact.php`) stores inquiries in MySQL. Email transport requires setup.
- SQL schema, privacy page, sitemap, robots and custom 404.

## Local setup (PHP + MySQL required for admin/CMS)
1. Install a local PHP stack such as XAMPP, WAMP, MAMP, or PHP + MySQL.
2. Place the project inside the local server's web directory (e.g. XAMPP `htdocs`).
3. Import `database.sql` into MySQL.
4. Copy `config/config.example.php` to `config/config.php`.
5. Edit database connection values in `config/config.php`.
6. Generate an admin password hash with `php -r "echo password_hash('YOUR_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"` and paste it in the config. Set your admin username.
7. Open the site using the local server URL, not `file://`.
8. Open `/admin/`, log in and edit Profile, add projects, services, testimonials and blog entries.

## Admin capabilities
- Profile page lets you add/update personal details and public links at any time.
- Projects: add, edit, delete, publish/unpublish, feature, technology tags, demo and repo links.
- Services: add/edit/delete and toggle active status.
- Testimonials: add/edit/delete and approve/unapprove.
- Blog: draft/publish, edit and delete.
- Inquiries: review, update status, delete.

## Deployment architecture
The static frontend may be hosted on Vercel, but PHP endpoints and admin require a PHP-compatible host. Deploy the PHP project/API/admin to a PHP host with MySQL; either serve the frontend there too, or configure the frontend's API URLs and CORS carefully if split across hosts. Netlify/Vercel static hosting does not execute this traditional PHP backend.

## Before production
- Set a strong admin password hash, HTTPS, correct DB credentials and least-privilege DB user.
- Keep `config/config.php` private and excluded from version control.
- Configure email sending (SMTP/Resend) in contact endpoint; delivery isn't enabled by default.
- Replace sample content, demo links, and testimonials with truthful information.
- Add your actual CV and project imagery. Use real verified URLs.
- Configure WhatsApp/social URLs and analytics only after consent/privacy setup.
- Review privacy notice, backups, logs, spam/rate limiting and security headers.
- Run accessibility, security, performance and cross-browser checks before launch.

## Preview
Open `index.html` directly for a frontend-only preview. Admin/database functionality requires PHP and MySQL configured as above.
