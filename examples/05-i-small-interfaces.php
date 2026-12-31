<?php

// bad: a printer has to write an empty scan()
interface Machine
{
    public function print(): void;
    public function scan(): void;
    public function fax(): void;
}

// good
interface Printer { public function print(): void; }
interface Scanner { public function scan(): void; }

final class OfficeMachine implements Printer, Scanner { /* … */ }
