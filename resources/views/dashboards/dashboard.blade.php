<x-app-layout :assets="$assets ?? []">
    <div class="container mt-5 pt-5">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4">
            <div class="col">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">pH</h5>
                        <img src="{{ asset('images/test_strip/pH.png') }}" alt="pH" width="80%" height="160">
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Test type:</strong> Paper Strip</li>
                        <li class="list-group-item"><strong>Reading:</strong> 7.5</li>
                        <li class="list-group-item"><strong>Result:</strong>
                            <span class="badge bg-success">passed</span>
                        </li>
                    </ul>
                    <div class="card-body">
                        <a href="#" class="card-link">more details...</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Lead</h5>
                        <img src="{{ asset('images/test_strip/lead.png') }}" alt="lead" width="80%" height="160">
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Test type:</strong> Paper Strip</li>
                        <li class="list-group-item"><strong>Reading:</strong> 5 mg/L</li>
                        <li class="list-group-item"><strong>Result:</strong> <span
                                class="badge bg-success">passed</span></li>
                    </ul>
                    <div class="card-body">
                        <a href="#" class="card-link">more details...</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Nitrate</h5>
                        <img src="{{ asset('images/test_strip/nitrate.png') }}" alt="nitrate" width="80%" height="160">
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Test type:</strong> Paper Strip</li>
                        <li class="list-group-item"><strong>Reading:</strong> 0 mg/L</li>
                        <li class="list-group-item"><strong>Result:</strong> <span
                                class="badge bg-success">passed</span></li>
                    </ul>
                    <div class="card-body">
                        <a href="#" class="card-link">more details...</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Chlorine</h5>
                        <img src="{{ asset('images/test_strip/chlorine.png') }}" alt="chlorine" width="80%" height="160">
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Test type:</strong> Paper Strip</li>
                        <li class="list-group-item"><strong>Reading:</strong> 0.5 mg/L</li>
                        <li class="list-group-item"><strong>Result:</strong> <span
                                class="badge bg-success">passed</span></li>
                    </ul>
                    <div class="card-body">
                        <a href="#" class="card-link">more details...</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Turbidity</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Test type:</strong> turbidity sensor</li>
                        <li class="list-group-item"><strong>Reading:</strong> 10 <-> 11.2</li>
                        <li class="list-group-item"><strong>Result:</strong> <span
                                class="badge bg-success">passed</span></li>
                    </ul>
                    <div class="card-body">
                        <a href="#" class="card-link">more details...</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">TDS</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Test type:</strong> tds sensor</li>
                        <li class="list-group-item"><strong>Reading:</strong> 4.5 <-> 5.6</li>
                        <li class="list-group-item"><strong>Result:</strong> <span
                                class="badge bg-success">passed</span></li>
                    </ul>
                    <div class="card-body">
                        <a href="#" class="card-link">more details...</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Coliform</h5>
                        <svg class="bd-placeholder-img" width="100%" height="160"
                            xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: Image"
                            preserveAspectRatio="xMidYMid slice" focusable="false">
                            <title>Placeholder</title>
                            <rect width="100%" height="100%" fill="#868e96"></rect><text x="50%" y="50%"
                                fill="#dee2e6" dy=".3em">Image</text>
                        </svg>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Test type:</strong> varify e. coli Test</li>
                        <li class="list-group-item"><strong>Reading:</strong> Yellow</li>
                        <li class="list-group-item"><strong>Result:</strong> <span
                                class="badge bg-success">passed</span></li>
                    </ul>
                    <div class="card-body">
                        <a href="#" class="card-link">more details...</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
