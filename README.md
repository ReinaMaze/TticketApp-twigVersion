# Ticket Management System (Twig Version)

A simple Ticket Management System built using **PHP**, **Twig**, and **local storage database** structure. This project allows users to sign up, log in, and manage tickets with different statuses and priorities.

---

## Features

- User registration and login
- Ticket creation, editing, and deletion
- Dashboard with ticket statistics
- Status and priority management
- Session-based flash messages (toast notifications)
- Fully styled with Tailwind CSS (optional for front-end enhancements)
- Twig templating engine for clean views

---

## Folder Structure

```

twig-version/
│
├─ src/               # PHP source code
│  ├─ Database.php    # Handles database logic
│  ├─ Router.php      # Handles routing logic
│
├─ templates/         # Twig template files
│  ├─ auth.twig
│  ├─ dashboard.twig
│  ├─ tickets.twig
│  ├─ landing.twig
│
├─ public/            # Public directory (DocumentRoot)
│  ├─ index.php       # Entry point
│
├─ vendor/            # Composer dependencies
├─ composer.json
├─ composer.lock
├─ Dockerfile         # Docker configuration for deployment
└─ README.md

````

---

## Requirements

- PHP 8.0+
- Composer
- Web server (Apache, Nginx) or Docker
- Optional: Tailwind CSS for styling

---

## Installation (Local Development)

1. Clone the repository:

```bash
git clone https://github.com/yourusername/ticket-management-app.git
cd ticket-management-app/twig-version
````

2. Install Composer dependencies:

```bash
composer install
```

3. Make sure your web server points to the `public` folder as the DocumentRoot.

4. Start your local PHP server (for testing):

```bash
php -S localhost:8000 -t public
```

5. Visit `http://localhost:8000` in your browser.

---

## Usage

* Navigate to `/` to view the landing page.
* Go to `/login` to login or `/signup` to create a new account.
* Access `/dashboard` to view ticket statistics.
* Manage tickets at `/tickets`.

---

## Notes & Troubleshooting

* The project uses **Twig** for templating.
* User and ticket data are stored in a local file or database (depending on your implementation in `Database.php`).
* Flash messages are implemented using PHP sessions.
* **Common issues:**

  * **404 errors**: Ensure `index.php` is inside `public/` and your Router is correctly referenced in `src/Router.php`.
  * **500 errors**: Check that `composer install` ran successfully and `vendor/` exists.
  * **Twig template not found**: Make sure your templates are in `templates/` and the path in `FilesystemLoader` is correct.

---

## Contributing

1. Fork the repository
2. Create a new branch: `git checkout -b feature/your-feature`
3. Commit your changes: `git commit -am 'Add new feature'`
4. Push to the branch: `git push origin feature/your-feature`
5. Open a pull request
