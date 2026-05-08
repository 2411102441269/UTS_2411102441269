<h1>Data Magang</h1>

@foreach($internships as $item)
    <p>{{ $item->title }} - {{ $item->company }}</p>
@endforeach