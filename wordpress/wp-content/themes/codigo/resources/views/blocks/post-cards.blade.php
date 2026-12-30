{{--
    @name Post Card
    @desc It displays the post  in a card with them ain features: thumbnail, excerpt, taxonomies, etc....
--}}
<!-- /codigo/resources/views/blocks/post-cards.blade.php -->
<div class="{{ $block->classes }}" style="{{ $block->inlineStyle }}">
    @if ($selectedPosts)
        <div class="w-full
        grid gap-4
        grid-cols-6">
            @foreach ($selectedPosts as $selectedPost)
                {{-- @php($selectedPost->bg_color = getCardBgColour($selectedPost) . '30') --}}
                @php($selectedPost->bg_color = '#F1EAE4')
                @php($selectedPost->forced_cat_color = '#D9D3CD')
                @include('partials.card')
            @endforeach
        </div>
    @else
        <p>{{ $block->preview ? 'Add an item...' : 'No items found!' }}</p>
    @endif
</div>
