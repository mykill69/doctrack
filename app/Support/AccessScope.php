<?php

namespace App\Support;

use App\Models\Doctrack;
use App\Models\Log;
use App\Models\User;

/**
 * Which records the logged-in account may see.
 *
 * Used by the pages AND by the sidebar badges, so a badge always counts
 * exactly the rows its page shows.
 */
class AccessScope
{
    /** Main Records Office accounts (Incoming / Outgoing) see every served document. */
    public const ALL_SERVED_ACCOUNTS = [56, 1235];

    public static function fullName(User $user): string
    {
        return trim($user->fname . ' ' . $user->lname);
    }

    public static function seesAllServed(User $user): bool
    {
        return $user->role === 'records_officer'
            && in_array((int) $user->id, self::ALL_SERVED_ACCOUNTS, true);
    }

    /** Completed / served logs (one row per route_id on the page). */
    public static function served($query, User $user)
    {
        $query->whereNotNull('new_user');

        if (!self::seesAllServed($user)) {
            $userId = $user->id;
            $userFullName = self::fullName($user);

            $query->where(function ($q) use ($userId, $userFullName) {
                $q->where('new_user', $userId)
                  ->orWhere('user_id', $userId)
                  ->orWhere('new_destination', $userFullName);
            });
        }

        return $query;
    }

    /** Document tracking slips of the account. */
    public static function doctrack($query, User $user)
    {
        $userId = $user->id;
        $userFullName = $user->fname . ' ' . $user->lname;

        return $query->where(function ($q) use ($userId, $userFullName) {
            $q->where('user_id', $userId)
              ->orWhere('update_by', $userId)
              ->orWhere(function ($sq) use ($userFullName, $userId) {
                  $sq->where('user_name', $userFullName)
                    ->where('user_id', $userId);
              });
        });
    }

    public static function servedCount(User $user): int
    {
        return self::served(Log::query(), $user)->distinct()->count('route_id');
    }

    /** Tracking documents of the account that are still Pending (status 2). */
    public static function pendingDoctrackCount(User $user): int
    {
        return self::doctrack(Doctrack::query(), $user)->where('doctrack_stat', 2)->count();
    }
}
