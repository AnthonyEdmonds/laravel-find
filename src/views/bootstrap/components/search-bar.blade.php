@props([
    'finder',
])

<div class="mt-4">
    <div class="row">
        <div class="col-md-4">
            <h3>Quick search</h3>
            <form
                action="{{ $finder->searchLink }}"
                enctype="multipart/form-data"
                method="get"
            >
                @csrf
                @method('get')

                <div class="input-group">
                    <input
                        class="form-control"
                        name="search"
                        value="{{ old('search', $finder->currentSearch) }}"
                    />

                    <div class="input-group-append">
                        <button class="btn btn-primary">Search</button>
                    </div>
                </div>

                @error('search')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

                <p class="small mt-2 mb-2">You may search by:</p>
                <ul class="mt-0">
                    @foreach($finder->searchable as $label)
                        <li class="small">{{ $label }}</li>
                    @endforeach
                </ul>
            </form>
        </div>

        @empty($finder->filters)
        @else
            <div class="col-md-3">
                <h3>Filters</h3>
                <ul class="list-unstyled">
                    @foreach($finder->filters as $item)
                        <li>
                            <a href="{{ $item->link }}">{{ $item->label }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endempty

        @empty($finder->statuses)
        @else
            <div class="col-md-3">
                <h3>Statuses</h3>
                <ul class="list-unstyled">
                    @foreach($finder->statuses as $item)
                        <li>
                            <a href="{{ $item->link }}">{{ $item->label }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endempty

        @empty($finder->sorts)
        @else
            <div class="col-md-3">
                <h3>Sorts</h3>
                <ul class="list-unstyled">
                    @foreach($finder->sorts as $item)
                        <li>
                            <a href="{{ $item->link }}">{{ $item->label }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endempty
    </div>

    <div class="mt-4">
        <p>
            <a href="{{ $finder->clear->link }}">{{ $finder->clear->label }}</a>
        </p>
    </div>
</div>
