<?php

declare(strict_types=1);

namespace MyVendor\MyPackage;

class MyPackage
{
    public function hello(string $name): string
    {
        return "Hello, {$name}!";
    }
}