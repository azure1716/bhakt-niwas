<section class="container py-4">
    <h2>{{ $guide['title'] }}</h2>
    @foreach ($guide['sections'] as $section)
        <h3 class="h5 mt-4">{{ $section['heading'] }}</h3>
        <p>{{ $section['text'] }}</p>
    @endforeach
    <h3 class="h5 mt-4">Common questions</h3>
    @foreach ($guide['faqs'] as $faq)
        <details class="border rounded p-3 mb-2">
            <summary>{{ $faq['question'] }}</summary>
            <p class="mt-2 mb-0">{{ $faq['answer'] }}</p>
        </details>
    @endforeach
</section>
