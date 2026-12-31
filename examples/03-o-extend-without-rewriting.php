<?php

// bad: each new export means editing this method
public function export(string $type): string
{
    if ($type === 'csv') { /* … */ }
    if ($type === 'json') { /* … */ }
}

// good: each new export means a new class
interface Exporter
{
    public function supports(string $type): bool;
    public function export(array $rows): string;
}
