<?php

namespace App\Services;

use App\Models\Client;
use Illuminate\Support\Collection;

/**
 * Finds possible duplicate beneficiary records using birthdate and normalized name tokens.
 * Matches are never merged automatically; the caller decides whether to reuse a record
 * or refer the case to authorized PSWDO personnel.
 */
class BeneficiaryIdentityMatcher
{
    public static function findPossibleMatch(string $fullName, string $birthdate): ?Client
    {
        $target = self::normalize($fullName);
        if ($target === '') return null;

        return Client::query()->whereDate('birthdate', $birthdate)->get()
            ->first(fn (Client $client) => self::normalize($client->full_name) === $target);
    }

    private static function normalize(string $name): string
    {
        $tokens = preg_split('/[^\pL\pN]+/u', mb_strtolower(trim($name)), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        sort($tokens, SORT_STRING);
        return implode(' ', $tokens);
    }
}
