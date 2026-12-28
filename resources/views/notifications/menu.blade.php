@php($unreadNotifications = auth()->user()->unreadNotifications()->get())

<details class="notifications-menu">
    <summary>Уведомления ({{ $unreadNotifications->count() }})</summary>
    <ul class="notifications-menu__list">
        @forelse ($unreadNotifications as $notification)
            <li>
                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                    @csrf
                    <button type="submit">{{ $notification->data['name'] }}</button>
                </form>
            </li>
        @empty
            <li>Нет непрочитанных уведомлений.</li>
        @endforelse
    </ul>
</details>
