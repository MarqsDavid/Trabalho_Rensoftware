<?php

class logaApp extends ControllerLogin
{
    public function maria()
    {
        echo $_POST['email'];
        echo $_POST['senha'];
    }
}