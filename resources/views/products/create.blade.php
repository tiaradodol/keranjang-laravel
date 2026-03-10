<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add New Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class ="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <form action="{{route('products.store')}}" method ="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">IMAGE</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" name="image">
                                @error('image')
                                <div class="alert alert-danger mt-2">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">TITLE</label>
                                <input type="text" class="form-control @error('Title') is-invalid @enderror" name="Title">
                                @error('Title')
                                <div class="alert alert-danger mt-2">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">DESCRIPTION</label>
                                <textarea type="form-control" class="form-control @error('Description') is-invalid @enderror" name="Description" rows="6"
                                palceholder="masukan deskripsi produk" {{old('description')}}></textarea>
                                @error('Description')
                                <div class="alert alert-danger mt-2">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">PRICE</label>
                                <textarea type="number" class="form-control @error('PRICE') is-invalid @enderror" name="PRICE" rows="6"
                                palceholder="masukan deskripsi produk" {{old('PRICE')}}></textarea>
                                @error('PRICE')
                                <div class="alert alert-danger mt-2">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">STOK</label>
                                <textarea type="number" class="form-control @error('STOK') is-invalid @enderror" name="STOK" rows="6"
                                palceholder="masukan deskripsi produk" {{old('STOK')}}></textarea>
                                @error('STOK')
                                <div class="alert alert-danger mt-2">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-md btn-primary me-3">SAVE</button>
                            <button type="reset" class="btn btn-md btn-warning">RESET</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.13.1-lts/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('deskription')
    </script>
</body>
</html>
