<?php

namespace Src\Controllers;

use ORM;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class ApartmentController extends Controller
{
    public function index(RequestInterface $request, ResponseInterface $response)
    {
        $apartments = \ORM::forTable('apartments')
            ->select('apartments.*')
            ->select('builds.name', 'build_name')
            ->join('builds', 'builds.id = apartments.build_id')
            ->findMany();

        return $this->renderer->render($response, 'apartments.php', [
            'apartments' => $apartments
        ]);
    }
    public function filter(RequestInterface $request, ResponseInterface $response)
    {
        $getParams = $request->getQueryParams();

        $query = \ORM::forTable('apartments')
            ->select('apartments.*')
            ->select('builds.name', 'build_name')
            ->join('builds', 'builds.id = apartments.build_id');

        if (!empty($getParams['building'])) {
            $query->where('builds.name', 'LIKE', '%' . $getParams['building'] . '%');
        }

        if (!empty($getParams['rooms'])) {
            $query->where('apartments.rooms', $getParams['rooms']);
        }

        if (!empty($getParams['floor'])) {
            $query->where('apartments.floor', $getParams['floor']);
        }

        if (!empty($getParams['price'])) {
            $query->where('apartments.price', '<=', $getParams['price']);
        }

        $apartments = $query->findMany();

        return $this->renderer->render($response, 'apartments.php', [
            'apartments' => $apartments,
            'params' => $getParams
        ]);
    }
}
