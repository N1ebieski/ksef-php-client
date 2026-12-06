<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Requests\InternalIds\Create;

use N1ebieski\KSEFClient\Contracts\BodyInterface;
use N1ebieski\KSEFClient\Requests\AbstractRequest;
use N1ebieski\KSEFClient\Support\Concerns\HasToBody;
use N1ebieski\KSEFClient\Validator\Rules\String\MaxRule;
use N1ebieski\KSEFClient\Validator\Rules\String\MinRule;
use N1ebieski\KSEFClient\Validator\Validator;
use N1ebieski\KSEFClient\ValueObjects\InternalId;

final class CreateRequest extends AbstractRequest implements BodyInterface
{
    use HasToBody;

    public readonly string $name;

    public function __construct(
        public readonly InternalId $id,
        string $name,
    ) {
        Validator::validate([
            'name' => $name,
        ], [
            'name' => [new MinRule(1), new MaxRule(256)],
        ]);

        $this->name = $name;
    }
}
