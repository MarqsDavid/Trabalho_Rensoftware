<?php

class AsyncHelper
{
    public static function Exec($function)
    {
        self::Start();

        $function();

        self::Finish();
    }

    public static function Start()
    {
        ob_start();
        echo "Async process start";

        session_write_close();
        ignore_user_abort(1);
        set_time_limit(0);

        self::Finish();
        ob_start();
    }

    public static function Finish()
    {
        self::Headers();
        ob_end_flush();
        ob_flush();
        flush();
    }

    private static function Headers()
    {
        header("Content-Encoding: none");
        header("Connection: close");
        header("Content-Length: " . ob_get_length());
    }
}
