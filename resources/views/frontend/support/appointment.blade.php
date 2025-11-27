@extends("components.frontend.layouts.master")

@section('content')
    <!-- Contact Section Start -->
    <section class="contact-section section-padding fix">
        <div class="container">
            <div class="space-bottom">
                <div class="row g-xl-6 g-4 contact-info-area">
                    <div class="d-flex col-lg-4 col-md-6 col-sm-6">
                        <div class="content w-100">
                            <div class="contact-info mb-4">
                                <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
                                <div class="cont">
                                    <h4 class="fw-bold black d-block mb-1">Our Clinics</h4>
                                    <p class="pra fs-seven">New Baneshwor, Kathmandu</p>
                                    <p class="pra fs-seven">Maharajgunj, Kathmandu</p>
                                </div><hr>
                                <div class="cont">
                                    <h4 class="fw-bold black d-block mb-1">Send a message</h4>
                                    <a href="mailto:info@letmein.com.np" class="pra fs-seven">
                                        info@letmein.com.np
                                    </a>
                                </div>
                            </div>
    
                            <div class="contact-info">
                                <div class="icon"><i class="fa-solid fa-phone"></i></div>
                                <div class="cont">
                                    <h4 class="fw-bold black d-block mb-1">Call Us Today</h4>
                                    <a href="mailto:Company@mail.com" class="pra fs-seven">01-4790110, 01-4791220</a>
                                    <p>New Baneshwor</p><hr>
                                    <a href="mailto:Company@mail.com" class="pra fs-seven">01-5911951, 01-5911952</a>
                                    <p>Maharajgunj</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex col-lg-8 col-md-6 col-sm-6">
                        <form id="appointmentForm" class="appointment-form px-xl-10 px-6 pb-5 pt-0" data-url="{{ route('appointment.ajax.submit') }}">
                            @csrf
                            <div class="section-title mb-5 pt-5">
                                <span class="font-gv fs-1 fw-bold text-dark">Contact Us</span>
                                <h2 class="black my-4">Book an Appointment</h2>
                                <p class="fs-5">With cutting-edge korean technology and a compassionate approach, we aim to make your skin care experience comfortable and stress-free.</p>
                            </div>
                            <div class="row g-lg-4 g-3">
                                <div class="col-lg-6">
                                    <input type="text" name="name" placeholder="Your Name" required />
                                </div>

                                <div class="col-lg-6">
                                    <input type="email" name="email" placeholder="Your Email" required />
                                </div>

                                <div class="col-lg-6">
                                    <input type="text" name="mobile" placeholder="Phone Number" required />
                                </div>

                                <div class="col-lg-6">
                                    <select class="form-control" name="treatment" required>
                                        <option value="" selected disabled>Select Treatment</option>
                                        <option>Hair Transplant</option>
                                        <option>Hair Removal Treatment</option>
                                        <option>Facials</option>
                                        <option>Anti Aging Treatment</option>
                                        <option>Scar Treatment</option>
                                        <option>Hair Restoration Treatment</option>
                                        <option>Tattoo Removal</option>
                                        <option>Acne Treatment</option>
                                        <option>Melasma Treatment</option>
                                    </select>
                                </div>

                                <div class="col-lg-12">
                                    <textarea name="message" placeholder="Message" rows="5"></textarea>
                                </div>

                                <div class="col-lg-12">
                                <button type="submit" class="common-btn box-style p2-bg w-100 text-nowrap d-inline-flex justify-content-center align-items-center gap-xxl-2 gap-2 fs18 fw-semibold white overflow-hidden rounded100">
                                        Book An Appointment <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                                <div id="responseMessage" class="mt-4 text-center fw-bold fs-5"></div>
                            </div>
                        </form>
                        
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-lg-6 my-3">
                        <h3>New Baneshwor Branch</h3>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1205.4769987780912!2d85.33129803082609!3d27.689147230335127!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb19bdc59ecb6d%3A0x7b189aed8e9cf900!2sKorean%20Aesthetic%20Let%20Me%20in%20New%20Baneshwor!5e0!3m2!1sen!2snp!4v1758851200695!5m2!1sen!2snp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <div class="col-lg-6 my-3">
                        <h3>Maharajgunj Branch</h3>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28256.965947583863!2d85.31286598341009!3d27.71355802543106!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb19005d0440ab%3A0x439fd1863d6a0b9b!2sKorean%20Aesthetic%20Let%20Me%20in%20maharajgunj!5e0!3m2!1sen!2snp!4v1758851267938!5m2!1sen!2snp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
      
</div>

@endsection

@section('scripts')
<script src="{{ asset('assets/frontend/js/appointment.js') }}"></script>
@endsection