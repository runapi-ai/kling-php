<?php

declare(strict_types=1);

namespace RunApi\Kling\Models;

use RunApi\Core\Models\TaskResponse;
use RunApi\Core\Support\Payload;

/**
 * Async image task response with lifecycle status and output files.
 */
readonly class ImagesTaskResponse extends TaskResponse
{
    /**
     * Create a Kling task response value object.
     *
     * @param list<Image> $images
     * @param array<string, mixed> $raw
     */
    public function __construct(
        ?string $id,
        string $status,
        ?string $error = null,
        public array $images = [],
        array $raw = [],
    ) {
        parent::__construct(
            id: $id,
            status: $status,
            error: $error,
            raw: $raw === [] ? [
                'id' => $id,
                'status' => $status,
                'error' => $error,
                'images' => array_map(static fn (Image $image): array => $image->toArray(), $images),
            ] : $raw,
        );
    }

    /**
     * @param array<string, mixed> $raw
     */
    protected static function id(array $raw): string
    {
        return Payload::string($raw, 'id');
    }

    /**
     * @param array<string, mixed> $raw
     */
    protected static function status(array $raw): string
    {
        return Payload::string($raw, 'status');
    }

    /**
     * @param array<string, mixed> $raw
     *
     * @return list<Image>
     */
    protected static function images(array $raw, bool $required = false): array
    {
        return Payload::listOf($raw, 'images', Image::fromArray(...), $required);
    }
}
