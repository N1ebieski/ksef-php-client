<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\Requests\InternalIds\Update;

use N1ebieski\KSEFClient\Testing\Fixtures\Requests\AbstractResponseFixture;

final class UpdateResponseFixture extends AbstractResponseFixture
{
    public int $statusCode = 204;

    public string $data = '';
}
