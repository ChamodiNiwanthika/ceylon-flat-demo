@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Flat Details</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-success">

                            <div class="card-header">
                                <h3 class="card-title">Create New Falt</h3>
                            </div>

                            <form action="{{ route('flat.store') }}" method="post" id="newuserform"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="flat_no">Flat No</label>
                                                <input type="number" name="flat_no" class="form-control" id="flat_no"
                                                    value="{{ old('flat_no') }}">
                                                @error('flat_no')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="floor">Floor</label>
                                                <input type="number" name="floor" class="form-control" id="floor"
                                                    value="{{ old('floor') }}">
                                                @error('floor')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Flat Type</label>
                                                <select name="flat_type_id" id="flat_type_id" class="form-control">

                                                    <option value="">Select</option>
                                                    @foreach ($flatType as $item)
                                                        <option
                                                            {{ old('flat_type_id') == $item->flat_type_id ? 'selected' : '' }}
                                                            value="{{ $item->flat_type_id }}">{{ $item->type }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('flat_type_id')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="description">Description</label>
                                                <textarea name="description" class="form-control" id="description" rows="3">{{ old('description') }}</textarea>
                                                @error('description')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="contact_no">Contact No</label>
                                                <input type="text" name="contact_no" class="form-control" id="contact_no"
                                                    value="{{ old('contact_no') }}">
                                                @error('contact_no')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="no_of_bathroom">No. of Bathrooms</label>
                                                <input type="number" name="no_of_bathroom" class="form-control"
                                                    id="no_of_bathroom" value="{{ old('no_of_bathroom') }}">
                                                @error('no_of_bathroom')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="no_of_bedroom">No. of Bedrooms</label>
                                                <input type="number" name="no_of_bedroom" class="form-control"
                                                    id="no_of_bedroom" value="{{ old('no_of_bedroom') }}">
                                                @error('no_of_bedroom')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="monthly_rent">Monthly Rent</label>
                                                <input type="number" name="monthly_rent" class="form-control"
                                                    id="monthly_rent" value="{{ old('monthly_rent') }}">
                                                @error('monthly_rent')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="key_money">Key Money</label>
                                                <input type="number" name="key_money" class="form-control" id="key_money"
                                                    value="{{ old('key_money') }}">
                                                @error('key_money')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="flat_images" class="req_fld">Flat Images</label>
                                            <input class="form-control" type="file" name="flat_images[]"
                                                id="flat_images" multiple onchange="previewImages(this);">
                                            @error('flat_images')
                                                <span class="text-danger small">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-12">
                                            <div id="imagePreviewContainer"
                                                style="display: flex; gap: 10px; flex-wrap: wrap;"></div>
                                        </div>

                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-dark">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        function previewImages(input) {
            var previewContainer = document.getElementById('imagePreviewContainer');
            previewContainer.innerHTML = ""; // Clear existing previews
            var files = input.files;

            if (files) {
                for (let i = 0; i < files.length; i++) {
                    let file = files[i];
                    let reader = new FileReader();

                    reader.onloadend = function() {
                        // Create an img element and set its source
                        let imgElement = document.createElement('img');
                        imgElement.src = reader.result;
                        imgElement.style.maxWidth = '150px';
                        imgElement.style.maxHeight = '150px';
                        imgElement.style.objectFit = 'cover';
                        imgElement.style.margin = '5px';
                        previewContainer.appendChild(imgElement);
                    }

                    if (file) {
                        reader.readAsDataURL(file); // Read the file as a data URL
                    }
                }
            }
        }
    </script>
@endsection
