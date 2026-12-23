<?php

namespace Knppy\Ubl\Basic;

use Knppy\Ubl\Code\MimeCode;

/**
 * An embedded file. The content is kept base64 encoded, as it appears in the document.
 */
final readonly class BinaryObject
{
    public function __construct(
        public string $content,
        public MimeCode $mimeCode,
        public string $filename,
    ) {}

    /**
     * Creates the object from the raw bytes of a file.
     */
    public static function fromContents(string $contents, MimeCode $mimeCode, string $filename): self
    {
        return new self(base64_encode($contents), $mimeCode, $filename);
    }
}
