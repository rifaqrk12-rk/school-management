# 🏫 School Management System

A comprehensive **School Management System** built with **Laravel** and **Livewire** that helps manage classes, subjects, teachers, timetables, and students efficiently.

## 📸 Screenshots
(public/assets/screenshots/login.png)
(public/assets/screenshots/dashboard.png)
(public/assets/screenshots/classes.png)
(public/assets/screenshots/subjects.png)
(public/assets/screenshots/teachers.png)
(public/assets/screenshots/assign Subject and teacher to selected class.png)
(public/assets/screenshots/view Subject and teacher to selected class.png)
(public/assets/screenshots/add days.png)
(public/assets/screenshots/add periods.png)
(public/assets/screenshots/add generate timetable.png)
(public/assets/screenshots/view timetable.png)
(public/assets/screenshots/Add Student.png)
(public/assets/screenshots/view Student.png)

Testing login id;
admin@gmail.com
admin123
role=admin

## ✨ Features

### ✅ Completed Modules
- **Class Management** - Add/Edit/Delete classes with sections
- **Subject Management** - Manage subjects with unique codes
- **Teacher Management** - Teacher registration and profile
- **Class-Subject-Teacher Mapping** - Assign subjects to classes with teachers
- **Days & Periods Management** - Dynamic days and periods setup
- **Timetable Generation** - Create timetable with conflict checking
  - Subject-wise teacher assignment
  - Conflict detection (teacher double-booking)
  - Break period handling
- **Timetable View** - Read-only view with print option
- **Student Management** - Add/Edit/Delete students with class assignment
- **Student Listing** - Filter students by class with pagination

### 🚀 Upcoming Features
- Teacher Credentials
- Teacher view Class,timetable,Mark Attendence
- Attendance Management
- Exam & Results Module
- Reports Generation

## 🛠️ Technologies Used

- **Framework:** Laravel 12
- **Frontend:** Livewire 4.2, Bootstrap 5, Bootstrap Icons,JS
- **Database:** MySQL
- **Authentication:**  Custom
- **Version Control:** Git

## 📦 Installation


### Steps

1. **Clone the repository**
```bash
git clone https://github.com/yourusername/school-management.git
cd school-management
```

2. **Install dependencies**
```bash
composer install
create-project laravel/laravel .
composer require livewire/livewire
```


4. **Configure database**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=school_management
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=file
CACHE_STORE=file
```

5. **Run migrations and seeders**
```bash
php artisan migrate
php artisan db:seed --class=Userseeder
```

6. **Start the server**
```bash
php artisan serve
```

7. **Access the application**
```
http://localhost:8000
```

## 📁 Project Structure

```
school-management/
├── app/
│   |
│   ├── Models/              # Eloquent models
│   └── Http/Controllers/    # Controllers
    |__ Http/DashboardController
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/             # Seeders for days/periods
├── resources/
│   └── views/
│       └── livewire/        # Livewire views
└── routes/
    └── web.php              # Web routes
```

## 📊 Database Schema

### Main Tables
- `classes` - Class management
- `subjects` - Subject management
- `teachers` - Teacher information
- `class_subject_teachers` - Mapping table
- `days` - Week days
- `periods` - Class periods
- `timetables` - Timetable entries
- `students` - Student information

## 🎯 Key Features Explained

### Timetable Generation
- Dynamic days and periods
- Subject selection from mapped subjects
- Teacher selection filtered by subject
- Real-time conflict checking
- Break period handling
- Print-friendly view

### Student Management
- Class-wise student listing
- Pagination support
- Search and filter
- Export options



## 📝 License

This project is **open-sourced** .

## 👨‍💻 Author

**Your Name**
- GitHub: [@yrifaqrk12-rk](https://github.com/rifaqrk12-rk)
 

## 🙏 Acknowledgments

- Laravel community
- Livewire team
- Bootstrap team

## 📧 Contact

For any queries or suggestions:
-  Email:rifaqrk12@gmail.com
---

### ⭐ Don't forget to give a star if you like this project!