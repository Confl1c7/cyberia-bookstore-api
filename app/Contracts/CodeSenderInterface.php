<?php

namespace App\Contracts;

interface CodeSenderInterface
{
    public function send(string $contact, string $code): void;
}
