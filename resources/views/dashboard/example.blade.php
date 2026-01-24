@extends('dashboard.partials.layouts.master')

@section('title', 'Pages | FabKin Admin & Dashboards Template')

@section('title-sub', 'Pages')
@section('pagetitle', 'Profile')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection

@section('content')

    <div id="layout-wrapper">
        <div class="row">
            <div class="col-12">
                <div class="mb-6">
                    <ul class="nav nav-pills" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab"
                                data-bs-target="#profile-tab-pane" type="button" role="tab"
                                aria-controls="profile-tab-pane" aria-selected="false">Eligible Candidates</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="information-tab" data-bs-toggle="tab"
                                data-bs-target="#information-tab-pane" type="button" role="tab"
                                aria-controls="information-tab-pane" aria-selected="true">Not Eligible Candidates</button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content" id="myTabContent">
                   <div class="tab-pane fade show active" id="profile-tab-pane" role="tabpanel"
                        aria-labelledby="profile-tab" tabindex="0">
                        <div class="card">
                            <div class="card-body p-6">
                                <div class="table-box table-responsive">
                            <table class="table text-nowrap align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Department</th>
                                        <th scope="col">Division</th>
                                        <th scope="col">Salary</th>
                                        <th scope="col">Contact No.</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Employment Type</th>
                                        <th scope="col">Work Hours</th>
                                        <th scope="col">Experience Level</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Marketing Team</td>
                                        <td>Project Management</td>
                                        <td>$65,000 per year</td>
                                        <td>+1 234-567-8901</td>
                                        <td>alex.foster@example.com</td>
                                        <td><span class="badge bg-success-subtle text-success">Full-Time</span></td>
                                        <td>9 AM - 5 PM</td>
                                        <td><span class="badge bg-primary-subtle text-primary">Mid-Level</span></td>
                                    </tr>
                                    <tr>
                                        <td>IT Department</td>
                                        <td>Software Development</td>
                                        <td>$95,000 per year</td>
                                        <td>+1 987-654-3210</td>
                                        <td>jessica.smith@example.com</td>
                                        <td><span class="badge bg-success-subtle text-success">Full-Time</span></td>
                                        <td>10 AM - 6 PM</td>
                                        <td><span class="badge bg-warning-subtle text-warning">Senior</span></td>
                                    </tr>
                                    <tr>
                                        <td>HR Department</td>
                                        <td>Employee Relations</td>
                                        <td>$58,000 per year</td>
                                        <td>+1 456-789-0123</td>
                                        <td>michael.johnson@example.com</td>
                                        <td><span class="badge bg-danger-subtle text-danger">Part-Time</span></td>
                                        <td>10 AM - 3 PM</td>
                                        <td><span class="badge bg-secondary-subtle text-secondary">Junior</span></td>
                                    </tr>
                                    <tr>
                                        <td>Sales Team</td>
                                        <td>Business Development</td>
                                        <td>$75,000 per year</td>
                                        <td>+1 321-654-0987</td>
                                        <td>emily.carter@example.com</td>
                                        <td><span class="badge bg-success-subtle text-success">Full-Time</span></td>
                                        <td>8 AM - 4 PM</td>
                                        <td><span class="badge bg-primary-subtle text-primary">Mid-Level</span></td>
                                    </tr>
                                    <tr>
                                        <td>Finance</td>
                                        <td>Accounting</td>
                                        <td>$70,000 per year</td>
                                        <td>+1 765-432-1098</td>
                                        <td>robert.miller@example.com</td>
                                        <td><span class="badge bg-success-subtle text-success">Full-Time</span></td>
                                        <td>9 AM - 5 PM</td>
                                        <td><span class="badge bg-warning-subtle text-warning">Senior</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="information-tab-pane" role="tabpanel"
                        aria-labelledby="information-tab" tabindex="0">
                        <div class="card">
                            <div class="card-body p-6">
                                <form action="#" method="POST" class="py-4">
                                    <div class="row g-5">
                                        <div class="col-lg-4">
                                            <div class="tab-pane fade show active" id="html-label-input-required"
                                                role="tabpanel" aria-labelledby="html-label-input-required-tab"
                                                tabindex="0">
                                                <label for="labelInputRequired" class="form-label">Name<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" placeholder="Enter Your Name" class="form-control"
                                                    id="labelInputRequired" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="inputExample26" class="form-label">Email<span
                                                    class="text-danger ms-1">*</span></label>
                                            <div class="form-icon">
                                                <input type="email" class="form-control" id="inputExample26"
                                                    placeholder="example@gmail.com">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label class="form-label" for="contact-number">Contact Number</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-secondary-200"
                                                    id="basic-addon1">+91</span>
                                                <input type="text" class="form-control" id="contact-number"
                                                    name="contact-number" placeholder="123-456-7890">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label class="form-label" for="simple-date">Select Date:</label>
                                            <input type="text" class="form-control" id="simple-date"
                                                name="simple-date" placeholder="MM/DD/YYYY">
                                            <small class="text-muted">Example: 10/31/2024</small>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="validationCustom04" class="form-label">Gender</label>
                                            <select id="gender-choice">
                                                <option value="male">Male</option>
                                                <option value="female">Female</option>
                                                <option value="other">Other</option>
                                            </select>
                                            <div class="invalid-feedback">
                                                Please select a valid state.
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="website" class="form-label">Website (optional)<span
                                                    class="text-danger ms-1">*</span></label>
                                            <div class="input-group">
                                                <input class="form-control" type="url" id="website" name="website"
                                                    placeholder="Enter your website URL">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="addressInputLayout4" class="form-label">Address<span
                                                    class="text-danger ms-1">*</span></label>
                                            <div class="form-group">
                                                <input class="form-control form-control-icon" id="addressInputLayout4"
                                                    placeholder="Address" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="zipCodeLayout1" class="form-label">Zip Code<span
                                                    class="text-danger ms-1">*</span></label>
                                            <div class="form-icon">
                                                <i class="ri-map-pin-2-line text-muted"></i>
                                                <input type="text" class="form-control form-control-icon"
                                                    id="zipCodeLayout1" placeholder="Zip Code" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="stateSelect2Layout4" class="form-label">State</label>
                                            <div class="form-icon">
                                                <select id="state-choice">
                                                    <option value="AL">Alabama</option>
                                                    <option value="AK">Alaska</option>
                                                    <option value="AZ">Arizona</option>
                                                    <option value="AR">Arkansas</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 d-flex justify-content-end gap-2 flex-shrink-0 mt-8">
                                            <button type="button" class="btn btn-light-dark text-body">Cancel</button>
                                            <button type="button" class="btn btn-primary">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div><!--End container-fluid-->
    </main><!--End app-wrapper-->

@endsection

@section('js')

    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/profile-setting.init.js') }}"></script>
    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
