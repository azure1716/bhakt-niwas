<nav class="container py-4" aria-label="Pilgrim stay guides">
    <h2 class="h4">More pilgrim stay guides</h2>
    @foreach (['kolhapur', 'ujjain'] as $city)
        <a class="me-3" href="{{ route('pilgrim-guide', ['city' => $city]) }}">{{ config('pilgrim_guides')[$city]['title'] }}</a>
    @endforeach
</nav>
