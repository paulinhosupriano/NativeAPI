<?php
namespace Controller;

class DashboardController
{
    public function index(array $data)
    {
        echo json_encode(['data' => true]);
    }
}
