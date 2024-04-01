<x-app-layout :assets="$assets ?? []">
    <div class="px-5 pt-5 mt-5">
        <div class="container-fluid p-1">
            @for ( $count = 0; $count < 6; $count++ )
            <div class="row">
                <div class="card p-0">
                    <div class="d-flex bd-highlight p-0">
                        <div class="flex-shrink-1 bd-highlight bg-success d-flex align-items-center">
                            <h4 class="p-3 text-white">Potable!</h4>
                        </div>
                        <div class="p-2 w-100 bd-highlight row">
                            <div class="col-2 text-wrap d-flex align-items-center">
                                <p>Brgy. Limaong  Well, Dela Cruz residence</p>
                            </div>
                            <div class="col d-flex align-items-center">
                                <p>pH: <span class="badge bg-success p-1">passed</span></p>
                            </div>
                            <div class="col d-flex align-items-center">
                                <p>Lead: <span class="badge bg-success p-1">passed</span></p>
                            </div>
                            <div class="col d-flex align-items-center">
                                <p>Nitrate: <span class="badge bg-success p-1">passed</span></p>
                            </div>
                            <div class="col d-flex align-items-center">
                                <p>Chlorine: <span class="badge bg-success p-1">passed</span></p>
                            </div>
                            <div class="col d-flex align-items-center">
                                <p>Turbidity: <span class="badge bg-success p-1">passed</span></p>
                            </div>
                            <div class="col d-flex align-items-center">
                                <p>TDS: <span class="badge bg-success p-1">passed</span></p>
                            </div>
                            <div class="col d-flex align-items-center">
                                <p>Coliform: <span class="badge bg-success p-1">passed</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</x-app-layout>