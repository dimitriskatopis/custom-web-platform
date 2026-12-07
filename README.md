# custom-web-platform
# Music Therapy & Guided Imagery Website (Demo / Parameterized)

A multi-section web application built with HTML5, Bootstrap, CSS3, JavaScript (Fetch API / AJAX), and PHP/MySQL, structured with modular includes and configurable content/database placeholders.

## Features
- **Modular Layout:** Shared header/navigation (`header.php`) and section-based landing page (`index.php`) covering introduction, practitioner background, Guided Imagery & Music (GIM) overview, and contact section.
- **Dynamic Content Includes:** Text blocks loaded via PHP `include` statements (`texts/*.txt`) and cache-busting query parameters on stylesheets.
- **Asynchronous Contact Form:** Client-side form submission via `fetch()` (`ajaxpost()`) posting data to `connect.php` for MySQL persistence without full page reload.
- **UI Interactions:** Scroll-triggered "back-to-top" button (`back-to-top.js`) and audio playback support.

## Tech Stack
- **Frontend:** HTML5, CSS3, Bootstrap, JavaScript (ES6 / Fetch API)
- **Backend & Database:** PHP, MySQL (`mysqli`)

## Setup & Configuration
1. Clone the repository into your local web server root (e.g., XAMPP/Laragon/Apache with PHP & MySQL).
2. Create a MySQL database and a `contactinfo` table with columns: `Name`, `Email`, `phoneNumber`, `comments`.
3. Update database credentials in `connect.php` and replace `DEMO` placeholders in `index.php` and `texts/*.txt` with your own content.
