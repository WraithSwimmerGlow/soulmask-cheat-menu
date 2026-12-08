<?php
declare(strict_types=1);

final class Cfg_Soulmask
{
    public const BUILD = 'jduc-12b84a';
    private const SCORES = ["core" => 1, "utils" => 5, "misc" => 4];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// a3ra-b84a
