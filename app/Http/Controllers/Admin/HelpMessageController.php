<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * The admin bell "Pesan Bantuan" (D-52): parents' Bantuan messages from help_messages
 * (D-50, D-51). The bell (public/assets/js/admin/global_admin.js) is on every admin page
 * and talks to these JSON addresses.
 * - Opening a message marks it read (read_at). "Balas Email" marks it replied (done_at).
 * - A message can only be deleted once it has been replied to (as in the bell's design).
 */
class HelpMessageController extends Controller
{
    /** How many of the newest messages the bell lists. */
    private const LIST_LIMIT = 100;

    /** The newest messages plus the number of unread ones. */
    public function index(): JsonResponse
    {
        $messages = DB::table('help_messages')
            ->orderByDesc('created_at')
            ->orderByDesc('help_message_id')
            ->limit(self::LIST_LIMIT)
            ->get()
            ->map(fn (object $row) => [
                'id' => (int) $row->help_message_id,
                'name' => $row->name,
                'email' => $row->email,
                'category' => $row->category,
                'message' => $row->message,
                'time' => ActivityLog::timeLabel(Carbon::parse($row->created_at)),
                'sentAt' => Carbon::parse($row->created_at)->locale('id')->translatedFormat('j F Y, H:i').' WITA',
                'read' => $row->read_at !== null,
                'replied' => $row->done_at !== null,
            ]);

        return response()->json([
            'unread' => DB::table('help_messages')->whereNull('read_at')->count(),
            'messages' => $messages,
        ]);
    }

    /** Opened in the bell: mark read (once; the first time is kept). */
    public function markRead(int $messageId): JsonResponse
    {
        $this->findMessage($messageId);
        DB::table('help_messages')->where('help_message_id', $messageId)->whereNull('read_at')
            ->update(['read_at' => now(), 'updated_at' => now()]);

        return response()->json(['ok' => true]);
    }

    /** "Tandai dibaca": every unread message. */
    public function markAllRead(): JsonResponse
    {
        DB::table('help_messages')->whereNull('read_at')->update(['read_at' => now(), 'updated_at' => now()]);

        return response()->json(['ok' => true]);
    }

    /** "Balas Email" was used: mark replied (and read). */
    public function markReplied(int $messageId): JsonResponse
    {
        $message = $this->findMessage($messageId);
        $now = now();
        DB::table('help_messages')->where('help_message_id', $messageId)->update([
            'read_at' => $message->read_at ?? $now,   // first times are kept
            'done_at' => $message->done_at ?? $now,
            'updated_at' => $now,
        ]);

        return response()->json(['ok' => true]);
    }

    /** "Hapus": only for a message that was replied to. */
    public function destroy(int $messageId): JsonResponse
    {
        $message = $this->findMessage($messageId);
        if ($message->done_at === null) {
            return response()->json(['message' => 'Pesan yang belum dibalas tidak bisa dihapus.'], 422);
        }

        DB::table('help_messages')->where('help_message_id', $messageId)->delete();

        return response()->json(['ok' => true]);
    }

    private function findMessage(int $messageId): object
    {
        return DB::table('help_messages')->where('help_message_id', $messageId)->first() ?? abort(404);
    }
}
