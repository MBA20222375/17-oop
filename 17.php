<?php

class Session
{
    public static function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function check($key)
    {
        return isset($_SESSION[$key]);
    }

    public static function remove($key)
    {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public static function removeAll()
    {
        session_unset();
        session_destroy();
    }

    public static function getAll()
    {
        return $_SESSION;
    }

    public static function flash($key, $value = null)
    {
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
        }
        else {
            if (isset($_SESSION['_flash'][$key])) {
                $flash = $_SESSION['_flash'][$key];
                unset($_SESSION['_flash'][$key]);
                return $flash;
            }
        }
        return null;
    }
}



session_start();
Session::set('name', 'Ahmed');

echo Session::get('name');
echo "<br>";

if (Session::check('name')) {
    echo 'Session exists';
}

echo "<br>";


Session::remove('name');
Session::removeAll();

print_r(Session::getAll());
echo "<br>";
Session::flash('message', 'This is a flash message.');
echo Session::flash('message');
echo "<br>";
echo Session::flash('message');
echo "<br>";

