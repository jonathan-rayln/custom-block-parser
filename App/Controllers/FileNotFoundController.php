<?php

namespace CustomBlockParser\Controllers;

use CustomBlockParser\Http\Response;

class FileNotFoundController extends Controller
{
    public function index(): Response
    {
        return $this->view(
            template: '404.html.twig',
            response: new Response(status: 400)
        );
    }
}