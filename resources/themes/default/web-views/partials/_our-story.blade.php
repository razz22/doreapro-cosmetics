@if(isset($ourStory) && $ourStory)
    @php
        $categoryUrl = route('products', [
            'category_id' => $ourStory->category_id,
            'data_from'   => 'category',
            'page'        => 1,
        ]);
    @endphp

    <section class="our-story-section">
        {{-- Background image --}}
        <div class="our-story-bg"
             style="background-image: url('{{ getStorageImages(path: $ourStory->image_full_url, type: 'banner') }}');">

            {{-- Right-side dark gradient overlay for text legibility --}}
            <div class="our-story-overlay"></div>

            {{-- Text content --}}
            <div class="our-story-content">
                <h2 class="our-story-title">{{ $ourStory->title }}</h2>
                <p class="our-story-description">{{ $ourStory->content }}</p>
                <a href="{{ $categoryUrl }}" class="our-story-btn">
                    {{ strtoupper($ourStory->button_text) }}
                </a>
            </div>
        </div>
    </section>
@endif
