<?php

namespace App;

class Database
{
    private $sessionsFile = __DIR__ . '/../data/sessions.json';
    private $usersFile = __DIR__ . '/../data/users.json';
    private $ticketsFile = __DIR__ . '/../data/tickets.json';

    public function __construct()
    {
        $dataDir = __DIR__ . '/../data';
        if (!file_exists($dataDir)) {
            mkdir($dataDir, 0777, true);
        }

        // Initialize files if they don't exist
        if (!file_exists($this->usersFile)) {
            $this->saveUsers([
                [
                    'email' => 'demo@example.com',
                    'password' => password_hash('password', PASSWORD_DEFAULT),
                    'name' => 'Demo User'
                ]
            ]);
        }

        if (!file_exists($this->ticketsFile)) {
            file_put_contents($this->ticketsFile, json_encode([]));
        }

        if (!file_exists($this->sessionsFile)) {
            file_put_contents($this->sessionsFile, json_encode([]));
        }
    }

    // User methods
    public function getUsers()
    {
        return json_decode(file_get_contents($this->usersFile), true) ?: [];
    }

    public function saveUsers($users)
    {
        file_put_contents($this->usersFile, json_encode($users, JSON_PRETTY_PRINT));
    }

    public function findUserByEmail($email)
    {
        $users = $this->getUsers();
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                return $user;
            }
        }
        return null;
    }

    public function createUser($email, $password, $name)
    {
        $users = $this->getUsers();
        $users[] = [
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'name' => $name
        ];
        $this->saveUsers($users);
        return true;
    }

    // Ticket methods
    public function getTickets()
    {
        return json_decode(file_get_contents($this->ticketsFile), true) ?: [];
    }

    public function saveTickets($tickets)
    {
        file_put_contents($this->ticketsFile, json_encode($tickets, JSON_PRETTY_PRINT));
    }

    public function createTicket($data)
    {
        $tickets = $this->getTickets();
        $ticket = [
            'id' => time() . rand(1000, 9999),
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'status' => $data['status'],
            'priority' => $data['priority'] ?? 'medium',
            'createdAt' => date('Y-m-d H:i:s')
        ];
        $tickets[] = $ticket;
        $this->saveTickets($tickets);
        return $ticket;
    }

    public function updateTicket($id, $data)
    {
        $tickets = $this->getTickets();
        foreach ($tickets as $key => $ticket) {
            if ($ticket['id'] == $id) {
                $tickets[$key] = array_merge($ticket, $data);
                $this->saveTickets($tickets);
                return $tickets[$key];
            }
        }
        return null;
    }

    public function deleteTicket($id)
    {
        $tickets = $this->getTickets();
        $tickets = array_filter($tickets, function($ticket) use ($id) {
            return $ticket['id'] != $id;
        });
        $this->saveTickets(array_values($tickets));
        return true;
    }

    public function getTicketById($id)
    {
        $tickets = $this->getTickets();
        foreach ($tickets as $ticket) {
            if ($ticket['id'] == $id) {
                return $ticket;
            }
        }
        return null;
    }

    // Session methods
    public function createSession($email, $name)
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION['token'] = $token;
        $_SESSION['user'] = ['email' => $email, 'name' => $name];
        return $token;
    }

    public function isAuthenticated()
    {
        return isset($_SESSION['token']) && isset($_SESSION['user']);
    }

    public function getUser()
    {
        return $_SESSION['user'] ?? null;
    }

    public function logout()
    {
        session_destroy();
    }
}