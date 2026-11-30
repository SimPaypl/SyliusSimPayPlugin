<?php

declare(strict_types=1);

namespace SimPay\SyliusSimPayPlugin\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class SimPayController extends AbstractController
{
    public function __invoke(Request $request): Response
    {
        // SimPay sends DirectBilling notifications as a JSON body, not as form fields.
        $payload = json_decode($request->getContent(), true);
        $token = is_array($payload) ? ($payload['control'] ?? null) : $request->request->get('control');

        if (!is_string($token) || '' === $token) {
            return new Response('Missing control', Response::HTTP_BAD_REQUEST);
        }

        // 308 keeps the method and the JSON body, which NotifyAction reads from php://input.
        return $this->redirectToRoute('payum_notify_do', [
            'payum_token' => $token,
        ], Response::HTTP_PERMANENTLY_REDIRECT);
    }
}
