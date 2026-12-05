<form method="POST">
    @csrf
    <div class="form-group">
        <label>Kode Kategori</label>
        <input type="text" class="form-control" name="kode" required value="{{old('kode', $item->kode ?? '')}}">
        @error('kode') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required value="{{old('nama', $item->nama ?? '')}}">
        @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    @php $selected = old('items', $method == 'edit' ? $item->items->pluck('id')->all() : []); @endphp
    <div class="form-group">
        <label>Items</label>
        <select class="form-control" name="items[]" multiple size="8">
            @foreach($master_items as $mi)
            <option value="{{$mi->id}}" @if(in_array($mi->id, $selected)) selected @endif>{{$mi->kode}} - {{$mi->nama}}</option>
            @endforeach
        </select>
        @error('items.*') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form>
