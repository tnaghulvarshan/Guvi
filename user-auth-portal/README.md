# User Authentication Portal

A complete internship-level PHP authentication project.

## Tech Stack
- Frontend: HTML, CSS, Bootstrap 5, JavaScript, jQuery (AJAX only)
- Backend: Core PHP (no frameworks)
- Databases: MySQL (Users), MongoDB (Profiles), Redis (Session Management)

## Requirements
- PHP 8.x
- MySQL
- MongoDB
- Redis
- Composer (for MongoDB and Redis PHP libraries)

## Setup Instructions

1. **Clone the repository / Setup project folder**
   Ensure this project is in your local server directory (e.g., `htdocs` or `www`).

2. **Install Dependencies**
   Run the following command in the project root to install MongoDB and Redis clients:
   ```bash
   composer install
   ```

3. **Database Setup**
   - **MySQL**: Create a database named `user_auth_portal` and import the `database/mysql_schema.sql` file.
   - **MongoDB**: Ensure MongoDB is running on default port `27017`. The database `user_auth_portal` and collection `profiles` will be created automatically.
   - **Redis**: Ensure Redis server is running on default port `6379`.

4. **Configuration**
   If your database credentials differ from the defaults (root, no password, localhost), update them in:
   - `config/db.php`
   - `config/mongo.php`
   - `config/redis.php`

5. **Access the Application**
   Open your browser and navigate to the project directory, e.g., `http://localhost/user-auth-portal/index.php`.

## Features
- Complete separation of Frontend (HTML/JS/CSS) and Backend (PHP/APIs)
- Strict AJAX-only communication (No standard form submissions)
- Custom token-based authentication using Redis and LocalStorage
- User details stored in MySQL
- Extended profile details stored in MongoDB
- Secure password hashing
- Responsive UI using Bootstrap 5 cards and forms
