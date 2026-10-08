<?php

namespace App\Support;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Collection;

class Notifier
{
    /**
     * @param  iterable<User>  $users
     */
    public static function send(iterable $users, string $title, string $message, ?string $url = null): void
    {
        $now = now();
        $rows = Collection::make($users)
            ->map(fn (User $user) => [
                'user_id' => $user->id,
                'title' => $title,
                'message' => $message,
                'url' => $url,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->all();

        if ($rows !== []) {
            Notification::insert($rows);
        }
    }

    public static function toAdmins(string $title, string $message, ?string $url = null): void
    {
        self::send(User::where('role', User::ROLE_ADMIN)->get(), $title, $message, $url);
    }

    public static function toUser(User $user, string $title, string $message, ?string $url = null): void
    {
        self::send([$user], $title, $message, $url);
    }
}
