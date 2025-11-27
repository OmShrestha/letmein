@extends("components.frontend.layouts.master")

@section('content')

    <section class="faq-section space-bottom fix section-padding">
        <div class="container">
            <div class="row g-4 justify-content-between align-items-end">
                <div class="col-lg-12">
                    <div class="section-title text-center mb-4">
                        <span class="font-gv fs-1 fw-bold text-dark">Support</span>
                        <h2 class="black my-4">Frequently <span class="text-company fw-bold font-outfit">Asked Questions</span></h2>
                        <p class="fs-5">Find answers to your most common skincare and treatment questions. Our FAQ section provides helpful insights to guide you through our services and ensure a seamless experience at Let Me In.</p>
                    </div>

                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general-tab-pane" type="button" role="tab" aria-controls="general-tab-pane" aria-selected="true">General</button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="treatment-tab" data-bs-toggle="tab" data-bs-target="#treatment-tab-pane" type="button" role="tab" aria-controls="treatment-tab-pane" aria-selected="false">Treatment</button>
                        </li>
                    </ul>
                    
                    <div class="tab-content mt-4" id="myTabContent">
                        <div class="tab-pane fade show active" id="general-tab-pane" role="tabpanel" aria-labelledby="general-tab" tabindex="0">
                            <div class="accordion border-0 d-flex flex-column gap-xxl-4 gap-3" id="accordionExample">
                                <div class="accordion-item white-bg">
                                    <div class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            Wellness Begins with Us
                                        </button>
                                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Health care is a vital aspect of maintaining overall well-being, encompassing a range of services from preventive care to treatment</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item white-bg">
                                    <div class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                            Quality health close to home
                                        </button>
                                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Health care is a vital aspect of maintaining overall well-being, encompassing a range of services from preventive care to treatment</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item white-bg">
                                    <div class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                            A healthy tomorrow starts today
                                        </button>
                                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Health care is a vital aspect of maintaining overall well-being, encompassing a range of services from preventive care to treatment</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item white-bg">
                                    <div class="accordion-header" id="headingfour">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
                                            Caring for you every step of the way
                                        </button>
                                        <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingfour" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Health care is a vital aspect of maintaining overall well-being, encompassing a range of services from preventive care to treatment</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="treatment-tab-pane" role="tabpanel" aria-labelledby="treatment-tab" tabindex="0">
                            <div class="accordion border-0 d-flex flex-column gap-xxl-4 gap-3" id="accordionExample">
                                <div class="accordion-item white-bg">
                                    <div class="accordion-header" id="headingOne1">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne1" aria-expanded="true" aria-controls="collapseOne1">
                                            Wellness Begins with Us
                                        </button>
                                        <div id="collapseOne1" class="accordion-collapse collapse show" aria-labelledby="headingOne1" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Health care is a vital aspect of maintaining overall well-being, encompassing a range of services from preventive care to treatment</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item white-bg">
                                    <div class="accordion-header" id="headingTwo2">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo2" aria-expanded="false" aria-controls="collapseTwo2">
                                            Quality health close to home
                                        </button>
                                        <div id="collapseTwo2" class="accordion-collapse collapse" aria-labelledby="headingTwo2" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Health care is a vital aspect of maintaining overall well-being, encompassing a range of services from preventive care to treatment</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item white-bg">
                                    <div class="accordion-header" id="headingThree3">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree3" aria-expanded="false" aria-controls="collapseThree3">
                                            A healthy tomorrow starts today
                                        </button>
                                        <div id="collapseThree3" class="accordion-collapse collapse" aria-labelledby="headingThree3" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Health care is a vital aspect of maintaining overall well-being, encompassing a range of services from preventive care to treatment</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item white-bg">
                                    <div class="accordion-header" id="headingfour4">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour4" aria-expanded="false" aria-controls="collapsefour4">
                                            Caring for you every step of the way
                                        </button>
                                        <div id="collapsefour4" class="accordion-collapse collapse" aria-labelledby="headingfour4" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p>Health care is a vital aspect of maintaining overall well-being, encompassing a range of services from preventive care to treatment</p>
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
    </section>

@endsection