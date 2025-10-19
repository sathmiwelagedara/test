# Rose Flora Business Website - Setup Instructions

## Issues Fixed

I've fixed the following logical connection issues between your backend and frontend:

### 1. Database Connection Issues
- **Fixed**: Database connection now automatically creates the database if it doesn't exist
- **Fixed**: Added proper error handling for database connections
- **Fixed**: Database initialization script that creates tables and sample data automatically

### 2. Column Name Mismatches
- **Fixed**: Frontend now handles both `name` and `title` columns from bouquets table
- **Fixed**: Consistent column usage across frontend and backend

### 3. Image Path Issues
- **Fixed**: Corrected image paths in frontend (removed incorrect `../public/images/` prefix)
- **Fixed**: Created proper `public/images/` directory structure
- **Fixed**: Moved all image files to the correct location

### 4. Database Schema Issues
- **Fixed**: Added both `name` and `title` columns to bouquets table for compatibility
- **Fixed**: Proper foreign key relationships between categories and bouquets

## How to Run the Website

### Prerequisites
1. Make sure MySQL is running on your system
2. Ensure PHP is installed and running

### Setup Steps

1. **Start MySQL Server** (if not already running):
   ```bash
   sudo /usr/local/mysql/support-files/mysql.server start
   ```

2. **Run the Website**:
   - Open your web browser
   - Navigate to: `http://localhost/Online-Flora-Business-Website/public/`
   - Or use your local server setup (XAMPP, MAMP, etc.)

3. **Access Admin Panel**:
   - Navigate to: `http://localhost/Online-Flora-Business-Website/admin/`
   - Login with your admin credentials

### What Happens Automatically

When you first visit the website:
1. The system will automatically create the `roseflora_db` database if it doesn't exist
2. It will create the required tables (`categories` and `bouquets`)
3. It will populate the database with sample data (categories and bouquets)
4. The frontend will display the bouquets and categories properly

### File Structure

```
Online-Flora-Business-Website/
├── public/
│   ├── index.php          # Main frontend page
│   └── images/            # Image files directory
├── admin/
│   ├── dashboard.php      # Admin dashboard
│   ├── bouquets.php       # Manage bouquets
│   ├── categories.php     # Manage categories
│   └── includes/
│       ├── db.php         # Database connection (fixed)
│       └── init_db.php    # Database initialization (new)
└── setup_database.sql     # Manual database setup (optional)
```

### Key Fixes Applied

1. **Database Connection**: Enhanced `admin/includes/db.php` to auto-create database
2. **Database Initialization**: Created `admin/includes/init_db.php` for automatic table creation
3. **Frontend Compatibility**: Updated `public/index.php` to handle column name variations
4. **Image Paths**: Fixed all image references to use correct paths
5. **Error Handling**: Added proper error handling and logging

The website should now work properly with the backend and frontend connecting correctly!