<?php

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Src\Controllers\Controller;

class HomeController extends Controller
{
    public function index(RequestInterface $request, ResponseInterface $response)
    {
        $residents = ORM::forTable('residents')->findOne();
        return $this->renderer->render($response, 'index.php', [
            'residents' => $residents
        ]);
    }
}