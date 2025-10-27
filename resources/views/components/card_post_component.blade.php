@props(['post'])

<!-- Post preview-->
<div class="card post-card p-4">
    <div class="card-body">
        <h6 class="user-name text-muted mb-2">
            <i class="fas fa-user me-1"></i>Author: {{ $post->user->name ?? 'Unknown' }}
        </h6>

        <h5 class="card-title">
            <a href="{{ route('posts.show', $post->id) }}" class="text-decoration-none">
                {{ $post->title }}
            </a>
        </h5>

        <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
        
        @if($post->image)
            <div class="post-image-container mb-3">
                <a href="{{ route('posts.show', $post->id) }}">
                    <img class="img-fluid rounded mb-3"
                         style="width: 100%; height: 350px; object-fit: cover; object-position: top;"
                         src="{{ asset('storage/' . $post->image) }}"
                         alt="{{ $post->title }}">
                </a>
            </div>
        @endif
        
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                <i class="fas fa-calendar me-1"></i>
                {{ $post->created_at->format('M d, Y') }}
            </small>
            <a href="{{ route('posts.show', $post->id) }}" class="btn btn-outline-primary btn-sm">
                Read More <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- Divider-->
<hr class="my-5" />

