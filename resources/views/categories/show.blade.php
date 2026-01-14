@extends('categories.layout')

@section('content')

<div class="card mt-5">
  <h2 class="card-header">Show Category</h2>
  <div class="card-body">

    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a class="btn btn-primary btn-sm" href="{{ route('categories.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
    </div>

    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Name:</strong> <br/>
                {{ $category->name }}
                <ul>
                    @foreach($category->children as $subcategory)
                        <li>{{ $subcategory->name }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

  </div>
</div>
@endsection
