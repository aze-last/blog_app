@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2>Posts</h2>
                </div>

                <div class="card-body">
                    @if ($posts->count())
                        @foreach($posts as $post)
                            <div class="post-item mb-4 pb-4 border-bottom">
                                <h3>{{ $post->title }}</h3>
                                <p>{{ $post->content }}</p>
                                <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">No posts yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
