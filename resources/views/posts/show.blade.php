@extends('layouts.wep_app')

@section('title', $post->title)

@section('header')
    <header class="masthead" style="background-image: url('{{ asset('assets/img/home-bg.jpg') }}')">
        <div class="container position-relative px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">
                    <div class="site-heading">
                        <h1>{{ $post->title }}</h1>
                        <span class="subheading">By {{ $post->user->name ?? 'Unknown' }} • {{ $post->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </header>
@endsection

@section('content')
<div class="container px-4 px-lg-5">
    <div class="row gx-4 gx-lg-5 justify-content-center">
        <div class="col-md-10 col-lg-8 col-xl-7">
            <article class="mb-4">
                @if($post->image)
                    <img class="img-fluid rounded mb-4"
                         style="width: 100%; height: 400px; object-fit: cover;"
                         src="{{ asset('storage/' . $post->image) }}"
                         alt="{{ $post->title }}">
                @endif

                <div class="post-content">
                    {!! nl2br(e($post->content)) !!}
                </div>

                <div class="post-meta mt-4 pt-4 border-top">
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>
                                Author: {{ $post->user->name ?? 'Unknown' }}
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $post->created_at->format('F d, Y \a\t g:i A') }}
                            </small>
                        </div>
                    </div>
                </div>
            </article>

            <div class="d-flex justify-content-between mb-4">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Posts
                </a>

                @auth
                    {{-- @if(auth()->id() === $post->user_id) --}}
                    @can('view', $post)


                        <div>
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-outline-primary me-2">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <form method="POST" action="{{ route('posts.destroy', $post->id) }}" class="d-inline" >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-trash me-1"></i>Delete
                                </button>
                            </form>
                        </div>
                    {{-- @endif --}}@endcan
                @endauth
            </div>

            {{-- Comments Section --}}
            <x-card-comment-component :post="$post" />
        </div>
    </div>
</div>
@endsection
