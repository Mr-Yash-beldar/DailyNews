# Daily News Management

A simple PHP project for managing, searching, and paginating daily news articles.  
Built with PHP (mysqli), Bootstrap 5, and jQuery.

![Screenshot](screenshots/main.png)

## Features

- **News Grid:** Responsive grid layout (3 cards per row on desktop) with image cover, title, category, short description, and created/updated times.
- **Search & Filter:** Search by title, filter by category and status.
- **Pagination:** Bootstrap 5 pagination with Previous/Next and page numbers.
- **Add/Edit/Delete:** Manage news entries with modal forms.
- **Live "Time Ago":** Created/Updated times show "x min ago", "x days ago", etc., and update automatically.
- **Detail View:** Click a news card to view full details.
- **Bootstrap Alerts:** Success/error messages shown as Bootstrap alerts.

## Getting Started

1. **Clone or Download**

   ```
   git clone https://github.com/yourusername/dailynews.git
   ```

   Or download and extract the ZIP.

2. **Setup Database**

   - Import `dailynews.sql` into your MySQL server (e.g., using phpMyAdmin).
   - Update `db.php` with your database credentials if needed.

3. **Run Locally**
   - Place the project folder in your XAMPP `htdocs` directory.
   - Start Apache and MySQL in XAMPP.
   - Visit [http://localhost/DailyNews/index.php](http://localhost/DailyNews/index.php) in your browser.

## Folder Structure

```
DailyNews/
├── assets/
│   └── js/
│       └── main.js
├── screenshots/
│   └── main.png
├── uploads/
├── db.php
├── index.php
├── news.php
├── news_action.php
└── dailynews.sql
```

## Screenshots

![Grid View](ScreenShot/main.png)

## Credits

- Bootstrap 5
- jQuery

---

**Enjoy managing your daily news!**
