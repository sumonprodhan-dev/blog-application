<!-- Comments Section -->
                <div class="comments-section mb-5">
                    <h3 class="mb-4">Comments ({{ $post->comments->count() }})</h3>

                    @forelse($post->comments as $comment)
                        <div class="comment mb-4">
                            <div class="d-flex">
                                {{-- ইউজারের প্রোফাইল পিকচার থাকলে সেটি, না থাকলে ডিফল্ট ইমেজ --}}
                                <img src="{{ $comment->user->avatar ? asset('images/users/' . $comment->user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($comment->user->name) }}"
                                    class="comment-img rounded-circle" style="width: 50px; height: 50px;" alt="User">
                                <div class="ms-3">
                                    <h5 class="mb-0">{{ $comment->user->name }}</h5>
                                    <p class="text-muted small mb-2">{{ $comment->created_at->diffForHumans() }}</p>
                                    <p>{{ $comment->comment }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No comments yet. Be the first to comment!</p>
                    @endforelse
                </div>

                <div class="add-comment mt-5">
                    <h4 class="mb-3">Leave a Comment</h4>

                    @auth
                        <form action="{{ route('comment.store', $post->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <textarea name="comment" class="form-control" rows="4" placeholder="Share your thoughts..." required></textarea>
                                @error('comment')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Post Comment</button>
                        </form>
                    @else
                        <div class="alert alert-light border text-center py-4">
                            <p class="mb-2 text-muted">You must be logged in to post a comment.</p>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Login Now</a>
                        </div>
                    @endauth
                </div>