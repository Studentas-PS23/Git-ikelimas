<?php
declare(strict_types=1);

class PrintableResults
{
    private string $newLine = PHP_EOL;
    protected array $results = [];
    protected int $number = 1;

    public function setNewLine(string $newLine): void
    {
        $this->newLine = $newLine;
    }

    public function printOut(): void
    {
        $n = $this->newLine;
        echo 'Įvestas skaičius: ' . $this->number . $n;

        foreach ($this->results as $index => $value) {
            $i = $index + 1;
            echo "  $i) $value{$n}";
        }

        echo 'Iteracijų skaičius: ' . count($this->results) . $n;

        if (count($this->results) > 0) {
            echo 'Maksimali pasiekta reikšmė: ' . max($this->results) . $n;
        }
    }
}

/**
 * Interfeisas (reikalavimas: "su interfeisu")
 */
interface CollatzProgram
{
    public function setNumber(int $number): void;
    public function getNumber(): int;

    public function calculate(): void;

    public function getResults(): array;
    public function getIterations(): int;
    public function getMaxValue(): int;
}

final class CollatzConjecture extends PrintableResults implements CollatzProgram
{
    // Konstantos (reikalavimas: panaudoti bent vieną konstantą)
    public const MULTIPLIER = 3;
    public const INCREMENT  = 1;
    public const STOP_VALUE = 1;

    public function __construct(int $number)
    {
        $this->setNumber($number);
    }

    public function setNumber(int $number): void
    {
        $this->results = [];
        $this->number = max(1, $number);
    }

    public function getNumber(): int
    {
        return $this->number;
    }

    public function calculate(): void
    {
        $num = $this->number;

        while ($num !== self::STOP_VALUE) {
            if ($num % 2 === 0) {
                $num = intdiv($num, 2);
            } else {
                $num = self::MULTIPLIER * $num + self::INCREMENT;
            }
            $this->results[] = $num;
        }
    }

    public function getResults(): array
    {
        return $this->results;
    }

    public function getIterations(): int
    {
        return count($this->results);
    }

    public function getMaxValue(): int
    {
        if (count($this->results) === 0) {
            return $this->number;
        }
        return (int)max($this->results);
    }
}