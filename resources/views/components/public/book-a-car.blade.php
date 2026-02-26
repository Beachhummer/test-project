@props([
    'cars' => [],
    'car' => null,
    'dateRange' => '',
    'days' => null,
    'fullPrice' => null,
]),

@if (!empty($car) && !empty($dateRange))
    <!-- Booking Section -->
    <section id="booking"
             class="contact section">

        <!-- Booking Title -->
        <div class="container section-title"
             data-aos="fade-up">
            <h2>Booking</h2>
            <p>Book a car</p>
        </div><!-- End Booking Title -->

        <div class="container"
             data-aos="fade-up"
             data-aos-delay="100">

            <div class="row gy-4 justify-content-md-center justify-content-lg-start">

                <!-- Car Info -->
                <div class="col-lg-4 col-md-6 d-flex align-items-stretch"
                     data-aos="fade-up"
                     data-aos-delay="100">

                    <div class="team-member w-100">
                        <div class="member-img">
                            <img src="{{ asset('storage/' . $car->image_path) }}"
                                 class="img-fluid"
                                 alt="">
                        </div>
                        <div class="member-info text-center">
                            <h4>{{ $car?->getCarTitle() }}</h4>
                            <span>{{ $car?->getCartStats() }}</span>
                        </div>
                    </div>

                </div><!-- End Car Info -->

                <!-- Booking Form -->
                <div class="col-lg-8">
                    <form action="{{ $car->id }}"
                          method="POST"
                          class="php-email-form"
                          data-aos="fade-up"
                          data-aos-delay="200">
                        @csrf
                        <input type="hidden"
                               value="{{ $dateRange }}"
                               name="date_range">
                        <div class="row gy-4">

                            <div class="col-md-6">
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       placeholder="Your Name"
                                       required="">
                            </div>

                            <div class="col-md-6 ">
                                <input type="text"
                                       class="form-control"
                                       name="email"
                                       placeholder="Your Email"
                                       required="">
                            </div>

                            <div class="col-md-4">
                                <input type="text"
                                       class="form-control"
                                       name="country"
                                       placeholder="Country"
                                       required="">
                            </div>

                            <div class="col-md-4">
                                <input type="text"
                                       class="form-control"
                                       name="state"
                                       placeholder="State"
                                       required="">
                            </div>

                            <div class="col-md-4">
                                <input type="text"
                                       class="form-control"
                                       name="postcode"
                                       placeholder="Postcode"
                                       required="">
                            </div>

                            <div class="col-md-4">
                                <input type="text"
                                       class="form-control"
                                       name="city"
                                       placeholder="City"
                                       required="">
                            </div>

                            <div class="col-md-4">
                                <input type="text"
                                       class="form-control"
                                       name="street"
                                       placeholder="Street"
                                       required="">
                            </div>

                            <div class="col-md-4">
                                <input type="text"
                                       class="form-control"
                                       name="phone"
                                       placeholder="Phone number"
                                       required="">
                            </div>

                            <div class="col-md-12">
                                <div class="p-3 mb-3">
                                    <h5 class="mb-3">Booking Summary</h5>

                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td><strong class="text-muted">Car:</strong></td>
                                                <td class="text-end">{{ $car?->getCarTitle() }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong class="text-muted">Booked days:</strong></td>
                                                <td class="text-end">{{ $dateRange }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong class="text-muted">Days:</strong></td>
                                                <td class="text-end">{{ $days }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong class="text-muted">Daily Price:</strong></td>
                                                <td class="text-end">{{ number_format($car?->daily_price, 2) }}</td>
                                            </tr>
                                            <tr class="border-top">
                                                <td><strong>Total Price:</strong></td>
                                                <td class="text-end">{{ number_format($fullPrice, 2) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="col-md-12 text-center">
                                <div class="loading">Loading</div>
                                <div class="error-message"></div>
                                <div class="sent-message">Your message has been sent. Thank you!</div>

                                <button type="submit">Bookin</button>
                            </div>

                        </div>
                    </form>
                </div><!-- End Booking Form -->

            </div>

        </div>

    </section><!-- /Booking Section -->
@endif
