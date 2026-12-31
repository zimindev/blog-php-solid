<?php

class ReadOnlyFile extends File
{
    public function write(string $text): void
    {
        throw new LogicException('Not allowed');       // a surprise
    }
}
