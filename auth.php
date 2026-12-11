<?php
declare(strict_types=1);

final class Cfg_Zenless
{
    public const BUILD = '8uaf-a56050';
    private const SCORES = ["core" => 7, "utils" => 3, "misc" => 4];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// xr6g-d05b
