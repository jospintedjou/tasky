# Tasky - Project Management System

A comprehensive Laravel-based project management system with role-based access control, task management, and API functionality.

## Features

- **Role-Based Access Control**: Admin, Manager, and User roles with specific permissions
- **Project Management**: Create, update, delete projects (Admin only)  
- **Task Management**: Create, assign, and track tasks with status updates
- **Comment System**: Add comments to tasks for better collaboration
- **RESTful API**: Complete API with authentication and authorization
- **Comprehensive Testing**: 49 tests covering all functionality

## Installation & Setup

### 1. Clone the Repository
```bash
git clone <repository-url>
cd tasky
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup
```bash
# Create and run migrations
php artisan migrate

# Seed the database with demo data
php artisan db:seed
```

### 5. Start Development Server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Demo Users

After seeding, you can login with these demo accounts:

### Admins
- **admin@tasky.com** / admin123
- **sarah.admin@tasky.com** / admin123  
- **michael.admin@tasky.com** / admin123

### Managers
- **emily.manager@tasky.com** / manager123
- **david.manager@tasky.com** / manager123
- **lisa.manager@tasky.com** / manager123

### Users
- **john.user@tasky.com** / user123
- **jane.user@tasky.com** / user123
- **alex.user@tasky.com** / user123
- **maria.user@tasky.com** / user123
- **chris.user@tasky.com** / user123

## API Documentation

### Authentication
All API endpoints require authentication using Laravel Sanctum.

#### Login
```http
POST /api/login
Content-Type: application/json

{
    "email": "admin@tasky.com",
    "password": "admin123"
}
```

#### Register
```http
POST /api/register
Content-Type: application/json

{
    "name": "New User",
    "email": "user@example.com", 
    "password": "password",
    "password_confirmation": "password"
}
```

#### Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

### Projects & Tasks

#### List Projects
```http
GET /api/projects
Authorization: Bearer {token}
```

#### Create Task (Manager only)
```http
POST /api/projects/{project_id}/tasks
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "New Task",
    "description": "Task description",
    "assigned_to": 1,
    "status": "pending",
    "due_date": "2025-12-31"
}
```

#### Add Comment to Task
```http
POST /api/tasks/{task_id}/comments
Authorization: Bearer {token}
Content-Type: application/json

{
    "content": "This is a comment on the task"
}
```

## Testing

Run the test suite:
```bash
# Run all tests
php artisan test

# Test Coverage: 49 tests with 191 assertions
```

## User Roles & Permissions

### Admin
- Create, update, delete projects
- Full system access

### Manager  
- Create, assign, and manage tasks
- Update any task

### User
- View assigned tasks
- Update own tasks
- Add comments

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
