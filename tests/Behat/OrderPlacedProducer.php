<?php

declare(strict_types=1);

namespace App\Tests\Behat;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\InvoicingPlugin\EventProducer\OrderPlacedProducer as InvoicingOrderPlacedProducer;

final class OrderPlacedProducer
{
    public function __construct(private readonly InvoicingOrderPlacedProducer $inner)
    {
    }

    /** @param LifecycleEventArgs<EntityManagerInterface> $event */
    public function postPersist(LifecycleEventArgs $event): void
    {
        $this->inner->postPersist($event);
    }

    /** @param LifecycleEventArgs<EntityManagerInterface> $event */
    public function postUpdate(LifecycleEventArgs $event): void
    {
        $order = $event->getObject();

        // The stale-cart scenarios mark the cart as completed without placing an order.
        if ($order instanceof OrderInterface && null === $order->getNumber()) {
            return;
        }

        $this->inner->postUpdate($event);
    }
}
