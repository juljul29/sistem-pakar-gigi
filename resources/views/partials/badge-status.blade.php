@php $warna = ['menunggu_konfirmasi'=>'kuning','dikonfirmasi'=>'hijau','ditolak'=>'merah','dibatalkan'=>'abu','selesai'=>'indigo','tidak_hadir'=>'merah'][$status] ?? 'abu'; @endphp
<span class="badge {{ $warna }}">{{ \App\Support\Klinik::labelStatus($status) }}</span>
