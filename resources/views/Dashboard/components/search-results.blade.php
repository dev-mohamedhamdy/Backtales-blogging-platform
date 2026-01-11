@if ($results)    
@foreach ($results->take(10) as $result)
    @if (class_basename(get_class($result)) == 'Admin')
        <li >
            <a href="{{ route('admin.details', $result) }}" class="list-group-item list-group-item-action">
                <i class="bi bi-person-gear"></i> {{ Str::limit( $result->f_name.' '.$result->l_name, 21, ' ...') }}           
            </a>
        </li>
    @endif
    @if (class_basename(get_class($result)) == 'User')
        <li >
            <a href="{{ route('user.details', $result) }}" class="list-group-item list-group-item-action">
                <i class="bi bi-person"></i> {{ Str::limit( $result->f_name.' '.$result->l_name, 21, ' ...') }}           
            </a>
        </li>
    @endif
    @if (class_basename(get_class($result)) == 'Category')
        <li >
            <a href="{{ route('category.single', $result) }}" class="list-group-item list-group-item-action">
                <i class="bi bi-columns-gap"></i> {{ Str::limit( $result->name, 21, ' ...') }}           
            </a>
        </li>
    @endif
    @if (class_basename(get_class($result)) == 'Post')
        <li >
            <a href="{{ route('post.single', $result) }}" class="list-group-item list-group-item-action">
                <i class="bi bi-file-earmark-richtext"></i> {{ Str::limit( $result->title, 21, ' ...') }}           
            </a>
        </li>
    @endif
@endforeach
@endif