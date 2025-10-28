<x-layout title="Beranda">
  <!-- Hero -->
  <section class="text-center">
    <h1 class="text-5xl font-extrabold text-green-700 mb-4">Pinjaman Cepat, Aman, & Ramah Lingkungan 🌿</h1>
    <p class="text-gray-600 mb-8 max-w-2xl mx-auto">Nikmati pinjaman online dengan bunga ringan dan proses cepat. Solusi cerdas untuk kebutuhan finansialmu, transparan tanpa ribet.</p>
    <a href="{{ route('apply.show') }}" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-full text-lg transition">Ajukan Sekarang</a>
  </section>

  <!-- Keunggulan -->
  <section class="mt-16 grid md:grid-cols-3 gap-8">
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
      <h3 class="text-xl font-semibold text-green-700 mb-2">Cepat & Praktis</h3>
      <p class="text-gray-600 text-sm">Ajukan pinjaman hanya dengan KTP dan isi data diri. Proses dalam hitungan menit.</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
      <h3 class="text-xl font-semibold text-green-700 mb-2">Transparan</h3>
      <p class="text-gray-600 text-sm">Tanpa biaya tersembunyi. Semua biaya ditampilkan dengan jelas sebelum pengajuan.</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
      <h3 class="text-xl font-semibold text-green-700 mb-2">Data Aman</h3>
      <p class="text-gray-600 text-sm">Data pribadi dilindungi dengan sistem keamanan tingkat tinggi dan enkripsi penuh.</p>
    </div>
  </section>

  <!-- CTA -->
  <section class="mt-20 text-center bg-green-50 p-10 rounded-2xl border border-green-100">
    <h2 class="text-3xl font-bold mb-3 text-green-700">Butuh Dana Segera?</h2>
    <p class="text-gray-600 mb-6">Dapatkan pinjaman dalam hitungan menit tanpa ribet.</p>
    <a href="{{ route('apply.show') }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-full transition">Mulai Sekarang</a>
  </section>
</x-layout>
