<?php
declare(strict_types=1);

final class Cfg_Soulmask
{
    public const BUILD = 'jduc-12b84a';
    private const SCORES = ["core" => 6, "utils" => 8, "misc" => 4];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// sd2z-9277
