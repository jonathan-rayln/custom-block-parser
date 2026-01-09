<?php

namespace CustomBlockParser\Controllers;

use CustomBlockParser\Http\Response;
use CustomBlockParser\Templates\TwigFactory;

abstract class Controller
{
    public function view(string $template, array $parameters = [], ?Response $response = null): Response
    {
        $twig = (new TwigFactory(CB_PATH . '/templates'))->create();

        $content = $twig->render(ltrim($template, '/\\'), $parameters);

        $response ??= new Response();

        $response->setContent($content);

        return $response;
    }
}