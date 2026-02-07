<div class="row">
    @foreach($products as $product)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
            <div class="card-body">
                <h5 class="card-title">{{ $product->name }}</h5>
                <p class="card-text">{{ $product->description }}</p>
                <p class="card-text"><strong>Prix:</strong> {{ $product->price }} TND</p>
                <p class="card-text"><strong>Catégorie:</strong> {{ $product->category->name }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>
