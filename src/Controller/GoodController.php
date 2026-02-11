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

class GoodController extends AbstractController
{
    #[Route('/foo', name: 'good_foo')]
    public function foo(
        Request $request,
    ): JsonResponse {
        return new JsonResponse([]);
    }
}
