<?php

class Router
{
    public function handleRequest(): void
    {
        if (!empty($_GET)) {
            $n = new AuthController;
            $n->notFound();
        } else {
            $n = new AuthController;
            $n->login();
        }
    }
}