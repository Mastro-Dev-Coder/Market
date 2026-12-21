@props(['user', 'class' => 'h-10 w-10', 'text' => 'text-sm'])

@if ($user->avatar_url)
    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" {{ $attributes->merge(['class' => $class.' shrink-0 rounded-full object-cover ring-2 ring-white']) }}>
@else
    <span {{ $attributes->merge(['class' => $class.' '.$text.' grid shrink-0 place-items-center rounded-full font-display font-bold leading-none text-white ring-2 ring-white']) }} style="background-color: {{ $user->cover_hex }};" aria-hidden="true">{{ $user->initials }}</span>
@endif
