<?php

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}