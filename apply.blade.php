<x-layout title="Ajukan Pinjaman">
  <h2 class="text-3xl font-bold text-green-700 mb-6 text-center">Form Pengajuan Pinjaman</h2>

  <form class="bg-white max-w-xl mx-auto p-8 rounded-2xl shadow space-y-6 border border-gray-100">
    <div>
      <label class="block mb-2 text-gray-700">Nama Lengkap</label>
      <input type="text" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-gray-800 focus:ring-green-500 focus:border-green-500">
    </div>
    <div>
      <label class="block mb-2 text-gray-700">Nomor HP</label>
      <input type="text" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-gray-800">
    </div>
    <div>
      <label class="block mb-2 text-gray-700">Jumlah Pinjaman (Rp)</label>
      <input type="number" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-gray-800">
    </div>
    <div>
      <label class="block mb-2 text-gray-700">Jangka Waktu (bulan)</label>
      <select class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-gray-800">
        <option>3 Bulan</option>
        <option>6 Bulan</option>
        <option>12 Bulan</option>
      </select>
    </div>
    <button class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-full transition">Kirim Pengajuan</button>
  </form>
</x-layout>
