<?php
declare(strict_types=1);

interface Records
{
    public function find(string $owner, ?int $id, string $query): array;
    public function delete(string $owner, int $id): void;
    public function save(string $owner, ?int $id, array $data): int;
}

final readonly class Collection
{
    public function __construct(private Records $records, private string $owner) {}

    public function read(?int $id, string $query): array
    {
        return $this->records->find($this->owner, $id, $query);
    }

    public function save(?int $id, array $input): int
    {
        $item = Movie::from($input);
        return $this->records->save($this->owner, $id, $item->fields);
    }

    public function delete(int $id): void
    {
        $this->records->delete($this->owner, $id);
    }
}
