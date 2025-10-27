@props(['post'])

<div class="comments_box">
    <h3>Comments ({{ $post->comment->count() }})</h3>
    
    @foreach($post->comment->where('parent_id', null) as $comment)
        <div class="reviews_comment_box">
            <div class="comment_thumb">
                <img src="{{ asset('image/default_user.jpg') }}" alt="{{ $comment->user->name }}" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
            </div>
            <div class="comment_text">
                <div class="reviews_meta">
                    <div class="comment_meta">
                        <h5><a href="#">{{ $comment->user->name }}</a></h5>
                        <span>{{ $comment->created_at->format('F j, Y') }}</span>
                    </div>
                    <p>{{ $comment->body }}</p>
                    
                    @auth
                        @if(auth()->id() == $comment->user_id)
                            <div class="comment_actions">
                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="post_id" value="{{ $post->id }}">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this comment?')">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                    
                    <div class="comment_reply_section">
                        <div class="reply_button">
                            <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#replyForm{{ $comment->id }}" aria-expanded="false">
                                <i class="fa fa-reply"></i> Reply
                            </button>
                        </div>
                        <div class="collapse reply_form" id="replyForm{{ $comment->id }}">
                            <div class="card card-body mt-2">
                                @auth
                                    <form action="{{ route('comments.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                        <div class="mb-3">
                                            <label for="reply_comment{{ $comment->id }}" class="form-label">Your Reply</label>
                                            <textarea class="form-control @error('body') is-invalid @enderror" 
                                                      name="body" id="reply_comment{{ $comment->id }}" 
                                                      rows="3" required placeholder="Write your reply...">{{ old('body') }}</textarea>
                                            @error('body')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <button type="submit" class="btn btn-primary">Submit Reply</button>
                                    </form>
                                @else
                                    <p class="text-muted">Please <a href="{{ route('login') }}">login</a> to reply to this comment.</p>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Display replies for this comment --}}
        @foreach($post->comment->where('parent_id', $comment->id) as $reply)
            <div class="comment_list list_two ms-4">
                <div class="reviews_comment_box">
                    <div class="comment_thumb">
                        <img src="{{ asset('image/default_user.jpg') }}" alt="{{ $reply->user->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                    </div>
                    <div class="comment_text">
                        <div class="reviews_meta">
                            <div class="comment_meta">
                                <h6><a href="#">{{ $reply->user->name }}</a></h6>
                                <span>{{ $reply->created_at->format('F j, Y') }}</span>
                            </div>
                            <p>{{ $reply->body }}</p>
                            
                            @auth
                                @if(auth()->id() == $reply->user_id)
                                    <div class="comment_actions">
                                        <form action="{{ route('comments.destroy', $reply->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="post_id" value="{{ $post->id }}">
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this reply?')">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                            
                            {{-- Reply to reply section --}}
                            <div class="comment_reply_section">
                                <div class="reply_button">
                                    <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#replyForm{{ $reply->id }}" aria-expanded="false">
                                        <i class="fa fa-reply"></i> Reply
                                    </button>
                                </div>
                                <div class="collapse reply_form" id="replyForm{{ $reply->id }}">
                                    <div class="card card-body mt-2">
                                        @auth
                                            <form action="{{ route('comments.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="post_id" value="{{ $post->id }}">
                                                <input type="hidden" name="parent_id" value="{{ $reply->id }}">
                                                <div class="mb-3">
                                                    <label for="reply_comment{{ $reply->id }}" class="form-label">Your Reply</label>
                                                    <textarea class="form-control @error('body') is-invalid @enderror" 
                                                              name="body" id="reply_comment{{ $reply->id }}" 
                                                              rows="3" required placeholder="Write your reply...">{{ old('body') }}</textarea>
                                                    @error('body')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <button type="submit" class="btn btn-primary">Submit Reply</button>
                                            </form>
                                        @else
                                            <p class="text-muted">Please <a href="{{ route('login') }}">login</a> to reply to this comment.</p>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Display nested replies (replies to replies) --}}
                @foreach($post->comment->where('parent_id', $reply->id) as $nestedReply)
                    <div class="comment_list list_three ms-5">
                        <div class="reviews_comment_box">
                            <div class="comment_thumb">
                                <img src="{{ asset('assets/img/default-user.jpg') }}" alt="{{ $nestedReply->user->name }}" class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;">
                            </div>
                            <div class="comment_text">
                                <div class="reviews_meta">
                                    <div class="comment_meta">
                                        <h6><a href="#">{{ $nestedReply->user->name }}</a></h6>
                                        <span>{{ $nestedReply->created_at->format('F j, Y') }}</span>
                                    </div>
                                    <p>{{ $nestedReply->body }}</p>
                                    
                                    @auth
                                        @if(auth()->id() == $nestedReply->user_id)
                                            <div class="comment_actions">
                                                <form action="{{ route('comments.destroy', $nestedReply->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="post_id" value="{{ $post->id }}">
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this reply?')">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    @endforeach
</div>

<div class="comments_form">
    <h3>Leave a Comment</h3>
    @auth
        <form action="{{ route('comments.store') }}" method="POST">
            @csrf
            <input type="hidden" name="post_id" value="{{ $post->id }}">
            <div class="row">
                <div class="col-12">
                    <label for="review_comment" class="form-label">Comment</label>
                    <textarea name="body" id="review_comment" class="form-control @error('body') is-invalid @enderror" 
                              rows="4" required placeholder="Write your comment...">{{ old('body') }}</textarea>
                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <button class="btn btn-primary mt-3" type="submit">Post Comment</button>
        </form>
    @else
        <p class="text-muted">Please <a href="{{ route('login') }}">login</a> to leave a comment.</p>
    @endauth
</div>
