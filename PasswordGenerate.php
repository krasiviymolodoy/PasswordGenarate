<?php
require_once 'PasswordInterface.php';

class PasswordGenerate implements PasswordInterface
{
    private array $letterSmall;
    private array $letterBig;
    private array $numbers;
    private array $symbols;

    public function __construct()
    {
        $this->letterSmall = range('a', 'z');
        $this->letterBig = range('A', 'Z');
        $this->numbers = range('0', '9');
        $this->symbols = ['.', ',', '!', '#', '$', '%', '&', '*', '(', ')', '+', '-', '/', ';', '~', '<', '>'];
    }

    public function generate(int $length, int $count = 1, bool $lettersSmall = true, bool $lettersBig = true, bool $numbers = false, bool $symbols = false): array
    {
        if ($count < 1) {
            $count = 1;
        }
        if ($length < 1) {
            $length = 1;
        }

        $part = [];
        if ($lettersSmall) {
            $part = array_merge($part, $this->letterSmall);
        }
        if ($lettersBig) {
            $part = array_merge($part, $this->letterBig);
        }
        if ($numbers) {
            $part = array_merge($part, $this->numbers);
        }
        if ($symbols) {
            $part = array_merge($part, $this->symbols);
        }

        if (empty($part)) {
            return [];
        }

        $passwords = [];
        $maxIndex = count($part) - 1;

        for ($j = 0; $j < $count; $j++) {
            $password = '';
            for ($i = 0; $i < $length; $i++) {
                $password .= $part[random_int(0, $maxIndex)];
            }
            $passwords[] = $password;
        }
        return $passwords;
    }
}