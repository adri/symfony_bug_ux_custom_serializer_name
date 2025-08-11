<?php

declare(strict_types=1);

namespace App\Twig\Components;

use App\Twig\View\SomethingView;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\Attribute\LiveListener;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\ComponentToolsTrait;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\LiveComponent\Metadata\UrlMapping;

#[AsLiveComponent('EventsTable', template: 'components/EventsTable.html.twig')]
final class EventsTable
{
    use DefaultActionTrait;
    use ComponentToolsTrait;

    #[LiveProp(useSerializerForHydration: true, updateFromParent: true, url: new UrlMapping('e'))]
    public SomethingView $somethingView;

    public function getRandomNumber(): int
    {
        return rand(0, 9999);
    }

    #[LiveListener(eventName: 'testChanged')]
    public function testChanged(
        #[LiveArg]
        string $value,
    ) : void {
        $this->somethingView->test = $value;
    }

    #[LiveListener(eventName: 'test2Changed')]
    public function test2Changed(
        #[LiveArg]
        string $value,
    ) : void {
        $this->somethingView->test2 = $value;
    }
}
