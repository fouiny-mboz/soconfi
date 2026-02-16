<?php

namespace App\EventSubscriber;

use App\Exception\ValidationException;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Serializer\Exception\NotEncodableValueException;

final class ApiExceptionSubscriber implements EventSubscriberInterface
{
    public function __construct(private LoggerInterface $logger) {}

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => 'onKernelException',
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $e = $event->getThrowable();

        // ✅ Log systématique de l'exception (au moins en debug)
        $this->logger->error($e->getMessage(), [
            'exception_class' => $e::class,
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ]);

        if ($e instanceof ValidationException) {
            $event->setResponse(new JsonResponse([
                'message' => 'Validation failed',
                'errors' => $e->getErrors(),
            ], $e->getStatusCode()));
            return;
        }

        if ($e instanceof NotEncodableValueException) {
            $event->setResponse(new JsonResponse([
                'message' => 'Invalid JSON payload',
            ], 400));
            return;
        }

        if ($e instanceof NotFoundHttpException) {
            $event->setResponse(new JsonResponse([
                'message' => 'Resource not found',
            ], 404));
            return;
        }

        if ($e instanceof UniqueConstraintViolationException) {
            $event->setResponse(new JsonResponse([
                'message' => 'Conflict',
                'errors' => [
                    'unique' => ['A resource with the same unique value already exists.'],
                ],
            ], 409));
            return;
        }

        if ($e instanceof HttpExceptionInterface) {
            $event->setResponse(new JsonResponse([
                'message' => $e->getMessage() ?: 'HTTP error',
            ], $e->getStatusCode()));
            return;
        }

        // En dev, tu peux aussi renvoyer le détail pour debug
        $event->setResponse(new JsonResponse([
            'message' => 'Internal server error',
            // ⚠️ à désactiver en prod si tu veux
            'debug' => [
                'type' => $e::class,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ],
        ], 500));
    }
}
