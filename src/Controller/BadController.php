<?php

declare(strict_types=1);

/*
 * This file is part of Vivo Group's Content Management System.
 * For the full copyright and license information, please view the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace App\Controller;

use App\Entity\Event;
use App\Repository\BookingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class BadController extends AbstractController
{
    public function __construct(
        private readonly BookingRepository $bookingRepository
    ) {
    }

    #[Route('/foo', name: 'bad_foo')]
    public function foo(
        Request $request,
    ): JsonResponse {
        return new JsonResponse([]);
    }

    #[Route('/bar/{event_id:event.id}', name: 'bad_bar', requirements: ['event_id' => '\d+'])]
    public function bar(
        Request $request,
        Event $event,
    ): JsonResponse {
        return $this->render('base.html.twig', [
            'event' => $event,
            'bookings' => $this->bookingRepository->findAll(),
        ]);
    }
}
