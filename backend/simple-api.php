<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Simple JSON file database
$dbFile = 'database/todos.json';
$dbDir = dirname($dbFile);

if (!is_dir($dbDir)) {
    mkdir($dbDir, 0777, true);
}

// Initialize database if it doesn't exist
if (!file_exists($dbFile)) {
    $initialData = [
        [
            'id' => 1,
            'title' => 'Learn Laravel',
            'description' => 'Study Laravel framework basics',
            'completed' => false,
            'due_date' => '2024-01-15T10:00:00',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ],
        [
            'id' => 2,
            'title' => 'Build React App',
            'description' => 'Create a modern React application',
            'completed' => true,
            'due_date' => '2024-01-10T14:00:00',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ],
        [
            'id' => 3,
            'title' => 'Deploy to Production',
            'description' => 'Deploy the todo app to production',
            'completed' => false,
            'due_date' => '2024-01-20T16:00:00',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]
    ];
    file_put_contents($dbFile, json_encode($initialData, JSON_PRETTY_PRINT));
}

function readTodos() {
    global $dbFile;
    $data = file_get_contents($dbFile);
    return json_decode($data, true) ?: [];
}

function writeTodos($todos) {
    global $dbFile;
    file_put_contents($dbFile, json_encode($todos, JSON_PRETTY_PRINT));
}

function getNextId($todos) {
    if (empty($todos)) return 1;
    $maxId = max(array_column($todos, 'id'));
    return $maxId + 1;
}

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/api', '', $path);

// Get request body
$input = json_decode(file_get_contents('php://input'), true);

try {
    switch ($method) {
        case 'GET':
            if ($path === '/todos' || $path === '/todos/') {
                $todos = readTodos();
                echo json_encode($todos);
            } elseif (preg_match('/^\/todos\/(\d+)$/', $path, $matches)) {
                $id = (int)$matches[1];
                $todos = readTodos();
                $todo = null;
                foreach ($todos as $t) {
                    if ($t['id'] === $id) {
                        $todo = $t;
                        break;
                    }
                }
                if ($todo) {
                    echo json_encode($todo);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Todo not found']);
                }
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Not found']);
            }
            break;

        case 'POST':
            if ($path === '/todos' || $path === '/todos/') {
                if (!isset($input['title'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Title is required']);
                    break;
                }

                $todos = readTodos();
                $newTodo = [
                    'id' => getNextId($todos),
                    'title' => $input['title'],
                    'description' => $input['description'] ?? '',
                    'completed' => false,
                    'due_date' => $input['due_date'] ?? null,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                array_unshift($todos, $newTodo);
                writeTodos($todos);
                echo json_encode($newTodo);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Not found']);
            }
            break;

        case 'PUT':
            if (preg_match('/^\/todos\/(\d+)$/', $path, $matches)) {
                $id = (int)$matches[1];
                
                if (!isset($input['title'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Title is required']);
                    break;
                }

                $todos = readTodos();
                $todoIndex = -1;
                foreach ($todos as $index => $todo) {
                    if ($todo['id'] === $id) {
                        $todoIndex = $index;
                        break;
                    }
                }

                if ($todoIndex !== -1) {
                    $todos[$todoIndex]['title'] = $input['title'];
                    $todos[$todoIndex]['description'] = $input['description'] ?? '';
                    $todos[$todoIndex]['due_date'] = $input['due_date'] ?? null;
                    $todos[$todoIndex]['updated_at'] = date('Y-m-d H:i:s');
                    
                    writeTodos($todos);
                    echo json_encode($todos[$todoIndex]);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Todo not found']);
                }
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Not found']);
            }
            break;

        case 'PATCH':
            if (preg_match('/^\/todos\/(\d+)\/toggle$/', $path, $matches)) {
                $id = (int)$matches[1];
                
                $todos = readTodos();
                $todoIndex = -1;
                foreach ($todos as $index => $todo) {
                    if ($todo['id'] === $id) {
                        $todoIndex = $index;
                        break;
                    }
                }

                if ($todoIndex !== -1) {
                    $todos[$todoIndex]['completed'] = !$todos[$todoIndex]['completed'];
                    $todos[$todoIndex]['updated_at'] = date('Y-m-d H:i:s');
                    
                    writeTodos($todos);
                    echo json_encode($todos[$todoIndex]);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Todo not found']);
                }
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Not found']);
            }
            break;

        case 'DELETE':
            if (preg_match('/^\/todos\/(\d+)$/', $path, $matches)) {
                $id = (int)$matches[1];
                
                $todos = readTodos();
                $todoIndex = -1;
                foreach ($todos as $index => $todo) {
                    if ($todo['id'] === $id) {
                        $todoIndex = $index;
                        break;
                    }
                }

                if ($todoIndex !== -1) {
                    array_splice($todos, $todoIndex, 1);
                    writeTodos($todos);
                    echo json_encode(['message' => 'Todo deleted successfully']);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Todo not found']);
                }
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Not found']);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error: ' . $e->getMessage()]);
}
?> 