<?php

class Users extends BaseController
{
    public function register()
    {
        $data = Flight::request()->data->getData();
        $data = array_map('trim', $data);

        // Validate input data
        if (!Validator::validate($data, ['name', 'email', 'password', 'date_of_birth'])) {
            Flight::json(['error' => 'Invalid input'], 400);
            return;
        }

        $user = $this->findUserByEmail($data['email']);
        if ($user) {
            Flight::json(['error' => 'User already exists'], 400);
            return;
        }

        // save user data
        if (!$this->save(
            'INSERT INTO users (name, email, date_of_birth, password) VALUES (:name, :email, :dob, :password)',
            [
                ':name' => $data['name'],
                ':email' => $data['email'],
                ':dob' => $data['date_of_birth'],
                ':password' => password_hash($data['password'], PASSWORD_DEFAULT)
            ]
        )) {
            Flight::json(['error' => 'Invalid input'], 400);
            return;
        }

        // authenticate user
        $user = $this->findUserByEmail($data['email']);
        $session = Flight::session();
        $session->set('id', $user['id']);
        $session->set('name', $user['name']);
        $session->set('email', $user['email']);
        $session->set('date_of_birth', $user['date_of_birth']);

        $data['password'] = '********'; // Hide password
        Flight::json($data, 201);
    }

    public function login()
    {
        $session = Flight::session();
        if ($session->get('id')) {
            Flight::json([
                'message' => 'User is logged in!',
                'user_id' => $session->get('id')
            ]);
            return;
        }

        $data = Flight::request()->data->getData();
        $data = array_map('trim', $data);

        // Check user credentials
        $user = $this->findUserByEmail($data['email']);

        if (!$user || !password_verify($data['password'], $user['password'])) {
            Flight::json(['error' => 'Invalid email or password'], 401);
            return;
        }

        // Authenticate user
        $session = Flight::session();
        $session->set('id', $user['id']);
        $session->set('name', $user['name']);
        $session->set('email', $user['email']);
        $session->set('date_of_birth', $user['date_of_birth']);

        $user['password'] = '********'; // Hide password
        Flight::json($user);
    }

    //logout
    public function logout()
    {
        $session = Flight::session();
        $session->clear();
        Flight::json(['message' => 'User logged out successfully']);
    }

    // Show a single user
    public function show()
    {
        $session = Flight::session();
        if (!$session->get('id')) {
            Flight::json(['error' => 'Unauthorized'], 401);
            return;
        }

        $user = $this->findUserById($session->get('id'));
        $user['password'] = '********'; // Hide password

        if ($user) {
            Flight::json($user);
        } else {
            Flight::json(['error' => 'User not found'], 404);
        }
    }

    // Update an existing user
    public function update()
    {
        $session = Flight::session();
        if (!$session->get('id')) {
            Flight::json(['error' => 'Unauthorized'], 401);
            return;
        }

        $user = $this->findUserById($session->get('id'));
        if (!$user) {
            Flight::json(['error' => 'User not found'], 404);
            return;
        }

        $data = Flight::request()->data->getData();
        $data = array_map('trim', $data);

        // Validate input data
        if (!Validator::validate($data, ['name', 'email', 'password', 'date_of_birth'])) {
            Flight::json(['error' => 'Invalid input'], 400);
            return;
        }

        // save user data
        if (!$this->save(
            'UPDATE users SET name = :name, email = :email, date_of_birth = :dob, password = :password WHERE id = :id',
            [
                ':name' => $data['name'],
                ':email' => $data['email'],
                ':dob' => $data['date_of_birth'],
                ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
                ':id' => $user['id']
            ]
        )) {
            Flight::json(['error' => 'Invalid input'], 400);
            return;
        }

        $data['password'] = '********'; // Hide password
        Flight::json($data);
    }
}
