@props([
    'title' => 'New Car From',
    'method' => 'POST',
    'uri' => '#',
    'id' => 'form',
    'js' => 'create.car.js',
])

<div class="row justify-content-center">
    <div class="col col-sm-12 col-md-5 col-lg-4 col-xlg-3">

        <!-- .card start -->
        <div class="card card-primary">

            <!-- .card-header start -->
            <div class="card-header">
                <h3 class="card-title">{{ $title }}</h3>
            </div><!-- /.card-header -->

            <!-- form start -->
            <form id="{{ $id }}"
                  method="{{ $method }}"
                  action="{{ $uri }}"
                  enctype="multipart/form-data">
                @csrf

                <div class="card-body">

                    <x-select name="model"
                              :options="$model"
                              label="Model"
                              class="text-uppercase"
                              :selected="$car?->model"></x-factory.select>
                        <x-select name="type"
                                  :options="$type"
                                  label="Type"
                                  class="text-uppercase"
                                  :selected="$car?->type"></x-factory.select>
                            <x-select name="engine"
                                      :options="$engine"
                                      label="Engine"
                                      class="text-uppercase"
                                      :selected="$car?->engine"></x-factory.select>
                                <x-select name="transmission"
                                          :options="$transmission"
                                          label="Transmission"
                                          class="text-uppercase"
                                          :selected="$car?->transmission"></x-factory.select>

                                    <div class="form-group">
                                        <label for="reg_number">Registration number</label>
                                        <input id="reg_number"
                                               type="text"
                                               name="reg_number"
                                               value="{{ $car?->reg_number }}"
                                               class="form-control"
                                               placeholder="registration number">
                                    </div>

                                    <div class="form-group">
                                        <label for="daily_price">Daily price</label>
                                        <input id="daily_price"
                                               type="number"
                                               name="daily_price"
                                               value="{{ $car?->daily_price }}"
                                               class="form-control"
                                               placeholder="car rental price / day"
                                               min="0"
                                               step="0.01">
                                    </div>

                                    <x-select name="status"
                                              :options="$status"
                                              label="Status"
                                              class="text-uppercase"
                                              :selected="($car?->status ?? 1) == 1 ? 1 : 0"></x-factory.select>

                                        @if (!empty($car->image_path))
                                            <div class="form-group">
                                                <label for="">Uploaded image</label>
                                                <div class="rounded-0 text-center w-100"
                                                     style="width: 300px;">
                                                    <img src="{{ asset('storage/' . $car->image_path) }}"
                                                         class="img-fluid img-thumbnail"
                                                         alt="Uploaded Image"
                                                         style="max-height: 200px;">
                                                </div>
                                            </div>
                                            <div class="form-group text-center">
                                                <button id="remove-image"
                                                        data-id="{{ $car->id }}"
                                                        type="button"
                                                        class="btn btn-sm btn-danger"
                                                        style="width: 300px;">
                                                    Remove image
                                                </button>
                                            </div>
                                        @endif

                                        <div class="form-group">
                                            <label for="image">Image upload</label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file"
                                                           name="image"
                                                           class="custom-file-input"
                                                           id="image">
                                                    <label class="custom-file-label"
                                                           for="image">Choose file</label>
                                                </div>
                                            </div>
                                        </div>
                </div><!-- /.card-body -->

                <div class="card-footer bg-white">
                    <button id="submit"
                            type="submit"
                            class="btn btn-success w-100">Submit</button>
                </div>
            </form>

        </div><!-- /.card -->

    </div>
</div>

@section('scripts')
    <script src="{{ asset('assets/js/admin/' . $js) }}"></script>
@endsection
