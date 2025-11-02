@extends('admin.layouts.app')

@section('content')
    <div class="body d-flex py-lg-3 py-md-2">
        <div class="container-xxl">
            <div class="row align-items-center">
                <div id="message-pop-up" class="alert  alert-dismissible fade show"  role="alert" style="display: none">
                    <span id="success-message"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <div class="border-0 mb-4">
                    <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="fw-bold mb-0">Keyword Information</h3>
                        <div class="col-auto d-flex w-sm-100">
                            <button type="button" class="btn btn-primary btn-set-task w-sm-100" data-bs-toggle="modal" data-bs-target="#keyword_modal"><i class="icofont-plus-circle me-2 fs-6"></i>Add keywords</button>
                        </div>
                    </div> 
                </div>
            </div> <!-- Row end  -->
            <div class="row clearfix g-3">
                <div class="col-sm-12"> 
                    <div class="card mb-3">
                        <div class="card-body">
                            <table id="keywordtable" class="table table-hover align-middle mb-0" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Name</th> 
                                        <th>Status</th>
                                        <th>Actions</th>  
                                    </tr>
                                </thead>
                                
                            </table>
                        </div>
                    </div>
                </div>
            </div><!-- Row End -->
        </div>
    </div>

    <!-- Add keywords-->
    <div class="modal fade" id="keyword_modal" tabindex="-1"  aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="keyword_modalLabel">Add Keyword</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="deadline-form">
                    <form id="keyword_form" method="Post"> 
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="title" class="form-label">Key Word Title <span class="required-star text-danger">*</span></label>
                                <input type="text" name="keyword_id" id="keyword_id" hidden>
                                <input type="text" class="form-control " name="title" id="title" placeholder="Add keyword Name" required>
                                <span class="text-danger error" id="span_title"></span>
                            </div>
                        </div> 
                        <div class="row g-3 mb-3"> 
                            <div class="col-sm-12">
                                <label for="status" class="form-label">Status <span class="required-star text-danger">*</span></label> <br>
                                <input type="radio"  name="status" value="Active"> Active
                                <input type="radio" name="status" value="In-Active"> In Active <br>
                                <span class="text-danger error" id="span_status"></span>
                            </div>
                        </div>
                    </form>
                </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="Savekeyword" class="btn btn-primary">Add</button>
            </div>
        </div>
        </div>
    </div>
    <script>
        // js load on footer
        window.APP_URLS = {
            keywordStore: "{{ route('keywordStoreAndUpdate') }}",
            csrfToken: "{{ csrf_token() }}",
            keyword_get_data : "{{ route('keyword_get_data') }}",
            keyword_edit_data : "{{ route('keyword.edit' , [':id']) }}",
            keyword_delete_data : "{{ route('keyword.delete' , [':id']) }}",

        }; 
        </script>
        <script src="{{ asset('public/admin/js/keyword/keyword.js') }} " defer></script>
    @endsection
    

     