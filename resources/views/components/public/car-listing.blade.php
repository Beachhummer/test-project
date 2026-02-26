@props([
    'cars' => [],
    'dateRange' => '',
    'scrollTo' => '',
])

@if ($scrollTo == 'cars')
    <!-- Car Listing Section -->
    <section id="cars"
             class="team section">

        <!-- Section Cars -->
        <div class="container section-title"
             data-aos="fade-up">
            <h2>Cars</h2>
            <p>our Cars</p>
        </div><!-- End Cars Title -->

        <div class="container">
            <div class="row gy-4">
                @if (!empty($cars))

                    @foreach ($cars as $car)
                        <div class="col-lg-3 col-md-6 d-flex align-items-stretch"
                             data-aos="fade-up"
                             data-aos-delay="100">
                            <a
                               href="{{ route('book-a-car.show', [
                                   'car' => $car->id,
                                   'dateRange' => $dateRange,
                               ]) }}">

                                <div class="team-member">
                                    <div class="member-img">
                                        <img src="{{ asset('storage/' . $car->image_path) }}"
                                             class="img-fluid"
                                             alt="{{ $car->getCarTitle() }}">
                                    </div>
                                    <div class="member-info text-center">
                                        <h4>{{ $car->getCarTitle() }}</h4>
                                        <span>{{ $car->getCartStats() }}</span>
                                    </div>
                                </div>

                            </a>
                        </div><!-- End Team Member -->
                    @endforeach
                @else
                    <div class="col-12 text-center">
                        <h1>We are sorry, no cars available for these days</h1>
                    </div>
                @endif
            </div>

        </div>

    </section><!-- /Team Section -->
@endif
