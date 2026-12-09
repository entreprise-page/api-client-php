<?php

declare(strict_types=1);

namespace EntreprisePage\ApiClient\Model;

use EntreprisePage\ApiClient\Hydration\Data;

/**
 * Généré par bin/generate-models.php depuis api/docs/swagger.json, ne pas modifier à la main.
 */
final class SuiviContact
{
    /**
     * Exemple : "contact@google.fr"
     *
     * @readonly
     */
    public ?string $email;

    /**
     * Exemple : "https://www.google.fr"
     *
     * @readonly
     */
    public ?string $siteWeb;

    /**
     * Exemple : "+33142685300"
     *
     * @readonly
     */
    public ?string $telephone;

    public function __construct(
        ?string $email,
        ?string $siteWeb,
        ?string $telephone
    ) {
        $this->email = $email;
        $this->siteWeb = $siteWeb;
        $this->telephone = $telephone;
    }

    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            Data::nullableString($data, 'email'),
            Data::nullableString($data, 'site_web'),
            Data::nullableString($data, 'telephone'),
        );
    }
}
