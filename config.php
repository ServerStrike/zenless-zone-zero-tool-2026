<?php
declare(strict_types=1);

final class Cfg_Zenless
{
    public const BUILD = '8uaf-a56050';
    private const SCORES = ["core" => 9, "utils" => 9, "misc" => 3];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// u6c9-9acf
