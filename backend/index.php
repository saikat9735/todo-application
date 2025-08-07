<?php
// Route API requests to simple-api.php
if (strpos($_SERVER['REQUEST_URI'], '/api/') === 0) {
    require_once 'simple-api.php';
    exit;
}

// For non-API requests, show a simple message
header('Content-Type: text/html');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Todo App Backend</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .container { max-width: 600px; margin: 0 auto; }
        .api-info { background: #f5f5f5; padding: 20px; border-radius: 8px; }
        .endpoint { background: #e8f4fd; padding: 10px; margin: 10px 0; border-left: 4px solid #2196F3; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✅ Todo App Backend is Running!</h1>
        <p>The backend API is successfully running on <strong>http://localhost:8000</strong></p>
        
        <div class="api-info">
            <h2>📡 Available API Endpoints:</h2>
            <div class="endpoint">
                <strong>GET /api/todos</strong> - Get all todos
            </div>
            <div class="endpoint">
                <strong>POST /api/todos</strong> - Create new todo
            </div>
            <div class="endpoint">
                <strong>PUT /api/todos/{id}</strong> - Update todo
            </div>
            <div class="endpoint">
                <strong>DELETE /api/todos/{id}</strong> - Delete todo
            </div>
            <div class="endpoint">
                <strong>PATCH /api/todos/{id}/toggle</strong> - Toggle completion
            </div>
        </div>
        
        <p>🎯 <strong>Frontend:</strong> <a href="http://localhost:3000" target="_blank">http://localhost:3000</a></p>
        <p>🔧 <strong>API Base URL:</strong> <a href="http://localhost:8000/api/todos" target="_blank">http://localhost:8000/api/todos</a></p>
    </div>
</body>
</html> 