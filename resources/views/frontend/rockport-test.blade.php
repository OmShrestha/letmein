@extends("components.frontend.layouts.master")

@section('pagename')
    Contact Us
@endsection

@section('content')
 <!-- Breadcrumb Section Begin -->
 <section class="breadcrumb-section set-bg" data-setbg="{{ asset('assets/lfm/static/breadcrumb-bg.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb-text">
                        <h2>CARDIOVASCULAR ENDURANCE</h2>
                        <div class="bt-option">
                            <a href="./index.html">Home</a>
                            <span>Cardiovascular Endurance</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- BMI Calculator Section Begin -->
    <section class="bmi-calculator-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="section-title chart-title">
                        <span>check your body</span>
                        <h2>CARDIOVASCULAR ENDURANCE CHART</h2>
                    </div>
                    <div class="chart-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Bmi</th>
                                    <th>WEIGHT STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="point">Below 18.5</td>
                                    <td>Underweight</td>
                                </tr>
                                <tr>
                                    <td class="point">18.5 - 24.9</td>
                                    <td>Healthy</td>
                                </tr>
                                <tr>
                                    <td class="point">25.0 - 29.9</td>
                                    <td>Overweight</td>
                                </tr>
                                <tr>
                                    <td class="point">30.0 - and Above</td>
                                    <td>Obese</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="section-title chart-calculate-title">
                        <span>check your body</span>
                        <h2>CHECK YOUR CARDIOVASCULAR ENDURANCE CAPABILITY</h2>
                    </div>
                    <div class="chart-calculate-form">
                        <p>The Rockport Walk Test is a straightforward method for estimating an individual's VO2 max, which measures cardiovascular fitness. To conduct the test, participants should wear comfortable clothing and proper footwear and begin with a brief warm-up of about 5 to 10 minutes of light stretching. Once prepared, participants walk as fast as they can for 1 mile (1.6 kilometers) on a flat, measured surface, with the time taken to complete the distance being recorded. After finishing the walk, the participant's heart rate is measured immediately, preferably using a heart rate monitor or by manually taking the pulse for 15 seconds and multiplying by four to get the beats per minute.
                            To calculate VO2 max, the following formula is used: VO2 max = 132.853 - (0.0769 × weight in pounds) - (0.3877 × age in years) + (6.315 × gender) - (3.2649 × time in minutes) - (0.1565 × heart rate). In this formula, weight refers to the participant's weight in pounds, age is in years, and gender is represented by 0 for females and 1 for males. The time taken to complete the mile is in minutes, and the heart rate is the measurement taken immediately after the walk. The resulting VO2 max can then be compared to normative data to assess the individual's cardiovascular fitness level.</p>
                            <iframe width="640px" height="480px" src="https://forms.office.com/Pages/ResponsePage.aspx?id=r-eR8ZzfSkynxv_ltk-lz2TgSSmu82FBiL9xiBqN7JFURDk0Rlk1Ujc0TlUySDBFM1JSUTdOOE8yMi4u&embed=true" frameborder="0" marginwidth="0" marginheight="0" style="border: none; max-width:100%; max-height:100vh" allowfullscreen webkitallowfullscreen mozallowfullscreen msallowfullscreen> </iframe>
                        <!-- <form action="#">
                            <div class="row">
                                <div class="col-sm-6">
                                    <input type="text" placeholder="Height / cm">
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" placeholder="Weight / kg">
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" placeholder="Age">
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" placeholder="Sex">
                                </div>
                                <div class="col-lg-12">
                                    <button type="submit">Calculate</button>
                                </div>
                            </div>
                        </form> -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- BMI Calculator Section End -->

 
     <!-- Get In Touch Section Begin -->
     <div class="gettouch-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="gt-text">
                        <i class="fa fa-map-marker"></i>
                        <p>114, Terrace Road, Perth,<br/> WA 6000</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gt-text">
                        <i class="fa fa-mobile"></i>
                        <ul>
                            <li>0433965679</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gt-text email">
                        <i class="fa fa-envelope"></i>
                        <p>binod@shresthabinod.com.au</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Get In Touch Section End -->

    @endsection
