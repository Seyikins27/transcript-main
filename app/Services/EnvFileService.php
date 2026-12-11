<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use RuntimeException;

class EnvFileService
{
    public function __construct(protected ?string $envPath = null)
    {
        $this->envPath = $envPath ?: base_path('.env');
    }

    /**
     * Read non-comment key/value pairs from the .env file.
     *
     * @return array<string, string>
     */
    public function readAll(): array
    {
        if (! File::exists($this->envPath)) {
            return [];
        }

        $result = [];
        $lines = preg_split('/\r\n|\n|\r/', (string) File::get($this->envPath));

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || ! str_contains($trimmed, '=')) {
                continue;
            }

            [$key, $val] = explode('=', $trimmed, 2);
            $key = trim($key);
            if ($key === '') {
                continue;
            }

            $result[$key] = $this->unquoteValue(trim($val));
        }

        return $result;
    }

    /**
     * Safely update or append key/value pairs in the .env file.
     *
     * @param array<string, scalar|null> $values
     */
    public function setMany(array $values): void
    {
        if (! File::exists($this->envPath)) {
            $example = base_path('.env.example');
            if (File::exists($example)) {
                File::copy($example, $this->envPath);
            } else {
                File::put($this->envPath, '');
            }
        }

        if (! is_writable($this->envPath)) {
            throw new RuntimeException("Environment file [{$this->envPath}] is not writable.");
        }

        $content = (string) File::get($this->envPath);
        $lines = $content === '' ? [] : preg_split('/\r\n|\n|\r/', $content);
        $remaining = [];

        foreach ($values as $key => $value) {
            $cleanKey = preg_replace('/[^A-Z0-9_]/', '', strtoupper(trim((string) $key)));
            if ($cleanKey === '' || $cleanKey === 'APP_KEY') {
                continue;
            }
            $remaining[$cleanKey] = $value;
        }

        foreach ($lines as $idx => $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || ! str_contains($trimmed, '=')) {
                continue;
            }

            [$existingKey] = explode('=', $trimmed, 2);
            $existingKey = trim($existingKey);

            if (array_key_exists($existingKey, $remaining)) {
                $lines[$idx] = $existingKey . '=' . $this->formatValue($remaining[$existingKey]);
                unset($remaining[$existingKey]);
            }
        }

        foreach ($remaining as $key => $value) {
            $lines[] = $key . '=' . $this->formatValue($value);
        }

        File::put($this->envPath, implode(PHP_EOL, $lines) . PHP_EOL);
    }

    public static function isSensitiveKey(string $key): bool
    {
        $upper = strtoupper($key);

        foreach (['KEY', 'SECRET', 'PASSWORD', 'TOKEN', 'PASS'] as $needle) {
            if (str_contains($upper, $needle)) {
                return true;
            }
        }

        return false;
    }

    protected function formatValue(mixed $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if ($value === null || $value === '') {
            return '';
        }

        $str = (string) $value;
        if (preg_match('/[\s#"\'=$]/', $str)) {
            $escaped = str_replace(['\\', '"'], ['\\\\', '\\"'], $str);

            return "\"{$escaped}\"";
        }

        return $str;
    }

    protected function unquoteValue(string $value): string
    {
        if (strlen($value) >= 2 && ((str_starts_with($value, '"') && str_ends_with($value, '"')) || (str_starts_with($value, "'") && str_ends_with($value, "'")))) {
            return substr($value, 1, -1);
        }

        return $value;
    }
}
