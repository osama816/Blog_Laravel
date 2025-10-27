@extends('layouts.wep_app')


@section('title','home')




@section('header')
        <header class="masthead" style="background-image: url('assets/img/home-bg.jpg')">
            <div class="container position-relative px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-md-10 col-lg-8 col-xl-7">
                        <div class="site-heading">
                            <h1>Clean Blog</h1>
                            <span class="subheading">A Blog Theme by Start Bootstrap</span>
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
                    @forelse($posts as $post)
                        <x-card-post-component :post="$post" />
                    @empty
                        <div class="text-center py-5">
                            <h3 class="text-muted">No posts available</h3>
                            <p class="text-muted">Be the first to create a post!</p>
                            @auth
                                <a href="{{ route('posts.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i>Create First Post
                                </a>
                            @endauth
                        </div>
                    @endforelse
                    
                    <!-- Pager-->
                    @if($posts->hasPages())
                        <div class="d-flex justify-content-end mb-4">
                            {{ $posts->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
@endsection
