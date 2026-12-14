@php $p = $msg->toChatPayload(); @endphp
@if ($p['attachment'])
    @if ($p['attachment_is_image'])
        <a href="{{ $p['attachment'] }}" target="_blank" class="block {{ $msg->message ? 'mb-2' : '' }}">
            <img src="{{ $p['attachment'] }}" alt="Lampiran" class="max-h-52 max-w-full rounded-xl object-cover">
        </a>
    @else
        <a href="{{ $p['attachment'] }}" target="_blank" download="{{ $p['attachment_name'] }}"
           class="flex items-center gap-2 rounded-xl bg-black/10 px-3 py-2 {{ $msg->message ? 'mb-2' : '' }}">
            <span>📄</span><span class="truncate underline">{{ $p['attachment_name'] }}</span>
        </a>
    @endif
@endif
