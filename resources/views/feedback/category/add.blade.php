
@section('title', 'Add an category')
@extends('theme.default')

@section('content')

    <form action="{!! route("{$type_controller}.category.change") !!}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
    <div class="card" >
        <div class="card-header" >
            @if(isset($row->name))
                <strong>Edit</strong> category
            @else
                <strong>Add New</strong> category
            @endif
            <button type="button" class="btn btn-outline-secondary float-right" onclick="history.back()">Back</button>
        </div>
        <div class="card-body card-block" >
            {{ csrf_field() }}
            @if(!empty($row->id))
                <input type="hidden" name="category_id" value="{{$row->id}}">
                <input type="hidden" name="user_id" value="{{$row->user_id}}">
            @endif

            <input type="hidden" name="category_type" value="{{$type}}">

            <div class="form-group row" >
                <label for="name" class="col-sm-3 col-form-label">Name</label>
                <div class="col-sm-9">
                    <input type="text" id="name" name="name" placeholder="Enter category name.." class="form-control" value="{!! $row->name ?? "" !!}" required>
                    <span class="help-block invalid-feedback">Please enter category name</span>
                </div>
            </div>


        </div>
        <div class="card-footer" >
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="fa fa-save"></i> Save
            </button>
            <button type="submit" name="with_new" value="1" class="btn btn-dark btn-sm">
                <i class="fa fa-save"></i> Save & New
            </button>
            <button type="reset" class="btn btn-danger btn-sm float-right">
                <i class="fa fa-ban"></i> Reset
            </button>
        </div>
    </div>
    </form>
    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.getElementsByClassName('needs-validation');
                // Loop over them and prevent submission
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);

        })();
    </script>
@endsection
