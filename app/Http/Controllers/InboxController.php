<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InboxController extends Controller
{
    public function index(Request $request): View
    {
        return view('inbox.index', [
            'items' => UserNotification::query()->where('user_id', $request->user()->id)->latest('id')->paginate(20),
            'unread' => $this->unreadCount($request),
        ]);
    }

    /** Dipanggil berkala oleh lonceng di topbar. */
    public function feed(Request $request): JsonResponse
    {
        $items = UserNotification::query()
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->limit(8)
            ->get()
            ->map(fn (UserNotification $n) => [
                'id' => $n->id,
                'title' => $n->title,
                'body' => $n->body,
                'type' => $n->type,
                'read' => $n->read_at !== null,
                'time' => $n->created_at->locale('id')->diffForHumans(),
                'open' => route('inbox.open', $n),
            ]);

        return response()->json(['unread' => $this->unreadCount($request), 'items' => $items]);
    }

    public function open(Request $request, UserNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 404);

        $notification->read_at ??= now();
        $notification->save();

        $url = $notification->url;
        $sameHost = $url && parse_url($url, PHP_URL_HOST) === $request->getHost();
        $local = $url && str_starts_with($url, '/') && ! str_starts_with($url, '//');

        return redirect($sameHost || $local ? $url : route('dashboard'));
    }

    public function readAll(Request $request): RedirectResponse
    {
        UserNotification::query()->where('user_id', $request->user()->id)->whereNull('read_at')->update(['read_at' => now()]);

        return back();
    }

    private function unreadCount(Request $request): int
    {
        return UserNotification::query()->where('user_id', $request->user()->id)->whereNull('read_at')->count();
    }
}
