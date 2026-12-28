<?php
// Name: Edem Wynn Ankora | Student ID: 22461432 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}