<?php

declare(strict_types=1);

namespace RunApi\Kling\Models;

/**
 * Async image task response with lifecycle status and output files.
 */
readonly class TextToImageResponse extends ImagesTaskResponse
{
    /**
     * Hydrate a text-to-image response from a RunAPI response object.
     *
     * @param array<string, mixed> $raw
     */
    public static function fromArray(array $raw): self
    {
        return new self(
            id: self::id($raw),
            status: self::status($raw),
            error: self::error($raw),
            images: self::images($raw),
            raw: $raw,
        );
    }
}
