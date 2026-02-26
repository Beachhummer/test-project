@props([
    'dateRange' => '',
])

<section id="quick-book"
         class="contant section my-5">
    <div class="container">
        <div class="book-in row mt-5 justify-content-center">
            <div class="col-12 text-center mt-5">
                <h1>Pick a date for your journey</h1>
            </div>
            <div class="col-12 col-md-6 col-lg-4 mb-5">
                <form id="booking"
                      action="/booking"
                      method="POST"
                      class="py-5">
                    @csrf
                    <div class="d-flex justify-content-center">
                        <input type="text"
                               id="date-range"
                               value="{{ $dateRange }}"
                               name="date-range"
                               class="colored-input"
                               placeholder="pick a date">
                        <input type="submit"
                               value="quick-book">
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
