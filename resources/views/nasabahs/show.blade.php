@extends('layouts.app')
@section('title', 'Detail Nasabah')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-1">{{ $nasabah->nama }}</h4>
    <div class="text-muted">{{ $nasabah->alamat }} | {{ $nasabah->no_hp }} | Status: <span class="badge bg-secondary">{{ $nasabah->status }}</span></div>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('nasabahs.edit', $nasabah) }}" class="btn btn-primary">Edit</a>
    <a href="{{ route('nasabahs.setorans.create', $nasabah) }}" class="btn btn-success">Tambah Setoran</a>
  </div>
</div>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Riwayat Setoran</h5>
    <table class="table table-bordered table-striped">
      <thead class="table-light">
        <tr>
          <th>Tanggal</th>
          <th>Jenis</th>
          <th>Satuan</th>
          <th>Harga/Satuan</th>
          <th>Jumlah</th>
          <th>Saldo</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($setorans as $s)
          <tr>
            <td>{{ $s->tanggal }}</td>
            <td>{{ $s->jenis }}</td>
            <td>{{ $s->satuan }}</td>
            <td>Rp {{ number_format($s->harga_per_satuan, 2, ',', '.') }}</td>
            <td>{{ $s->jumlah }}</td>
            <td>Rp {{ number_format($s->saldo, 2, ',', '.') }}</td>
            <td class="d-flex gap-2">
              <a href="{{ route('setorans.edit', $s) }}" class="btn btn-sm btn-primary">Edit</a>
              <form action="{{ route('setorans.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus setoran ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $setorans->links() }}
    <div class="mt-3">
      <strong>Total Saldo:</strong> Rp {{ number_format($totalSaldo, 2, ',', '.') }}
    </div>
  </div>
</div>
@endsection
