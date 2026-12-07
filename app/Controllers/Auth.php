<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function register()
    {
        $name = $this->postString('name');
        $phone = $this->postString('number');
        $email = strtolower($this->postString('email'));
        $password = $this->postPassword();
        $errors = [];

        if ($name === '' || mb_strlen($name, 'UTF-8') > 100) {
            $errors[] = 'Enter a name with no more than 100 characters.';
        }

        $phoneDigits = preg_replace('/\D/', '', $phone);
        if (
            $phone === ''
            || strlen($phone) > 20
            || strlen($phoneDigits) < 7
            || preg_match('/^\+?[0-9][0-9().\s-]*$/', $phone) !== 1
        ) {
            $errors[] = 'Enter a valid phone number.';
        }

        if (
            $email === ''
            || mb_strlen($email, 'UTF-8') > 150
            || filter_var($email, FILTER_VALIDATE_EMAIL) === false
        ) {
            $errors[] = 'Enter a valid email address.';
        }

        if (mb_strlen($password, 'UTF-8') < 8 || strlen($password) > 72) {
            $errors[] = 'Password must be at least 8 characters and no more than 72 bytes.';
        }

        if ($errors !== []) {
            return $this->redirectWithErrors('register', $errors, [
                'name' => $name,
                'number' => $phone,
                'email' => $email,
            ]);
        }

        $db = db_connect();
        $existingUser = $db->table('users')
            ->select('id')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if ($existingUser !== null) {
            return $this->redirectWithErrors('register', ['An account with this email already exists.'], [
                'name' => $name,
                'number' => $phone,
                'email' => $email,
            ]);
        }

        $now = date('Y-m-d H:i:s');
        $inserted = $db->table('users')->insert([
            'name'       => $name,
            'number'     => $phone,
            'email'      => $email,
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'status'     => 1,
            'created_at' => $now,
        ]);

        if (!$inserted) {
            log_message('error', 'User registration failed while inserting a user record.');

            return $this->redirectWithErrors('register', ['Registration could not be completed. Please try again.'], [
                'name' => $name,
                'number' => $phone,
                'email' => $email,
            ]);
        }

        $this->startSession([
            'id'    => $db->insertID(),
            'name'  => $name,
            'email' => $email,
        ]);
        session()->setFlashdata('auth_form', 'success');
        session()->setFlashdata('auth_message', 'Your account has been created.');

        return redirect()->to(site_url('/'));
    }

    public function login()
    {
        $email = strtolower($this->postString('email'));
        $password = $this->postPassword();

        if (
            $email === ''
            || mb_strlen($email, 'UTF-8') > 150
            || filter_var($email, FILTER_VALIDATE_EMAIL) === false
            || $password === ''
        ) {
            return $this->redirectWithErrors('login', ['Invalid email or password.'], ['email' => $email]);
        }

        $user = db_connect()->table('users')
            ->select('id, name, email, password')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if ($user === null || !password_verify($password, $user['password'])) {
            return $this->redirectWithErrors('login', ['Invalid email or password.'], ['email' => $email]);
        }

        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $updated = db_connect()->table('users')
                ->where('id', $user['id'])
                ->update(['password' => password_hash($password, PASSWORD_DEFAULT)]);

            if (!$updated) {
                log_message('error', 'Password rehash failed for a successfully authenticated user.');
            }
        }

        $this->startSession($user);
        session()->setFlashdata('auth_form', 'success');
        session()->setFlashdata('auth_message', 'You are now logged in.');

        return redirect()->to(site_url('/'));
    }

    public function logout()
    {
        $session = session();
        $session->remove('auth_user');
        $session->regenerate(true);
        $session->setFlashdata('auth_form', 'success');
        $session->setFlashdata('auth_message', 'You have been logged out.');

        return redirect()->to(site_url('/'));
    }

    private function postString(string $key): string
    {
        $value = $this->request->getPost($key);

        return is_string($value) ? trim($value) : '';
    }

    private function postPassword(): string
    {
        $value = $this->request->getPost('password');

        return is_string($value) ? $value : '';
    }

    private function startSession(array $user): void
    {
        session()->regenerate(true);
        session()->set('auth_user', [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
        ]);
    }

    private function redirectWithErrors(string $form, array $errors, array $old): \CodeIgniter\HTTP\RedirectResponse
    {
        $session = session();
        $session->setFlashdata('auth_form', $form);
        $session->setFlashdata('auth_errors', $errors);
        $session->setFlashdata('auth_old', $old);

        return redirect()->to(site_url('/'));
    }
}
