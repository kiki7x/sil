<?php

namespace App\Services;

use App\Enums\NotificationType;
use App\Models\User;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;

class NotificationService
{
    public static function send(
        User|int $user,
        string $title,
        string $message,
        NotificationType $type = NotificationType::Both,
        ?Model $related = null
    ): ?DatabaseNotification {
        $recipient = $user instanceof User ? $user : User::find($user);

        if (! $recipient) {
            return null;
        }

        $notification = null;

        // 1. In-App Filament Database Notification
        if (in_array($type, [NotificationType::InApp, NotificationType::Both])) {
            $notification = FilamentNotification::make()
                ->title($title)
                ->body($message)
                ->sendToDatabase($recipient);
        }

        // 2. WhatsApp Notification via Fonnte
        if (in_array($type, [NotificationType::Whatsapp, NotificationType::Both]) && ! empty($recipient->phone)) {
            $formattedMessage = "*[SIL-PPD Poltekpar Lombok]*\n\n*{$title}*\n{$message}\n\n_Sistem Informasi Layanan Pencairan Dana Elektronik_";
            FonnteService::sendMessage($recipient->phone, $formattedMessage);
        }

        return $notification;
    }
}
