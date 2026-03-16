<?php

namespace Classes;

class Session
{
    public function __construct()
    {
        session_start();
    }
    //set session
    public function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    //get session
    public function get($key)
    {
        if (isset($_SESSION[$key]))
            return $_SESSION[$key];
    }

    //remove session
    public function remove($key)
    {
        unset($_SESSION[$key]);
    }
    //delete the whole session
    public function delete()
    {
        session_destroy();
    }
}
