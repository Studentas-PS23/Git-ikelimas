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
 * Abstrakti klasė (reikalavimas: "su abstrakčia klase")
 * - calculate() yra PILNAI REALIZUOTAS metodas abstrakčioje klasėje
 * - nextValue() ir shouldStop() yra abstraktūs
 */
abstract class AbstractCollatz extends PrintableResults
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

    // PILNAI REALIZUOTAS METODAS (pagal užduotį)
    public function calculate(): void
    {
        $num = $this->number;

        while (!$this->shouldStop($num)) {
            $num = $this->nextValue($num);
            $this->results[] = $num;
        }
    }

    abstract protected function nextValue(int $n): int;
    abstract protected function shouldStop(int $n): bool;
}

final class CollatzConjecture extends AbstractCollatz
{
    protected function shouldStop(int $n): bool
    {
        return $n === self::STOP_VALUE;
    }

    protected function nextValue(int $n): int
    {
        if ($n % 2 === 0) {
            return intdiv($n, 2);
        }
        return self::MULTIPLIER * $n + self::INCREMENT;
    }
}