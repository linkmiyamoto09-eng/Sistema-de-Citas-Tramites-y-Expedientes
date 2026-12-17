<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoConsecutiveCharacters implements ValidationRule
{
    public function __construct(
        private readonly int $maxConsecutive = 4,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $password = (string) $value;
        $length = mb_strlen($password);

        if ($length < $this->maxConsecutive) {
            return;
        }

        $chars = preg_split('//u', mb_strtolower($password), -1, PREG_SPLIT_NO_EMPTY);
        if (! is_array($chars) || count($chars) < $this->maxConsecutive) {
            return;
        }

        $ascRun = 1;
        $descRun = 1;
        $sameRun = 1;

        for ($i = 1, $total = count($chars); $i < $total; $i++) {
            $prev = $chars[$i - 1];
            $curr = $chars[$i];

            $isAlnum = ctype_alnum($prev) && ctype_alnum($curr);
            if ($isAlnum && ((ctype_digit($prev) && ctype_digit($curr)) || (ctype_alpha($prev) && ctype_alpha($curr)))) {
                $diff = ord($curr) - ord($prev);
                $ascRun = ($diff === 1) ? $ascRun + 1 : 1;
                $descRun = ($diff === -1) ? $descRun + 1 : 1;
                $sameRun = ($diff === 0) ? $sameRun + 1 : 1;
            } else {
                $ascRun = 1;
                $descRun = 1;
                $sameRun = ($prev === $curr) ? $sameRun + 1 : 1;
            }

            if ($ascRun >= $this->maxConsecutive || $descRun >= $this->maxConsecutive) {
                $fail('La contraseña no puede contener 4 o más caracteres o números consecutivos (por ejemplo: 1234, 12345678 o abcd).');

                return;
            }

            if ($sameRun >= $this->maxConsecutive) {
                $fail('La contraseña no puede repetir el mismo carácter 4 o más veces seguidas.');

                return;
            }
        }
    }
}

