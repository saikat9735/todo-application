# Todo App - React + Laravel Full Stack Application

A complete, full-stack todo application built with React frontend and Laravel backend.

## 🚀 Features

- **Full CRUD Operations**: Create, Read, Update, Delete todos
- **Toggle Completion**: Mark todos as complete/incomplete
- **Due Dates**: Set and track due dates for todos
- **Filtering**: Filter todos by All, Active, or Completed
- **Statistics**: View total, active, and completed todo counts
- **Modern UI**: Beautiful, responsive design with gradient backgrounds
- **Real-time Updates**: Instant UI updates when data changes
- **Error Handling**: Comprehensive error handling and loading states

## 🛠️ Technology Stack

### Frontend
- **React 18** - Modern React with hooks
- **CSS3** - Custom styling with gradients and animations
- **date-fns** - Date formatting and manipulation
- **Fetch API** - HTTP requests to backend

### Backend
- **Laravel 10** - PHP framework
- **SQLite** - Lightweight database (for development)
- **Eloquent ORM** - Database operations
- **RESTful API** - Clean API design
- **CORS** - Cross-origin resource sharing

## 📁 Project Structure

```
todo-app/
├── backend/                 # Laravel backend
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   └── TodoController.php
│   │   └── Models/
│   │       └── Todo.php
│   ├── database/
│   │   ├── migrations/
│   │   │   └── create_todos_table.php
│   │   └── seeders/
│   │       ├── DatabaseSeeder.php
│   │       └── TodoSeeder.php
│   ├── routes/
│   │   └── api.php
│   └── composer.json
├── frontend/               # React frontend
│   ├── public/
│   │   └── index.html
│   ├── src/
│   │   ├── components/
│   │   │   ├── TodoForm.js
│   │   │   ├── TodoList.js
│   │   │   └── TodoItem.js
│   │   ├── styles/
│   │   │   ├── index.css
│   │   │   ├── App.css
│   │   │   ├── TodoForm.css
│   │   │   ├── TodoList.css
│   │   │   └── TodoItem.css
│   │   ├── App.js
│   │   └── index.js
│   └── package.json
├── setup.bat              # Windows setup script
├── setup.ps1              # PowerShell setup script
└── README.md
```

## 🚀 Quick Start

### Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js 16 or higher
- npm or yarn

### Installation

1. **Clone or download the project files**
   ```bash
   # Navigate to the project directory
   cd todo-app
   ```

2. **Setup Backend (Laravel)**
   ```bash
   cd backend
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   php artisan serve
   ```

3. **Setup Frontend (React)**
   ```bash
   cd frontend
   npm install
   npm start
   ```

4. **Access the Application**
   - Frontend: http://localhost:3000
   - Backend API: http://localhost:8000

### Using Setup Scripts

**Windows Batch Script:**
```bash
setup.bat
```

**PowerShell Script:**
```powershell
.\setup.ps1
```

## 📡 API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/todos` | Get all todos |
| POST | `/api/todos` | Create a new todo |
| GET | `/api/todos/{id}` | Get a specific todo |
| PUT | `/api/todos/{id}` | Update a todo |
| DELETE | `/api/todos/{id}` | Delete a todo |
| PATCH | `/api/todos/{id}/toggle` | Toggle todo completion |

### Request/Response Examples

**Create Todo:**
```json
POST /api/todos
{
  "title": "Learn Laravel",
  "description": "Study Laravel framework",
  "due_date": "2024-01-15T10:00:00"
}
```

**Response:**
```json
{
  "id": 1,
  "title": "Learn Laravel",
  "description": "Study Laravel framework",
  "completed": false,
  "due_date": "2024-01-15T10:00:00",
  "created_at": "2024-01-01T00:00:00",
  "updated_at": "2024-01-01T00:00:00"
}
```

## 🎨 Features in Detail

### Frontend Features
- **Responsive Design**: Works on desktop, tablet, and mobile
- **Modern UI**: Gradient backgrounds, glassmorphism effects
- **Interactive Elements**: Hover effects, smooth transitions
- **Form Validation**: Client-side validation for todo creation
- **Real-time Updates**: Immediate UI feedback for all actions
- **Error Handling**: User-friendly error messages
- **Loading States**: Loading indicators during API calls

### Backend Features
- **RESTful API**: Clean, standard API design
- **Data Validation**: Server-side validation for all inputs
- **Database Seeding**: Sample data for testing
- **CORS Support**: Configured for frontend communication
- **Error Handling**: Proper HTTP status codes and error messages

## 🔧 Development

### Backend Development
```bash
cd backend
php artisan serve
```

### Frontend Development
```bash
cd frontend
npm start
```

### Database
```bash
# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Reset database
php artisan migrate:fresh --seed
```

## 🚀 Deployment

### Backend Deployment
1. Set up a web server (Apache/Nginx)
2. Configure environment variables
3. Run `composer install --optimize-autoloader --no-dev`
4. Set up database and run migrations

### Frontend Deployment
1. Build the application: `npm run build`
2. Deploy the `build` folder to your web server
3. Configure the API endpoint in production

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

## 🆘 Support

If you encounter any issues:
1. Check the console for error messages
2. Verify that both backend and frontend are running
3. Ensure the database is properly set up
4. Check that all dependencies are installed

---

**Happy Coding! 🎉** 