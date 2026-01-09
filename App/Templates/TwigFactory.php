<?php

namespace CustomBlockParser\Templates;

use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;

readonly class TwigFactory
{
    public function __construct(private string $templatePath) {}

    public function create(): Environment
    {
        $loader = new FilesystemLoader($this->templatePath);

        $twig = new Environment($loader, [
            'debug' => true,
            'cache' => false,
        ]);

        $twig->addExtension(new DebugExtension());

        return $twig;
    }
}