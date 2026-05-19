<?php

use App\Support\Fmt;
use Carbon\Carbon;
use Eris\Generator;

it('formats various numbers as Rupiah', function () {
    $this->forAll(
        Generator\oneOf(
            Generator\int(),
            Generator\float(),
        )
    )->then(function ($number) {
        $result = Fmt::rupiah($number);
        expect($result)
            ->toStartWith('Rp. ')
            ->toContain(',')
            ->toMatch('/^Rp\.\s\-?\d{1,3}(?:\.\d{3})*\,\d{2}$/');
    });
});

it('formats dates', function () {
    Carbon::setLocale('id');
    $this->forAll(
        Generator\choose(0, 365 * 100)
    )->then(function ($daysOffset) {
        $dateString = date('Y-m-d', strtotime("1970-01-01 +{$daysOffset} days"));

        $result = Fmt::tanggal($dateString);

        // Property 1: Returns a non-empty string
        test()->assertIsString($result);
        test()->assertNotEmpty($result);

        // Property 2: Contains day name in Indonesian
        $indonesianDays = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $containsDay = false;
        foreach ($indonesianDays as $day) {
            if (str_contains($result, $day)) {
                $containsDay = true;
                break;
            }
        }
        test()->assertTrue($containsDay, "Result should contain Indonesian day name: {$result}");

        // Property 3: Contains month name in Indonesian
        $indonesianMonths = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];
        $containsMonth = false;
        foreach ($indonesianMonths as $month) {
            if (str_contains($result, $month)) {
                $containsMonth = true;
                break;
            }
        }
        test()->assertTrue($containsMonth, "Result should contain Indonesian month name: {$result}");

        // Property 4: Contains 4-digit year
        test()->assertMatchesRegularExpression('/\d{4}/', $result);

        // Property 5: Follows the format "Day, Date Month Year"
        test()->assertMatchesRegularExpression(
            '/^[A-Za-z]+, \d{1,2} [A-Za-z]+ \d{4}$/',
            $result
        );
    });
});
