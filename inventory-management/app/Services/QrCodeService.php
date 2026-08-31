<?php

namespace App\Services;

use App\Models\QrCode;
use Illuminate\Support\Str;

/**
 * Generates batches of pre-printed QR identities and persists them.
 *
 * Every code and token is guaranteed unique, so a generated batch can never
 * collide with codes stored in earlier batches.
 */
class QrCodeService
{
    /**
     * Generate a batch of unique QR identities.
     *
     * @return int number of QR codes created
     */
    public function generate(int $count = 500, string $prefix = 'QR'): int
    {
        $count = min(max($count, 1), 500);
        $prefix = trim(Str::upper(rtrim($prefix, '-')));

        if ($prefix === '') {
            $prefix = 'QR';
        }

        $existingCodes = array_values(array_map('strval', QrCode::query()->pluck('code')->all()));
        $existingTokens = array_values(array_map('strval', QrCode::query()->pluck('token')->all()));

        $usedCodes = array_flip($existingCodes);
        $usedTokens = array_flip($existingTokens);

        $nextNumber = $this->nextNumber($prefix, $existingCodes);

        $rows = [];

        while (count($rows) < $count) {
            $number = $nextNumber++;
            $code = $prefix.'-'.str_pad((string) $number, 6, '0', STR_PAD_LEFT);

            if (isset($usedCodes[$code])) {
                continue;
            }

            $token = $this->uniqueToken($usedTokens);
            $usedCodes[$code] = true;

            $rows[] = [
                'code' => $code,
                'token' => $token,
                'status' => QrCode::STATUS_UNUSED,
                'product_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        QrCode::query()->insert($rows);

        return count($rows);
    }

    /**
     * Determine the next sequential number for codes with the given prefix.
     *
     * @param  list<string>  $existingCodes
     */
    protected function nextNumber(string $prefix, array $existingCodes): int
    {
        $next = 1;

        foreach ($existingCodes as $code) {
            if (! preg_match('/^'.preg_quote($prefix, '/').'-(\d+)$/', $code, $matches)) {
                continue;
            }

            $next = max($next, (int) $matches[1] + 1);
        }

        return $next;
    }

    /**
     * Create the next unused random token.
     *
     * @param  array<string, mixed>  $usedTokens
     */
    protected function uniqueToken(array &$usedTokens): string
    {
        do {
            $token = Str::random(32);
        } while (isset($usedTokens[$token]));

        $usedTokens[$token] = true;

        return $token;
    }
}
