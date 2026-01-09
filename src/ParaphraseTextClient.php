<?php

declare(strict_types=1);

namespace SharpAPI\ContentParaphrase;

use GuzzleHttp\Exception\GuzzleException;
use SharpAPI\Core\Client\SharpApiClient;

/**
 * Paraphrase text using AI - generates alternative versions of content
 *
 * @package SharpAPI\ContentParaphrase
 * @api
 */
class ParaphraseTextClient extends SharpApiClient
{
    public function __construct(
        string $apiKey,
        ?string $apiBaseUrl = 'https://sharpapi.com/api/v1',
        ?string $userAgent = 'SharpAPIPHPContentParaphrase/1.0.0'
    ) {
        parent::__construct($apiKey, $apiBaseUrl, $userAgent);
    }

    /**
     * Paraphrase text using AI - generates alternative versions of content
     *
     * @param string $content The text content to process
     * @param string $language Output language (default: English)
     * @param string|null $voiceTone Optional tone of voice
     * @param int|null $maxLength Optional maximum length
     * @param string|null $context Optional additional context
     * @return string Status URL for polling the job result
     * @throws GuzzleException
     * @api
     */
    public function paraphraseText(
        string $content,
        string $language = 'English',
        ?string $voiceTone = null,
        ?int $maxLength = null,
        ?string $context = null
    ): string {
        $response = $this->makeRequest('POST', '/content/paraphrase', array_filter([
            'content' => $content,
            'language' => $language,
            'voice_tone' => $voiceTone,
            'max_length' => $maxLength,
            'context' => $context
        ], fn($v) => $v !== null));

        return $this->parseStatusUrl($response);
    }
}
