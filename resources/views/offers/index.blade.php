<h1>Liste des offres</h1>

@foreach ($offers as $offer)
    <div>
        <h2>{{ $offer->title }}</h2>
        <p>{{ $offer->type }}</p>
        <p>{{ $offer->location }}</p>
        <p>{{ $offer->description }}</p>
        <hr>
    </div>
@endforeach
