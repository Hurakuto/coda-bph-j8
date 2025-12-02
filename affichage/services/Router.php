<?php
class Router
{
    public function handleRequest(array $get): void
    {
        $blog_controller = new BlogController;

        if (empty($get) || !isset($get['path'])) {
            $blog_controller->index();
        } else {
            $segments = explode('/', $get['path']);

            if ($segments[0] === 'article') {
                $blog_controller->article($segments[1]);
            } else {
                $blog_controller->notFound();
            }
        }
    }
}