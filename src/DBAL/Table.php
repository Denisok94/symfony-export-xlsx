<?php

namespace Denisok94\SymfonyExportXlsxBundle\DBAL;

use PHPOffice\PhpSpreadsheet\Cell\Coordinate;

/**
 * ```php
 * use Denisok94\SymfonyExportXlsxBundle\DBAL\Table as T;
 * $value = $worksheet->getCell([T::A, 1])->getValue(); // A:1
 * Table::getLetter(27); // AA
 * Table::getIndex('AA'); // 27
 * ```
 */
class Table
{
    public const A = 1;
    public const B = 2;
    public const C = 3;
    public const D = 4;
    public const E = 5;
    public const F = 6;
    public const G = 7;
    public const H = 8;
    public const I = 9;
    public const J = 10;
    public const K = 11;
    public const L = 12;
    public const M = 13;
    public const N = 14;
    public const O = 15;
    public const P = 16;
    public const Q = 17;
    public const R = 18;
    public const S = 19;
    public const T = 20;
    public const U = 21;
    public const V = 22;
    public const W = 23;
    public const X = 24;
    public const Y = 25;
    public const Z = 26;

    /**
     * Summary of getLetter
     * ```php
     * Table::getLetter(27); // AA
     * ```
     * @param int $index
     * @return string
     * 
     */
    public static function getLetter(int $index): string
    {
        return Coordinate::stringFromColumnIndex($index);
    }

    /**
     * Summary of getIndex
     * ```php
     * Table::getIndex('AA'); // 27
     * ```
     * @param string $name
     * @return int
     * 
     */
    public static function getIndex(string $name): int
    {
        return Coordinate::columnIndexFromString($name);
    }
}
