<x-app-layout :assets="$assets ?? []">
    <style>
    .hover:hover {
        outline: 2px solid #007bff;
    }
    </style>
    <div class="container mt-5 pt-5">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Test Results</h4>
                    <button class="btn btn-success" onclick="$('#save_modal').modal('show');">
                        Save Results
                    </button>
                </div>
            </div>
            <div class="card-body row row-cols-1 row-cols-md-2 row-cols-lg-4">
                <div class="col">
                    <div class="card hover">
                        <div class="card-body text-center">
                            <h5 class="card-title">pH</h5>
                            <img src="{{ asset('images/test_strip/pH.png') }}" alt="pH" width="80%"
                                height="160">
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Test type:</strong> Paper Strip</li>
                            <li class="list-group-item"><strong>Reading:</strong> 6.9 mg/L</li>
                            <li class="list-group-item"><strong>Result:</strong>
                                <span class="badge bg-success">PASSED</span>
                            </li>
                        </ul>
                        <div class="card-body">
                            <a href="#" class="card-link more-details">more details...</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card hover">
                        <div class="card-body text-center">
                            <h5 class="card-title">Lead</h5>
                            <img src="{{ asset('images/test_strip/lead.png') }}" alt="lead" width="80%"
                                height="160">
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Test type:</strong> Paper Strip</li>
                            <li class="list-group-item"><strong>Reading:</strong> 0.01 mg/L</li>
                            <li class="list-group-item"><strong>Result:</strong> <span
                                    class="badge bg-success">PASSED</span></li>
                        </ul>
                        <div class="card-body">
                            <a href="#" class="card-link more-details">more details...</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card hover">
                        <div class="card-body text-center">
                            <h5 class="card-title">Nitrate</h5>
                            <img src="{{ asset('images/test_strip/nitrate.png') }}" alt="nitrate" width="80%"
                                height="160">
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Test type:</strong> Paper Strip</li>
                            <li class="list-group-item"><strong>Reading:</strong> 9.98 mg/L</li>
                            <li class="list-group-item"><strong>Result:</strong> <span
                                    class="badge bg-success">PASSED</span></li>
                        </ul>
                        <div class="card-body">
                            <a href="#" class="card-link more-details">more details...</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card hover">
                        <div class="card-body text-center">
                            <h5 class="card-title">Chlorine</h5>
                            <img src="{{ asset('images/test_strip/chlorine.png') }}" alt="chlorine" width="80%"
                                height="160">
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Test type:</strong> Paper Strip</li>
                            <li class="list-group-item"><strong>Reading:</strong> 0.04 mg/L</li>
                            <li class="list-group-item"><strong>Result:</strong> <span
                                    class="badge bg-success">PASSED</span></li>
                        </ul>
                        <div class="card-body">
                            <a href="#" class="card-link more-details">more details...</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card hover">
                        <div class="card-body text-center">
                            <h5 class="card-title">Turbidity</h5>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Test type:</strong> turbidity sensor</li>
                            <li class="list-group-item"><strong>Reading:</strong> 0 mg/L</li>
                            <li class="list-group-item"><strong>Result:</strong> <span
                                    class="badge bg-success">PASSED</span></li>
                        </ul>
                        <div class="card-body">
                            <a href="#" class="card-link more-details">more details...</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card hover">
                        <div class="card-body text-center">
                            <h5 class="card-title">TDS</h5>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Test type:</strong> tds sensor</li>
                            <li class="list-group-item"><strong>Reading:</strong> 8 mg/L</li>
                            <li class="list-group-item"><strong>Result:</strong> <span
                                    class="badge bg-success">PASSED</span></li>
                        </ul>
                        <div class="card-body">
                            <a href="#" class="card-link more-details">more details...</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card hover">
                        <div class="card-body text-center">
                            <h5 class="card-title">Coliform</h5>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Test type:</strong> varify e. coli Test</li>
                            <li class="list-group-item"><strong>Reading:</strong> Negative</li>
                            <li class="list-group-item"><strong>Result:</strong> <span
                                    class="badge bg-success">PASSED</span></li>
                        </ul>
                        <div class="card-body">
                            <a href="#" class="card-link more-details">more details...</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal for more details -->
    <div class="modal fade" id="more_details_modal" tabindex="-1" data-bs-backdrop="static"
        data-bs-keyboard="true" role="dialog" aria-labelledby="more_details_modal_title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="more_details_modal_title">
                        More Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">Body</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal for save records -->
    <div class="modal fade" id="save_modal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="true"
        role="dialog" aria-labelledby="save_modal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="save_modal_title">
                        Save to history
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">Body</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" onclick="save()">
                        Save
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).on('click', '.more-details', function() {
            $('#more_details_modal').modal('show');
        });

        function save() {
            Swal.fire({
                icon: "question",
                title: "Are you sure?",
                showDenyButton: true,
                confirmButtonText: "Save",
                denyButtonText: `Don't save`,
                text: "By clicking save, you agree to save any information provided and be displayed to the public",
                footer: '<a href="#">Privacy Policy</a>',
            });
        }
    </script>
</x-app-layout>
