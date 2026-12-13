# EstateHub — Real Estate Listing Platform (PHP + MySQL + XAMPP)

A full-featured real estate platform with three roles — **Admin**, **Agent**, and **Buyer** — including listings, search/filter, favorites, direct messaging, inquiries, and map integration (via free OpenStreetMap/Leaflet, no API key needed).

## Features
- **Public**: browse/search/filter listings (city, type, price, bedrooms), property detail page with photo gallery, map, and similar listings.
- **Buyers**: register/login, save favorites, send inquiries to agents, message agents directly, personal dashboard.
- **Agents**: register (pending admin approval), post listings with multiple photos, edit/delete own listings, view & respond to inquiries, dashboard with stats.
- **Admin**: approve/reject agent applications, approve/reject/feature/delete listings, suspend users or agents, platform-wide stats dashboard.

## 1. Install XAMPP setup
1. Copy the entire `realestate` folder into your XAMPP `htdocs` directory, e.g.:
   - Windows: `C:\xampp\htdocs\realestate`
   - macOS: `/Applications/XAMPP/htdocs/realestate`
   - Linux: `/opt/lampp/htdocs/realestate`
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.

## 2. Create the database
1. Open **phpMyAdmin**: http://localhost/phpmyadmin
2. Click **Import**, choose the file `database.sql` from this project, and click **Go**.
   - This creates the `realestate_db` database, all tables, plus two demo accounts:
     - **Admin** — `admin@realestate.com` / `Admin@123`
     - **Agent** — `agent@realestate.com` / `Agent@123`

   *(Alternatively, run `mysql -u root -p < database.sql` from a terminal.)*

## 3. Configure the app
Open `config/database.php` and confirm the settings match your XAMPP setup (defaults work out of the box for a standard XAMPP install with no MySQL password):
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'realestate_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'http://localhost/realestate'); // update if you used a different folder name
```

## 4. Run it
Visit **http://localhost/realestate/index.php** in your browser.

- Log in as **admin** to approve the demo agent's listings or approve new agent sign-ups.
- Log in as **agent** to post a new listing (it will need admin approval before it's public).
- Register a new **buyer** account to search, save favorites, and message agents.

## Folder structure
```
realestate/
├── admin/              Admin dashboard, listing/agent/user management
├── agent/               Agent dashboard, add/edit/delete listings, inquiries, messages
├── auth/                 Login, register, logout
├── user/                 Buyer dashboard, favorites, messages
├── config/database.php   Database connection settings
├── includes/             Shared header/footer/sidebars/functions/property card/messaging UI
├── assets/               CSS, JS, and uploaded property images
├── database.sql          Full schema + demo accounts
├── index.php              Homepage
├── listings.php            Search/filter/browse all listings
├── listing-details.php     Single listing page (gallery, map, inquiry form)
├── toggle-favorite.php      AJAX endpoint for the heart/save button
├── process-inquiry.php      Handles the "Request Information" form
└── send-message.php         Shared endpoint for the messaging system
```

## Notes & next steps
- Image uploads are stored in `assets/uploads/properties/` — make sure this folder is writable by the web server.
- The map uses **Leaflet.js + OpenStreetMap** (completely free, no API key). When adding/editing a listing, an agent pastes in latitude/longitude (easiest way: right-click a spot on Google Maps and copy the coordinates).
- Passwords are hashed with PHP's `password_hash()` (bcrypt).
- All database queries use PDO prepared statements to prevent SQL injection.
- To go further, you could add: email notifications, payment/subscription for featured listings, an image cropper on upload, or Google Maps Places autocomplete for addresses.
