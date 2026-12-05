@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('kategori-items/form/new')}}" class="btn btn-secondary">+ Kategori Items Baru</a>
            </div>
            <div class="card">
                <div class="card-header">Daftar Kategori Items</div>

                <div class="card-body">
                    <form method="GET" action="{{url('kategori-items')}}">
                        <h4>Filter</h4>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Kode</label>
                                    <input type="text" class="form-control" name="kode" value="{{request('kode')}}">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" class="form-control" name="nama" value="{{request('nama')}}">
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-primary mt-1 mb-3">Filter</button>
                    </form>
                    <table id="table" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Jumlah Item</th>
                                <th>View</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $row)
                            <tr>
                                <td>{{$row->kode}}</td>
                                <td>{{$row->nama}}</td>
                                <td>{{$row->items_count}}</td>
                                <td><a href="{{url('kategori-items/view')}}/{{$row->kode}}" class="btn btn-sm btn-primary">View</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection
