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
                        <div class="row justify-content-end mb-3">
                            <form action="{{ route('flat.destroy', ['flat' => $flat->flat_id]) }}" method="post"
                                id="deleteUserForm">
                                @csrf
                                @method('DELETE')
                                <button type="submit" id="deleteUserBtn" class="align btn btn-danger">Delete Flat
                                </button>
                            </form>
                        </div>
                        <div class="card card-success">

                            <div class="card-header">
                                <h3 class="card-title">Update Flat Details</h3>
                            </div>

                            <form action="{{ route('flat.update', $flat->flat_id) }}" method="POST"
                                enctype="multipart/form-data" id="editFlatForm">
                                @csrf
                                @method('PUT')

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="flat_no">Flat No</label>
                                                <input type="text" name="flat_no" class="form-control" id="flat_no"
                                                    value="{{ old('flat_no', $flat->flat_no) }}">
                                                @error('flat_no')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="floor">Floor</label>
                                                <input type="text" name="floor" class="form-control" id="floor"
                                                    value="{{ old('floor', $flat->floor) }}">
                                                @error('floor')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Flat Type</label>
                                                <select name="flat_type_id" id="flat_type_id" class="form-control">

                                                    @foreach ($flatTypes as $item)
                                                        <option value="{{ $item->flat_type_id }}"
                                                            {{ old('flat_type_id', $flat->flat_type_id) == $item->flat_type_id ? 'selected' : '' }}>
                                                            {{ $item->type }}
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
                                                <textarea name="description" class="form-control" id="description" rows="3">{{ old('description', $flat->description) }}</textarea>
                                                @error('description')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="contact_no">Contact No</label>
                                                <input type="text" name="contact_no" class="form-control" id="contact_no"
                                                    value="{{ old('contact_no', $flat->contact_no) }}">
                                                @error('contact_no')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="no_of_bathroom">No. of Bathrooms</label>
                                                <input type="text" name="no_of_bathroom" class="form-control"
                                                    id="no_of_bathroom"
                                                    value="{{ old('no_of_bathroom', $flat->no_of_bathroom) }}">
                                                @error('no_of_bathroom')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="no_of_bedroom">No. of Bedrooms</label>
                                                <input type="text" name="no_of_bedroom" class="form-control"
                                                    id="no_of_bedroom"
                                                    value="{{ old('no_of_bedroom', $flat->no_of_bedroom) }}">
                                                @error('no_of_bedroom')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="monthly_rent">Monthly Rent</label>
                                                <input type="text" name="monthly_rent" class="form-control"
                                                    id="monthly_rent"
                                                    value="{{ old('monthly_rent', $flat->monthly_rent) }}">
                                                @error('monthly_rent')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="key_money">Key Money</label>
                                                <input type="text" name="key_money" class="form-control" id="key_money"
                                                    value="{{ old('key_money', $flat->key_money) }}">
                                                @error('key_money')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>



                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="status">Status</label>
                                                <select name="status" class="form-control" id="status">
                                                    <option value="1"
                                                        {{ old('status', $flat->status) == 1 ? 'selected' : '' }}>
                                                        Available</option>
                                                    <option value="2"
                                                        {{ old('status', $flat->status) == 2 ? 'selected' : '' }}>Leased
                                                    </option>
                                                </select>
                                                @error('status')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <label>Existing Flat Images</label>
                                            <div id="existingImagesContainer"
                                                style="display: flex; gap: 10px; flex-wrap: wrap;">
                                                @foreach ($flat->images as $image)
                                                    <div class="image-preview">
                                                        <img src="{{ asset('storage/' . $image->image_url) }}"
                                                            alt="Flat Image"
                                                            style="max-width: 150px; max-height: 150px; object-fit: cover; margin: 5px; border: 1px solid #ccc; padding: 5px; border-radius: 5px;">
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="flat_images" class="req_fld">Flat Images</label>
                                            <input class="form-control" type="file" name="flat_images[]"
                                                id="flat_images" multiple onchange="previewImages(this);">
                                            @error('flat_images')
                                                <span class="text-danger small">{{ $message }}</span>
                                            @enderror

                                            <small class="form-text text-muted">
                                                You can upload up to 4 images. Please select all images at once if you want
                                                to add new ones. Existing images will be deleted.
                                            </small>
                                        </div>

                                        <div class="col-md-12">
                                            <div id="imagePreviewContainer"
                                                style="display: flex; gap: 10px; flex-wrap: wrap;"></div>
                                        </div>

                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-dark">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('deleteUserBtn').addEventListener('click', function(event) {
            event.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: 'Once deleted, you will not be able to recover!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {

                    document.getElementById('deleteUserForm').submit();
                }
            });
        });
    </script>

    <script>
        // Function to preview new images when selected
        function previewImages(input) {
            var previewContainer = document.getElementById('imagePreviewContainer');
            previewContainer.innerHTML = ""; // Clear existing previews for newly selected files
            var files = input.files;

            if (files) {
                for (let i = 0; i < files.length; i++) {
                    let file = files[i];

                    // Ensure the file is an image
                    if (file && file.type.startsWith('image/')) {
                        let reader = new FileReader();

                        reader.onloadend = function() {
                            // Create an img element and set its source
                            let imgElement = document.createElement('img');
                            imgElement.src = reader.result;
                            imgElement.style.maxWidth = '150px';
                            imgElement.style.maxHeight = '150px';
                            imgElement.style.objectFit = 'cover';
                            imgElement.style.margin = '5px';
                            imgElement.style.border = '1px solid #ccc';
                            imgElement.style.padding = '5px';
                            imgElement.style.borderRadius = '5px';
                            previewContainer.appendChild(imgElement);
                        }

                        reader.readAsDataURL(file); // Read the file as a data URL
                    } else {
                        alert(file.name + " is not a valid image file.");
                    }
                }
            }
        }
    </script>
@endsection
