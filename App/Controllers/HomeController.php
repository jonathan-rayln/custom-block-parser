<?php

namespace CustomBlockParser\Controllers;

use CustomBlockParser\Http\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        return $this->view('index.html.twig');
    }
}