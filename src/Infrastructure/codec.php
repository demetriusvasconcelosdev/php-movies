<?php
declare(strict_types=1);
function encodeRecord(array $data): string { return json_encode($data, JSON_THROW_ON_ERROR); }
function decodeRecord(string $body): array { return json_decode($body, true, 512, JSON_THROW_ON_ERROR); }
