<?php
declare(strict_types=1);

final readonly class Movie
{
    private function __construct(public array $fields) {}

    public static function from(array $input): self
    {
        $data=[];
        foreach (explode(' ','title director year rating') as $key) {
            if (!isset($input[$key]) || !is_scalar($input[$key]) || trim((string)$input[$key])==='') throw new InvalidArgumentException($key);
            $data[$key]=trim((string)$input[$key]);
        }
        if (!ctype_digit($data['year']) || !is_numeric($data['rating']) || $data['rating']<0 || $data['rating']>10) throw new InvalidArgumentException('Invalid data');
        return new self($data);
    }
}
