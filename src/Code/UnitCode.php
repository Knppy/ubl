<?php

namespace Knppy\Ubl\Code;

/**
 * Common UN/ECE Recommendation 20 (and 21) unit codes.
 *
 * The full list has over 2,000 codes, so wherever a unit code is expected a plain string is accepted too.
 */
enum UnitCode: string
{
    case One = 'C62';
    case Piece = 'H87';
    case Each = 'EA';
    case Minute = 'MIN';
    case Hour = 'HUR';
    case Day = 'DAY';
    case Week = 'WEE';
    case Month = 'MON';
    case Year = 'ANN';
    case Metre = 'MTR';
    case Kilometre = 'KMT';
    case SquareMetre = 'MTK';
    case CubicMetre = 'MTQ';
    case Litre = 'LTR';
    case Gram = 'GRM';
    case Kilogram = 'KGM';
    case Tonne = 'TNE';
    case KilowattHour = 'KWH';
    case Box = 'XBX';
    case Package = 'XPK';
    case Pair = 'PR';
    case Set = 'SET';
    case LumpSum = 'LS';
}
