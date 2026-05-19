<?php

namespace App;

use Illuminate\Database\QueryException;

trait GenLeadingNumber
{
    /**
     * Generates the leading number of a given model
     * and a given digit length.
     *
     * @param class-string<App\Models\Model> $model
     * @param int $digits
     */
    protected function leadingNumber($model, int $digits): string
    {
        try {
            $count = $model::query()
                ->whereMonth('created_at', now())
                ->count();
        } catch (QueryException $e) {
            $count = 0;
        }

        if ($count > ((10 ** $digits) - 1)) {
            throw new \OverflowException(
                "Too many records for leading number: $count records"
            );
        }

        $count = (string)$count;
        while (strlen($count) < $digits) {
            $count = '0' . $count;
        }

        return $count;
    }
}
