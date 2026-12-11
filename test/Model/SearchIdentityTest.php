<?php

namespace Subugoe\CounterClient\Test\Model;

use PHPUnit\Framework\TestCase;
use Subugoe\CounterClient\Model\Tracking;
use Subugoe\CounterClient\ObjectSerializer;

final class SearchIdentityTest extends TestCase
{
    public function testOptionalIdentitySurvivesSerializationAndDeserialization(): void
    {
        $tracking = (new Tracking())->setSearchId('same-search');
        $data = ObjectSerializer::sanitizeForSerialization($tracking);
        self::assertSame('same-search', $data->searchId);
        $copy = ObjectSerializer::deserialize($data, Tracking::class);
        self::assertSame('same-search', $copy->getSearchId());
        self::assertNull((new Tracking())->getSearchId());
        $legacy = ObjectSerializer::sanitizeForSerialization(new Tracking());
        self::assertFalse(isset($legacy->searchId));
    }

    public function testInvalidIdentityIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new Tracking())->setSearchId(str_repeat('x', 65));
    }
}
