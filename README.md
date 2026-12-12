## Installation & Setup

Follow these steps to get the project running locally:

### 1. Clone the repository

```bash
git clone https://github.com/nathtwenty3/hr-management-system.git
cd greenvoice-hr-system
```

### 2. Install PHP & Frontend dependencies

```bash
composer install
npm install
```

### 3. Configure Environment Variables

Copy the example environment file and generate your application key:

```bash
cp .env.example .env
```
```
php artisan key:generate
```

Open the `.env` file and update your database credentials to match your local setup:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hr_system
DB_USERNAME=root
DB_PASSWORD=
```
### 4. Link Storage Directory
Create the symbolic link so uploaded files and public assets are accessible:
```bash
php artisan storage:link
```

### 5. Run Migrations and Seeders

Create the database tables and populate them with initial/dummy data:

```bash
php artisan migrate --seed
```

_(Tip: If you ever need to wipe the database and re-seed from scratch, run `php artisan migrate:fresh --seed`)_

### 5. Build Frontend Assets & Start the Server
Open two terminal tabs and run the following commands:

**Terminal 1 (Start Laravel server):**
```bash
php artisan serve
```

**Terminal 2 (Compile CSS/JS with Vite):**
```bash
npm run dev
```

Visit **http://127.0.0.1:8000** in your browser to view the application!

---


## Default Login Credentials (Seeded)

- **Email:** `superadmin@gmail.com`
- **Password:** `superadmin@123`


- **Email:** `admin@gmail.com`
- **Password:** `admin@123`
