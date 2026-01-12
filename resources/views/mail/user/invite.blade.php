<x-mail::message>
# Вас пригласили в таймер {{ $timer->name }}

Владелец таймера: {{ $timer->name }}  
Прислали вам инвайт: {{ $inviteCode }}

<x-mail::button :url="$url">
Присоединиться
</x-mail::button>

<x-mail::button :url="$linkRegister">
Регистрация
</x-mail::button>

</x-mail::message>
