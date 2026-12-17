@props(['items' => []])

<nav class="portal-breadcrumbs" aria-label="Breadcrumb">
    <ol>
        <li><a href="{{ route('dashboard') }}">Portal</a></li>
        @foreach ($items as $item)
            <li aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
            <li>
                @if (!empty($item['url']))
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @else
                    <span aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
