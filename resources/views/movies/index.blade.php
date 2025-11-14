@extends('layouts.app')

@section('title', 'Přehled všech filmů')

@section('content')
    <div class="container">
        <section class="hero-section">
            <h2 class="hero-title">Marvel Universe Database</h2>
            <p class="hero-subtitle">Vše o Marvel filmech a postavách – přehledně, na jednom místě.</p>
            
            <div class="marvel-title-image">
                
            </div>
        </section>

        <hr class="separator">

        <section class="movies-wrapper">
            <h3 class="section-title">MARVEL MOVIES</h3>
            
            <div class="movies-grid">
                @for ($i = 0; $i < 12; $i++)
                    <div class="movie-card">
                        <img src="https://via.placeholder.com/180x270?text=Movie+{{ $i+1 }}" alt="Movie Poster" class="poster-image">
                        <div class="card-title-wrapper">
                            <h4>Film {{ $i+1 }}: Název</h4>
                        </div>
                    </div>
                @endfor
            </div>
            
            <button class="load-more-btn">Zobrazit více</button>
        </section>
    </div>
@endsection