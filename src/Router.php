<?php

namespace App;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class Router
{
    private $twig;
    private $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
        
        $loader = new FilesystemLoader(__DIR__ . '/../templates');
        $this->twig = new Environment($loader, [
            'cache' => false,
            'debug' => true
        ]);
    }

    public function handleRequest($uri, $method)
    {
        // Remove trailing slash
        $uri = rtrim($uri, '/');
        if (empty($uri)) {
            $uri = '/';
        }

        // Route handling
        switch ($uri) {
            case '/':
                $this->landing();
                break;
            case '/login':
                $this->login($method);
                break;
            case '/signup':
                $this->signup($method);
                break;
            case '/logout':
                $this->logout();
                break;
            case '/dashboard':
                $this->dashboard();
                break;
            case '/tickets':
                $this->tickets($method);
                break;
            case (preg_match('/^\/tickets\/(\d+)\/edit$/', $uri, $matches) ? true : false):
                $this->editTicket($matches[1], $method);
                break;
            case (preg_match('/^\/tickets\/(\d+)\/delete$/', $uri, $matches) ? true : false):
                $this->deleteTicket($matches[1]);
                break;
            default:
                $this->notFound();
        }
    }

    private function landing()
    {
        echo $this->twig->render('landing.twig');
    }

    private function login($method)
    {
        if ($method === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = $this->db->findUserByEmail($email);
            
            if ($user && password_verify($password, $user['password'])) {
                $this->db->createSession($user['email'], $user['name']);
                $_SESSION['toast'] = ['message' => 'Login successful!', 'type' => 'success'];
                header('Location: /dashboard');
                exit;
            } else {
                $_SESSION['toast'] = ['message' => 'Invalid credentials', 'type' => 'error'];
            }
        }

        $toast = $_SESSION['toast'] ?? null;
        unset($_SESSION['toast']);
        
        echo $this->twig->render('auth.twig', [
            'isLogin' => true,
            'toast' => $toast
        ]);
    }

    private function signup($method)
    {
        if ($method === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $name = $_POST['name'] ?? '';

            // Validation
            $errors = [];
            if (empty($email)) {
                $errors['email'] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Email is invalid';
            }
            if (empty($password)) {
                $errors['password'] = 'Password is required';
            } elseif (strlen($password) < 6) {
                $errors['password'] = 'Password must be at least 6 characters';
            }
            if (empty($name)) {
                $errors['name'] = 'Name is required';
            }

            if (empty($errors)) {
                if ($this->db->findUserByEmail($email)) {
                    $_SESSION['toast'] = ['message' => 'Email already exists', 'type' => 'error'];
                } else {
                    $this->db->createUser($email, $password, $name);
                    $_SESSION['toast'] = ['message' => 'Account created! Please login.', 'type' => 'success'];
                    header('Location: /login');
                    exit;
                }
            }

            $toast = $_SESSION['toast'] ?? null;
            unset($_SESSION['toast']);

            echo $this->twig->render('auth.twig', [
                'isLogin' => false,
                'errors' => $errors,
                'toast' => $toast,
                'old' => $_POST
            ]);
            return;
        }

        echo $this->twig->render('auth.twig', ['isLogin' => false]);
    }

    private function logout()
    {
        $this->db->logout();
        header('Location: /');
        exit;
    }

    private function dashboard()
    {
        if (!$this->db->isAuthenticated()) {
            $_SESSION['toast'] = ['message' => 'Please login to access this page', 'type' => 'error'];
            header('Location: /login');
            exit;
        }

        $tickets = $this->db->getTickets();
        $stats = [
            'total' => count($tickets),
            'open' => count(array_filter($tickets, fn($t) => $t['status'] === 'open')),
            'inProgress' => count(array_filter($tickets, fn($t) => $t['status'] === 'in_progress')),
            'closed' => count(array_filter($tickets, fn($t) => $t['status'] === 'closed'))
        ];

        $toast = $_SESSION['toast'] ?? null;
        unset($_SESSION['toast']);

        echo $this->twig->render('dashboard.twig', [
            'user' => $this->db->getUser(),
            'stats' => $stats,
            'toast' => $toast
        ]);
    }

    private function tickets($method)
    {
        if (!$this->db->isAuthenticated()) {
            $_SESSION['toast'] = ['message' => 'Please login to access this page', 'type' => 'error'];
            header('Location: /login');
            exit;
        }

        if ($method === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $status = $_POST['status'] ?? 'open';
            $priority = $_POST['priority'] ?? 'medium';

            // Validation
            $errors = [];
            if (empty(trim($title))) {
                $errors['title'] = 'Title is required';
            }
            if (empty($status)) {
                $errors['status'] = 'Status is required';
            }
            if (!in_array($status, ['open', 'in_progress', 'closed'])) {
                $errors['status'] = 'Status must be open, in_progress, or closed';
            }

            if (empty($errors)) {
                $this->db->createTicket([
                    'title' => $title,
                    'description' => $description,
                    'status' => $status,
                    'priority' => $priority
                ]);
                $_SESSION['toast'] = ['message' => 'Ticket created successfully', 'type' => 'success'];
                header('Location: /tickets');
                exit;
            }

            $toast = $_SESSION['toast'] ?? null;
            unset($_SESSION['toast']);

            echo $this->twig->render('tickets.twig', [
                'user' => $this->db->getUser(),
                'tickets' => $this->db->getTickets(),
                'errors' => $errors,
                'toast' => $toast,
                'old' => $_POST
            ]);
            return;
        }

        $toast = $_SESSION['toast'] ?? null;
        unset($_SESSION['toast']);

        echo $this->twig->render('tickets.twig', [
            'user' => $this->db->getUser(),
            'tickets' => $this->db->getTickets(),
            'toast' => $toast
        ]);
    }

    private function editTicket($id, $method)
    {
        if (!$this->db->isAuthenticated()) {
            header('Location: /login');
            exit;
        }

        if ($method === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $status = $_POST['status'] ?? 'open';
            $priority = $_POST['priority'] ?? 'medium';

            $this->db->updateTicket($id, [
                'title' => $title,
                'description' => $description,
                'status' => $status,
                'priority' => $priority
            ]);

            $_SESSION['toast'] = ['message' => 'Ticket updated successfully', 'type' => 'success'];
            header('Location: /tickets');
            exit;
        }

        $ticket = $this->db->getTicketById($id);
        echo $this->twig->render('tickets.twig', [
            'user' => $this->db->getUser(),
            'tickets' => $this->db->getTickets(),
            'editingTicket' => $ticket
        ]);
    }

    private function deleteTicket($id)
    {
        if (!$this->db->isAuthenticated()) {
            header('Location: /login');
            exit;
        }

        $this->db->deleteTicket($id);
        $_SESSION['toast'] = ['message' => 'Ticket deleted successfully', 'type' => 'success'];
        header('Location: /tickets');
        exit;
    }

    private function notFound()
    {
        http_response_code(404);
        echo '<h1>404 - Page Not Found</h1>';
    }
}