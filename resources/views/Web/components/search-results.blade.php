@foreach ($posts as $post)
    <li><a class="dropdown-item" href="{{ route('post', $post->post_slug) }}"><i class="bi bi-file-earmark-richtext"></i> {{ Str::limit( $post->title, 21, ' ...') }}</a></li>
@endforeach