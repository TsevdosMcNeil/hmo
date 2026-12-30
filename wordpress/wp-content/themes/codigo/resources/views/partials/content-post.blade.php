{{--
    @name Content
    @desc The content layout for posts
--}}

<!-- /codigo/resources/views/partials/content-post.blade.php -->
@if ($post)
    @php($block = new stdClass())
    @php($block->preview = false)
    @php($selectedPost = $post)
    @php($selectedPost->permalink = get_permalink($selectedPost->ID))
    @php($selectedPost->thumbnail = get_the_post_thumbnail($selectedPost->ID, 'large'))
    @php($selectedPost->excerpt = get_the_excerpt($selectedPost->ID))
    @php($selectedPost->categories = get_the_category($selectedPost->ID))
    @include('partials.card')
@endif
<!-- End /codigo/resources/views/partials/content-post.blade.php -->
