@extends('admin.layouts.app')

@section('content')
<style>
    .required-star { color: red; }
    .size-btn {
    min-width: 50px;
    font-weight: 600;
    transition: all 0.2s ease;
}

.size-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
}

.btn-check:checked + .size-btn { 
    background-color: #0d6efd !important;
    border-color: #0d6efd !important; 
    color: white !important;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}

.selected-keywords-display {
    padding: 8px 12px;
    background-color: #f8f9fa;
    border-radius: 4px;
    border-left: 3px solid #0d6efd;
}

.size-selection-container {
    padding: 15px;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    background-color: #fdfdfe;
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
                    <h3 class="fw-bold mb-0">Add Product</h3>
                    <a href="{{ route('product') }}" class="btn btn-primary btn-set-task">Back</a>
                </div>
            </div>
        </div>

        {{-- Form Section --}}
        <div class="row clearfix g-3"> 
            <div class="col-sm-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            {{-- Product Info --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Product Information</strong></div>
                                <div class="card-body row">

                                     {{-- Category --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Category <span class="required-star">*</span></label>
                                        <select name="category_url" id="category_url" class="form-control @error('category_url') is-invalid @enderror">
                                            <option value="">Select Category</option>
                                            @foreach ($data['category'] as $item)
                                                <option value="{{ $item->url }}" {{ old('category_url') == $item->url ? 'selected' : '' }}>{{ $item->title }}</option>
                                            @endforeach
                                        </select>
                                        @error('category_url')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror 
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Name <span class="required-star">*</span></label>
                                        <input type="text" name="product_name" id="product_name" 
                                            class="form-control @error('product_name') is-invalid @enderror" 
                                            value="{{ old('product_name') }}" placeholder="Enter Product Name">
                                        @error('product_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Code </label>
                                        <input type="text" name="product_code" 
                                            class="form-control @error('product_code') is-invalid @enderror" 
                                            value="{{ old('product_code') }}" placeholder="Enter Product Code">
                                        @error('product_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product URL <span class="required-star">*</span></label>
                                        <input type="text" name="product_url" id="product_url" 
                                            class="form-control @error('product_url') is-invalid @enderror" 
                                            value="{{ old('product_url') }}" placeholder="Enter Product URl">
                                        @error('product_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Meta Title <span class="required-star">*</span></label>
                                        <input type="text" name="meta_title" id="meta_title" 
                                            class="form-control @error('meta_title') is-invalid @enderror" 
                                            value="{{ old('meta_title') }}" placeholder="Enter Product Code">
                                        @error('meta_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    {{-- Main Image --}} 
                                    {{-- <div class="col-md-6 mb-3">
                                        <label class="form-label">Image <span class="required-star">*</span></label>
                                        <input type="file" name="image" id="image"
                                            class="form-control @error('image') is-invalid @enderror" accept="image/*">
                                        @error('image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <img id="preview_image" alt="Preview" style="max-width:100px; display:none;" />
                                    </div> --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Images <span class="required-star">*</span></label>
                                        <input type="file" name="images[]" id="image" 
                                            class="form-control @error('images') is-invalid @enderror" 
                                            accept="image/*" multiple>
                                        @error('images')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        <div id="preview_images" style="display:flex; gap:10px; margin-top:10px;">
                                            @if(!empty($data['product']->images))
                                                @foreach(json_decode($data['product']->images) as $img)
                                                    <div style="position:relative; display:inline-block;">
                                                        <img src="{{ asset('public/admin/product/' . $img) }}" style="max-width:100px; border:1px solid #ddd; padding:2px; border-radius:4px;">
                                                        <span style="
                                                            position:absolute;
                                                            top:0; right:0;
                                                            background:red;
                                                            color:white;
                                                            border-radius:50%;
                                                            width:18px; height:18px;
                                                            text-align:center; line-height:18px;
                                                            cursor:pointer; font-weight:bold;">&times;</span>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div> 
                     
 
                                {{-- Status --}}
                                <div class="card mb-4 border">
                                    <div class="card-header bg-light"><strong>Status</strong></div>
                                    <div class="card-body">
                                        <div class="row">

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Color Code </label>
                                                <input type="text" name="color_code" id="color_code"
                                                    class="form-control  @error('color_code') is-invalid @enderror" value="{{ old('color_code') }}" placeholder="Enter color code">
                                                @error('color_code')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Grade </label>
                                                <input type="text" name="grade" id="grade"
                                                    class="form-control  @error('grade') is-invalid @enderror" value="{{ old('grade') }}" placeholder="Enter Grade">
                                                @error('grade')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                
                                            </div>

                                            <div class="col-md-12 mb-3">
                                                <label class="form-label">Product Status <span class="required-star">*</span></label>
                                                <select name="product_status" class="form-control @error('product_status') is-invalid @enderror">
                                                    <option value="Active" {{ old('product_status') == "Active" ? 'selected' : '' }}>Active</option>
                                                    <option value="In-Active" {{ old('product_status') == "In-Active" ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                                @error('product_status')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">Select Keyword <span class="required-star">*</span></label>
                                    <div class="keyword-selection-container">
                                        <div class="d-flex flex-wrap gap-2 mb-3">
                                            @php
                                                $keywords = $data['keyword']->pluck('title')->toArray();
                                                $oldkeywords = old('keywords', []); 
                                            @endphp
                                            
                                            @foreach($keywords as $keyword) 
                                            <div class="form-check">
                                                <input class="btn-check keyword-checkbox" type="checkbox" 
                                                    name="keywords[]" value="{{ $keyword }}" 
                                                    id="keyword_{{ $keyword }}"
                                                    {{ in_array($keyword, $oldkeywords) ? 'checked' : '' }}>
                                                <label class="btn btn-outline-primary keyword-btn" for="keyword_{{ $keyword }}">
                                                    {{ $keyword }}
                                                </label>
                                            </div> 
                                            @endforeach
                                        </div>
                                        
                                        {{-- Selected keywords display --}} 
                                        <div class="selected-keywords-display">
                                            <small class="text-muted">Selected: </small>
                                            <span id="selectedkeywordsText" class="fw-bold text-primary">None</span>
                                        </div>
                                         
                                        @error('keywords') 
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            {{-- PDF Upload --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Brochure</strong></div>
                                <div class="card-body">
                                    <label class="form-label">Upload Brochure </label>
                                    <input type="file" name="brochure_pdf" id="brochure_pdf" 
                                        class="form-control @error('brochure_pdf') is-invalid @enderror" 
                                        accept="application/pdf">
                                    @error('brochure_pdf')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div id="brochurepdfPreviewContainer" class="mt-3" style="display: none;">
                                        <label class="form-label">Brochure PDF Preview:</label>
                                        <iframe id="brochurepdfPreview" src="" width="100%" height="400px" frameborder="0"></iframe>
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>MSDS</strong></div>
                                <div class="card-body">
                                    <label class="form-label">Upload MSDS </label>
                                    <input type="file" name="msds_pdf" id="msds_pdf" 
                                        class="form-control @error('msds_pdf') is-invalid @enderror" 
                                        accept="application/pdf">
                                    @error('msds_pdf')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div id="MSDSpdfPreviewContainer" class="mt-3" style="display: none;">
                                        <label class="form-label">MSDS PDF Preview:</label>
                                        <iframe id="MSDSpdfPreview" src="" width="100%" height="400px" frameborder="0"></iframe>
                                    </div>
                                </div>
                            </div> 
 
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>TDS</strong></div>
                                <div class="card-body">
                                    <label class="form-label">Upload TDS </label>
                                    <input type="file" name="tds_pdf" id="tds_pdf" 
                                        class="form-control @error('tds_pdf') is-invalid @enderror" 
                                        accept="application/pdf">
                                    @error('tds_pdf')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div id="TDSpdfPreviewContainer" class="mt-3" style="display: none;">
                                        <label class="form-label">TDS PDF Preview:</label>
                                        <iframe id="TDSpdfPreview" src="" width="100%" height="400px" frameborder="0"></iframe>
                                    </div>
                                </div>
                            </div>


                            {{-- meta Description --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Meta Description <span class="required-star">*</span></strong></div>
                                <div class="card-body">
                                    <textarea name="meta_desc" 
                                            class="form-control @error('meta_desc') is-invalid @enderror" 
                                            rows="4" id="meta_desc">{{ old('meta_desc') }}</textarea>
                                    @error('meta_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div> 
                            {{-- Short Description --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Additional Info</strong></div>
                                <div class="card-body">
                                    <label class="form-label">Benifits</label>
                                    <textarea name="benifits" 
                                        class="form-control @error('benifits') is-invalid @enderror" 
                                        value="{{ old('benifits') }}" id="benifits" name="benifits">{{ old('benifits') }}</textarea>
                                    @error('benifits')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="card-body">
                                    <label class="form-label">key Usp</label>
                                    <textarea name="key_usp" 
                                        class="form-control @error('key_usp') is-invalid @enderror" 
                                        value="{{ old('key_usp') }}" id="key_usp" name="key_usp">{{ old('key_usp') }}</textarea>
                                    @error('key_usp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="card-body">
                                    <label class="form-label">Usage</label>
                                    <textarea name="usage" 
                                        class="form-control @error('usage') is-invalid @enderror" 
                                        value="{{ old('usage') }}" id="usage" name="usage">{{ old('usage') }}</textarea>
                                    @error('usage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="card-body">
                                    <label class="form-label">Packaging</label>
                                    <textarea name="packaging" 
                                        class="form-control @error('packaging') is-invalid @enderror" 
                                        value="{{ old('packaging') }}" id="packaging" name="packaging">{{ old('packaging') }}</textarea>
                                    @error('packaging')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            

                            {{-- Short Description --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Hiro Section Description</strong></div>
                                <div class="card-body">
                                    <textarea name="hiro_section_desc" 
                                            class="form-control @error('hiro_section_desc') is-invalid @enderror" 
                                            rows="4" id="hiro_section_desc">{{ old('hiro_section_desc') }}</textarea>
                                    @error('hiro_section_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
 
                            {{-- Description --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Product Description</strong></div>
                                <div class="card-body">
                                    <textarea name="product_desc" 
                                            class="form-control @error('product_desc') is-invalid @enderror" 
                                            rows="4" id="product_desc">{{ old('product_desc') }}</textarea>
                                    @error('product_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
  


                            {{-- Submit --}}
                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary">Save Product</button>
                            </div>
                        </form>
                    </div> {{-- End Card Body --}}
                </div>
            </div>
        </div>
    </div> 
</div>

{{-- JS Section --}}
<script>
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('public/admin/js/product/product.js') }}" defer></script>

<script>
$(document).ready(function() {
    $('#product_desc').summernote({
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

    $('#hiro_section_desc').summernote({
        placeholder: 'Enter Hiro Section Description here...',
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

    $('#benifits').summernote({
        placeholder: 'Enter Benifits here...',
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

    $('#packaging').summernote({
        placeholder: 'Enter Packaging here...',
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

    $('#key_usp').summernote({
        placeholder: 'Enter Key USP here...',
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

    $('#usage').summernote({
        placeholder: 'Enter Usage here...',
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

    $('#meta_desc').summernote({
        placeholder: 'Enter Meta Description here...',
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
