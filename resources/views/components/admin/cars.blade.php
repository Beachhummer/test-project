@props([
    'titles' => ['Model', 'Type', 'Engine', 'Transmission', 'Reg. number', 'Rental price', 'Image uploaded', 'Status'],
    'items' => ['model', 'type', 'engine', 'transmission', 'reg_number', 'daily_price', 'image_path', 'status'],
    'cars' => $cars,
])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Cars</h3>

                <div class="card-tools">
                    <div class="input-group input-group-sm"
                         style="width: 105px;">

                        <div class="input-group-append ml-3">
                            <a href="/admin/create/car"
                               type="submit"
                               class="btn btn-success">
                                <i class="fas fa-plus"></i> <span class="text-uppercase">add car<span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive">
                <x-table :titles="$titles"
                         :rows="$cars"
                         :items="$items"
                         :editable="true"
                         :edit="'car'"></x-table>
            </div><!-- /.card-body -->
        </div><!-- /.card -->
    </div>
</div>
