@extends('admin.layouts.app')

@section('content')
<style>
    .required-star {
        color: red;
    }
</style>

<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        {{-- Page Header --}}
        <div class="row align-items-center">
            <div id="message-pop-up" class="alert alert-dismissible fade show" role="alert" style="display: none">
                <span id="success-message"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <div class="border-0 mb-4"> 
                <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="fw-bold mb-0">Edit Category</h3>
                    <a href="{{ route('category') }}" class="btn btn-primary btn-set-task">Back</a>
                </div>
            </div>
        </div>   

        {{-- Form Section --}}
        <div class="row clearfix g-3">
            <div class="col-sm-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <form action="{{ route('category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            {{-- blogs Info --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Category Information</strong></div>
                                <div class="card-body row">

                                    {{-- Title --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Title <span class="required-star">*</span></label>
                                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                                            value="{{ old('title', $category->title) }}" placeholder="Enter Title">
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div> 
                                    

                                    {{-- sub Title --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Sub Title <span class="required-star">*</span></label>
                                        <input type="text" name="sub_title" id="sub_title" class="form-control @error('sub_title') is-invalid @enderror"
                                            value="{{ old('sub_title' , $category->sub_title) }}" placeholder="Enter Sub Title">
                                        @error('sub_title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Blogs Url --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Url <span class="required-star">*</span></label>
                                        <input type="text" name="url" id="url" class="form-control @error('url') is-invalid @enderror"
                                            value="{{ old('url', $category->url) }}" placeholder="Enter url">
                                        @error('url')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Meta Title <span class="required-star">*</span></label>
                                        <input type="text" name="meta_title" id="meta_title" class="form-control @error('meta_title') is-invalid @enderror"
                                            value="{{ old('meta_title', $category->meta_title) }}" placeholder="Enter Title">
                                        @error('meta_title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    {{-- Mobile Image --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label"> Image <span class="required-star">*</span></label>
                                        <input type="file" name="image" id="image"
                                            class="form-control @error('image') is-invalid @enderror"> 
                                        @error('image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        {{-- Live Preview --}}
                                        <img id="preview_image" src="{{ asset('/public/admin/category/' . $category->image) }}" alt="Preview"
                                            class="mt-2" style="max-width: 100%; height: auto; {{ $category->image ? 'display:block;' : 'display:none;' }}" />
                                    </div>
 
                                    {{-- background Image --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Backgorund Image <span class="required-star">*</span></label>
                                        <input type="file" name="backgorund_image" id="backgorund_image" class="form-control  @error('backgorund_image') is-invalid @enderror">
                                        @error('backgorund_image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                            <img id="preview_backgorund_image" src="{{ asset('/public/admin/category/background/' . $category->background_image) }}" alt="Preview" class="mt-2" 
                                            style="max-width: 100%; height: auto; {{ $category->background_image ? 'display:block;' : 'display:none;' }}" />
                                    </div>  

                                    
                                    
                                    {{-- Status --}} 
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-control @error('status') is-invalid @enderror">
                                            <option value="Active" {{ old('status', $category->status) == 'Active' ? 'selected' : '' }}>Active</option>
                                            <option value="In-Active" {{ old('status', $category->status) == 'In-Active' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                            

                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <label class="form-label">Select Key Benefits <span class="required-star">*</span></label>
                                            <div class="key_benefit-selection-container">
                                                <div class="d-flex flex-wrap gap-2 mb-3">
                                                    @php
                                                        $key_benefits = $data['keybenifits']->pluck('title')->toArray();

                                                        $existingkey_benefits = [];
                                                        if(isset($category->key_benefits)) {
                                                            $existingkey_benefits = json_decode($category->key_benefits, true) ?? [];
                                                        } elseif(isset($category->key_benefits)) {
                                                            $sizeData = json_decode($category->key_benefits, true);
                                                            $existingkey_benefits = $sizeData['size'] ?? [];
                                                        } 

                                                        $oldkey_benefits = old('key_benefits', $existingkey_benefits); 
                                                    @endphp 
                                                     
                                                    @foreach($key_benefits as $key_benefit) 
                                                    <div class="form-check">
                                                        <input class="btn-check key_benefit_checkbox" type="checkbox" 
                                                            name="key_benefits[]" value="{{ $key_benefit }}" 
                                                            id="key_benefit_{{ $key_benefit }}"
                                                            {{ in_array($key_benefit, $oldkey_benefits) ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-primary key_benefit-btn" for="key_benefit_{{ $key_benefit }}">
                                                            {{ $key_benefit }}
                                                        </label>
                                                    </div> 
                                                    @endforeach 
                                                </div>
                                                
                                                {{-- Selected key_benefits display --}} 
                                                <div class="selected-key_benefits-display">
                                                    <small class="text-muted">Selected: </small>
                                                    <span id="selectedkey_benefitsText" class="fw-bold text-primary">None</span>
                                                </div>
                                                
                                                @error('key_benefits') 
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Detail Description --}}
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Meta Description<span class="required-star">*</span></label>
                                        
                                            <textarea name="meta_description" class="form-control @error('meta_description') is-invalid @enderror"
                                                rows="4" id="meta_description">{{ old('meta_description', $category->meta_description) }}</textarea>
                                            @error('meta_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                       
                                    </div>

                                    <div class="col-md-12 mb-3">
                                            <label class="form-label">Short Description </label>
                                            <textarea name="category_short_desc" id="category_short_desc"
                                                class="form-control @error('category_short_desc') is-invalid @enderror"
                                                value="{{ old('category_short_desc') }}" placeholder="Enter description">{{ old('category_short_desc' , $category->category_short_desc) }}</textarea>
                                            @error('category_short_desc')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror 
                                        </div> 

                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Long Description </label>
                                            <textarea name="category_desc" id="category_desc"
                                                class="form-control @error('category_desc') is-invalid @enderror"
                                                value="{{ old('category_desc') }}" placeholder="Enter description">{{ old('category_desc' , $category->category_desc) }}</textarea>
                                            @error('category_desc')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    
                                    
                                </div> 
                            </div>

                            {{-- Submit --}}
                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary">Update Category</button>
                            </div>
                        </form>
                    </div> {{-- End Card Body --}}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- JS Section --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('public/admin/js/category/category.js') }}" defer></script>

<script>
    $(document).ready(function () {
        $('#meta_description').summernote({  
            placeholder: 'Enter Description here...',
            height: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['insert', ['link', 'picture', 'hr']],
                ['view', ['fullscreen', 'codeview']],
                ['help', ['help']]
            ]
        });
 
        $('#category_short_desc').summernote({
                placeholder: 'Enter Short Description here...',
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['insert', ['link', 'picture', 'hr']],
                    ['view', ['fullscreen', 'codeview']],
                    ['help', ['help']]
                ]
            });

            $('#category_desc').summernote({
                placeholder: 'Enter Description here...',
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['insert', ['link', 'picture', 'hr']],
                    ['view', ['fullscreen', 'codeview']],
                    ['help', ['help']]
                ]
            });
        
    });
</script>
@endsection
