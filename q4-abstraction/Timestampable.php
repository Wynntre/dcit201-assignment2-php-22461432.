<?php
// Name: Edem Wynn Ankora | Student ID: 22461432 | Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}