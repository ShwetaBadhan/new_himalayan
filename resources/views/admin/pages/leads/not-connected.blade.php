@extends('admin.layout.master')
@section('title', 'Not Connected Leads')
@section('content')

    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content">

            <!-- Breadcrumb -->
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Leads</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                            </li>
                            <li class="breadcrumb-item">
                                CRM
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Leads Grid</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">

                    <div class="me-2 mb-2">
                        <div class="dropdown">
                            <a href="javascript:void(0);"
                                class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                                data-bs-toggle="dropdown">
                                <i class="ti ti-file-export me-1"></i>Export
                            </a>
                            <ul class="dropdown-menu  dropdown-menu-end p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded-1"><i
                                            class="ti ti-file-type-pdf me-1"></i>Export as PDF</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded-1"><i
                                            class="ti ti-file-type-xls me-1"></i>Export as Excel </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="mb-2">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#add_leads"
                            class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add
                            Lead</a>
                    </div>
                    <div class="head-icons ms-2">
                        <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top"
                            data-bs-original-title="Collapse" id="collapse-header">
                            <i class="ti ti-chevrons-up"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- /Breadcrumb -->

            <!-- Leads Grid -->
            <div class="card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5>Not Connected Leads</h5>
                        <div class="dropdown">
                            <a href="javascript:void(0);"
                                class="dropdown-toggle btn btn-sm btn-white d-inline-flex align-items-center"
                                data-bs-toggle="dropdown">
                                Sort By : Last 7 Days
                            </a>
                            <ul class="dropdown-menu  dropdown-menu-end p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded-1">Recently Added</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded-1">Ascending</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded-1">Desending</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded-1">Last Month</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded-1">Last 7 Days</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Leads Kanban -->
            <div class="d-flex overflow-x-auto align-items-start mb-4">
                <div class="kanban-list-items bg-white">

                    <div class="row">
                        <div class="col-md-4">
                            <div class="kanban-drag-wrap pt-4">

                                <div class="card kanban-card">

                                    <div>

                                        <div class="card-body">
                                            <div class="d-block">
                                                <div class="border-warning border border-2 mb-3"></div>
                                                <div class="d-flex align-items-center justify-content-between mb-3">
                                                    <!-- Avatar + Name (Left Side) -->
                                                    <div class="d-flex align-items-center">
                                                        <a href="{{ route('lead-details') }}"
                                                            class="avatar avatar-lg bg-gray flex-shrink-0 me-2">
                                                            <span class="avatar-title text-dark">SM</span>
                                                        </a>
                                                        <h6 class="fw-medium mb-0">
                                                            <a href="{{ route('lead-details') }}"
                                                                class="text-dark text-decoration-none">Linda White</a>
                                                        </h6>
                                                    </div>

                                                    <!-- Actions (Right Side) -->
                                                    <div class="action-icon d-inline-flex">

                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#edit_leads"
                                                            class="text-muted me-2" title="Edit lead">
                                                            <i class="ti ti-edit"></i>
                                                        </a>
                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                                            class="text-muted" title="Delete lead">
                                                            <i class="ti ti-trash"></i>
                                                        </a>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="mb-3 d-flex flex-column">
                                                <p class="text-default d-inline-flex align-items-center mb-2">
                                                    <i class="ti ti-report-money text-dark me-1"></i>
                                                    $03,50,000
                                                </p>
                                                <p class="text-default d-inline-flex align-items-center mb-2">
                                                    <i class="ti ti-mail text-dark me-1"></i>
                                                    <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                                        data-cfemail="5f3336313b3e1f38323e3633713c3032">[email&#160;protected]</a>
                                                </p>
                                                <p class="text-default d-inline-flex align-items-center mb-2">
                                                    <i class="ti ti-phone text-dark me-1"></i>
                                                    (193) 7839 748
                                                </p>
                                                <p class="text-default d-inline-flex align-items-center">
                                                    <i class="ti ti-map-pin-pin text-dark me-1"></i>
                                                    Austin, United States
                                                </p>
                                            </div>
                                            <div
                                                class="d-flex align-items-center justify-content-between border-top pt-3 mt-3">
                                                <a href="javascript:void(0);"
                                                    class="avatar avatar-sm  avatar-rounded flex-shrink-0 me-2"><img
                                                        src="{{url('assets/img/company/company-04.svg')}}" alt="image"></a>
                                                <div class="icons-social d-flex align-items-center">
                                                    <a href="#"
                                                        class="d-flex align-items-center justify-content-center me-2"><i
                                                            class="ti ti-phone-call"></i></a>
                                                    <a href="#"
                                                        class="d-flex align-items-center justify-content-center me-2"><i
                                                            class="ti ti-brand-hipchat"></i></a>
                                                    <a href="#" class="d-flex align-items-center justify-content-center"><i
                                                            class="ti ti-color-swatch"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="kanban-drag-wrap pt-4">
                                <div>
                                    <div class="card kanban-card">
                                        <div class="card-body">
                                            <div class="d-block">
                                                <div class="border-warning border border-2 mb-3"></div>
                                                 <div class="d-flex align-items-center justify-content-between mb-3">
                                                    <!-- Avatar + Name (Left Side) -->
                                                    <div class="d-flex align-items-center">
                                                        <a href="{{ route('lead-details') }}"
                                                            class="avatar avatar-lg bg-gray flex-shrink-0 me-2">
                                                            <span class="avatar-title text-dark">SM</span>
                                                        </a>
                                                        <h6 class="fw-medium mb-0">
                                                            <a href="{{ route('lead-details') }}"
                                                                class="text-dark text-decoration-none">Linda White</a>
                                                        </h6>
                                                    </div>

                                                    <!-- Actions (Right Side) -->
                                                    <div class="action-icon d-inline-flex">

                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#edit_leads"
                                                            class="text-muted me-2" title="Edit lead">
                                                            <i class="ti ti-edit"></i>
                                                        </a>
                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                                            class="text-muted" title="Delete lead">
                                                            <i class="ti ti-trash"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3 d-flex flex-column">
                                                <p class="text-default d-inline-flex align-items-center mb-2">
                                                    <i class="ti ti-report-money text-dark me-1"></i>
                                                    $3,50,000
                                                </p>
                                                <p class="text-default d-inline-flex align-items-center mb-2">
                                                    <i class="ti ti-mail text-dark me-1"></i>
                                                    <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                                        data-cfemail="ddbeb5afb4ae9dbab0bcb4b1f3beb2b0">[email&#160;protected]</a>
                                                </p>
                                                <p class="text-default d-inline-flex align-items-center mb-2">
                                                    <i class="ti ti-phone text-dark me-1"></i>
                                                    (162) 8920 713
                                                </p>
                                                <p class="text-default d-inline-flex align-items-center">
                                                    <i class="ti ti-map-pin-pin text-dark me-1"></i>
                                                    Atlanta, United States
                                                </p>
                                            </div>
                                            <div
                                                class="d-flex align-items-center justify-content-between border-top pt-3 mt-3">
                                                <a href="javascript:void(0);"
                                                    class="avatar avatar-sm  avatar-rounded flex-shrink-0 me-2"><img
                                                        src="{{url('assets/img/company/company-07.svg')}}" alt="image"></a>
                                                <div class="icons-social d-flex align-items-center">
                                                    <a href="#"
                                                        class="d-flex align-items-center justify-content-center me-2"><i
                                                            class="ti ti-phone-call"></i></a>
                                                    <a href="#"
                                                        class="d-flex align-items-center justify-content-center me-2"><i
                                                            class="ti ti-brand-hipchat"></i></a>
                                                    <a href="#" class="d-flex align-items-center justify-content-center"><i
                                                            class="ti ti-color-swatch"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="kanban-drag-wrap pt-4">
                                <div>
                                    <div class="card kanban-card">
                                        <div class="card-body">
                                            <div class="d-block">
                                                <div class="border-warning border border-2 mb-3"></div>
                                                <div class="d-flex align-items-center justify-content-between mb-3">
                                                    <!-- Avatar + Name (Left Side) -->
                                                    <div class="d-flex align-items-center">
                                                        <a href="{{ route('lead-details') }}"
                                                            class="avatar avatar-lg bg-gray flex-shrink-0 me-2">
                                                            <span class="avatar-title text-dark">SM</span>
                                                        </a>
                                                        <h6 class="fw-medium mb-0">
                                                            <a href="{{ route('lead-details') }}"
                                                                class="text-dark text-decoration-none">Linda White</a>
                                                        </h6>
                                                    </div>

                                                    <!-- Actions (Right Side) -->
                                                    <div class="action-icon d-inline-flex">

                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#edit_leads"
                                                            class="text-muted me-2" title="Edit lead">
                                                            <i class="ti ti-edit"></i>
                                                        </a>
                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                                            class="text-muted" title="Delete lead">
                                                            <i class="ti ti-trash"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3 d-flex flex-column">
                                                <p class="text-default d-inline-flex align-items-center mb-2">
                                                    <i class="ti ti-report-money text-dark me-1"></i>
                                                    $3,50,000
                                                </p>
                                                <p class="text-default d-inline-flex align-items-center mb-2">
                                                    <i class="ti ti-mail text-dark me-1"></i>
                                                    <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                                        data-cfemail="ddbeb5afb4ae9dbab0bcb4b1f3beb2b0">[email&#160;protected]</a>
                                                </p>
                                                <p class="text-default d-inline-flex align-items-center mb-2">
                                                    <i class="ti ti-phone text-dark me-1"></i>
                                                    (162) 8920 713
                                                </p>
                                                <p class="text-default d-inline-flex align-items-center">
                                                    <i class="ti ti-map-pin-pin text-dark me-1"></i>
                                                    Atlanta, United States
                                                </p>
                                            </div>
                                            <div
                                                class="d-flex align-items-center justify-content-between border-top pt-3 mt-3">
                                                <a href="javascript:void(0);"
                                                    class="avatar avatar-sm  avatar-rounded flex-shrink-0 me-2"><img
                                                        src="{{url('assets/img/company/company-07.svg')}}" alt="image"></a>
                                                <div class="icons-social d-flex align-items-center">
                                                    <a href="#"
                                                        class="d-flex align-items-center justify-content-center me-2"><i
                                                            class="ti ti-phone-call"></i></a>
                                                    <a href="#"
                                                        class="d-flex align-items-center justify-content-center me-2"><i
                                                            class="ti ti-brand-hipchat"></i></a>
                                                    <a href="#" class="d-flex align-items-center justify-content-center"><i
                                                            class="ti ti-color-swatch"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            <!-- /Leads Kanban -->

        </div>



    </div>
    <!-- /Page Wrapper -->

    <!-- Add Leads -->
    <div class="modal fade" id="add_leads">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New Lead</h4>
                    <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
                <form action="">
                    <div class="modal-body pb-0">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Lead Name <span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <div class="d-flex align-items-center ">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="flexRadioDefault1">
                                            <label class="form-check-label" for="flexRadioDefault1">
                                                Person
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="flexRadioDefault2" checked="">
                                            <label class="form-check-label" for="flexRadioDefault2">
                                                Organization
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="input-block mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label class="col-form-label">Company <span class="text-danger"> *</span></label>
                                        <a href="#" class="add-new text-primary" data-bs-toggle="modal"
                                            data-bs-target="#add_company"><i class="ti ti-plus text-primary me-1"></i>Add
                                            New</a>
                                    </div>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>BrightWave Innovations</option>
                                        <option>Stellar Dynamics</option>
                                        <option>Quantum Nexus</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Value <span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Currency<span class="text-danger"> *</span></label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>USD</option>
                                        <option>Euro</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 ">
                                <div class="lead-phno-col">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="input-block mb-3">
                                                <label class="form-label">Phone Number <span class="text-danger">
                                                        *</span></label>
                                                <input class="form-control" type="text">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 d-flex align-items-end">
                                            <div class="input-block w-100 mb-3 d-flex align-items-center">
                                                <div class="w-100">
                                                    <select class="select">
                                                        <option>Work</option>
                                                        <option>Home</option>
                                                    </select>
                                                </div>
                                                <a href="#" class="add-modal-row text-primary add-lead-phno ms-2"><i
                                                        class="ti ti-circle-plus"></i></a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="lead-email-col">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="input-block mb-3">
                                                <label class="form-label">Email <span class="text-danger"> *</span></label>
                                                <input class="form-control" type="text">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 d-flex align-items-end">
                                            <div class="input-block w-100 mb-3 d-flex align-items-center">
                                                <div class="w-100">
                                                    <select class="select">
                                                        <option>Work</option>
                                                        <option>Home</option>
                                                    </select>
                                                </div>
                                                <a href="#" class="add-email-row text-primary add-lead-phno ms-2"><i
                                                        class="ti ti-circle-plus"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Source <span class="text-danger"> *</span></label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>Phone Calls</option>
                                        <option>Social Media</option>
                                        <option>Referral Sites</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Industry <span class="text-danger"> *</span></label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>Rentail Industry</option>
                                        <option>Banking</option>
                                        <option>Hotels</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Owner <span class="text-danger"> *</span></label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>Darlee Robertson</option>
                                        <option>Sharon Roy</option>
                                        <option>Vaughan Lewis</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tags <span class="text-danger"> *</span></label>
                                    <input class="input-tags form-control" placeholder="Add new" type="text"
                                        data-role="tagsinput" name="Label" value="Collab">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3 ">
                                    <label class="form-label">Description <span class="text-danger"> *</span></label>
                                    <div class="summernote"></div>
                                </div>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <div class="mb-3">
                                    <label class="form-label">Visibility</label>
                                    <div class="d-flex align-items-center">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="public-id">
                                            <label class="form-check-label" for="public-id">
                                                Public
                                            </label>
                                        </div>
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="private-id" checked="">
                                            <label class="form-check-label" for="private-id">
                                                Private
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="people-id" checked="">
                                            <label class="form-check-label" for="people-id">
                                                Select People
                                            </label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3 ">
                                    <label class="form-label">Status</label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>Active</option>
                                        <option>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Lead</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Add Leads -->

    <!-- Edit Leads -->
    <div class="modal fade" id="edit_leads">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Lead</h4>
                    <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
                <form action="">
                    <div class="modal-body pb-0">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Lead Name <span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <div class="d-flex align-items-center ">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="flexRadioDefault4">
                                            <label class="form-check-label" for="flexRadioDefault4">
                                                Person
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="flexRadioDefault30" checked="">
                                            <label class="form-check-label" for="flexRadioDefault30">
                                                Organization
                                            </label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="input-block mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label class="col-form-label">Company <span class="text-danger"> *</span></label>
                                        <a href="#" class="add-new text-primary" data-bs-toggle="modal"
                                            data-bs-target="#add_company"><i class="ti ti-plus text-primary me-1"></i>Add
                                            New</a>
                                    </div>
                                    <select class="select">
                                        <option>Select</option>
                                        <option selected="">BrightWave Innovations</option>
                                        <option>Stellar Dynamics</option>
                                        <option>Quantum Nexus</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Value <span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Currency<span class="text-danger"> *</span></label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>USD</option>
                                        <option selected="">Euro</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 ">
                                <div class="lead-phno-col">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="input-block mb-3">
                                                <label class="form-label">Phone Number <span class="text-danger">
                                                        *</span></label>
                                                <input class="form-control" type="text">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 d-flex align-items-end">
                                            <div class="input-block w-100 mb-3 d-flex align-items-center">
                                                <div class="w-100">
                                                    <select class="select">
                                                        <option>Work</option>
                                                        <option>Home</option>
                                                    </select>
                                                </div>
                                                <a href="#" class="add-modal-row text-primary add-lead-phno ms-2"><i
                                                        class="ti ti-circle-plus"></i></a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="lead-email-col">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="input-block mb-3">
                                                <label class="form-label">Email <span class="text-danger"> *</span></label>
                                                <input class="form-control" type="text">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 d-flex align-items-end">
                                            <div class="input-block w-100 mb-3 d-flex align-items-center">
                                                <div class="w-100">
                                                    <select class="select">
                                                        <option>Work</option>
                                                        <option>Home</option>
                                                    </select>
                                                </div>
                                                <a href="#" class="add-email-row text-primary add-lead-phno ms-2"><i
                                                        class="ti ti-circle-plus"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Source <span class="text-danger"> *</span></label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>Phone Calls</option>
                                        <option selected="">Social Media</option>
                                        <option>Referral Sites</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Industry <span class="text-danger"> *</span></label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>Rentail Industry</option>
                                        <option selected="">Banking</option>
                                        <option>Hotels</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Owner <span class="text-danger"> *</span></label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>Darlee Robertson</option>
                                        <option selected="">Sharon Roy</option>
                                        <option>Vaughan Lewis</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tags <span class="text-danger"> *</span></label>
                                    <input class="input-tags form-control" placeholder="Add new" type="text"
                                        data-role="tagsinput" name="Label" value="Collab">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3 ">
                                    <label class="form-label">Description <span class="text-danger"> *</span></label>
                                    <div class="summernote"></div>
                                </div>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <div class="mb-3">
                                    <label class="form-label">Visibility</label>
                                    <div class="d-flex align-items-center">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="public-id2">
                                            <label class="form-check-label" for="public-id2">
                                                Public
                                            </label>
                                        </div>
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="private-id2" checked="">
                                            <label class="form-check-label" for="private-id2">
                                                Private
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="people-id2" checked="">
                                            <label class="form-check-label" for="people-id2">
                                                Select People
                                            </label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3 ">
                                    <label class="form-label">Status</label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option selected="">Active</option>
                                        <option>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Edit Leads -->



    <!-- Delete Modal -->
    <div class="modal fade" id="delete_modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                        <i class="ti ti-trash-x fs-36"></i>
                    </span>
                    <h4 class="mb-1">Confirm Delete</h4>
                    <p class="mb-3">You want to delete all the marked items, this cant be undone once you delete.</p>
                    <div class="d-flex justify-content-center">
                        <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>
                        <a href="" class="btn btn-danger">Yes, Delete</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Delete Modal -->

@endsection