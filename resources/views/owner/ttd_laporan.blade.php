<div class="hidden print:flex justify-between items-end mt-10 pt-4 text-xs text-slate-800 break-inside-avoid">
    <div class="text-[10px] text-slate-500">
        <p>Dokumen ini dihasilkan secara otomatis oleh Sistem Informasi Manajemen</p>
        <p class="font-semibold text-slate-700">Bayde Music Course Magelang</p>
    </div>

    <div class="text-center w-60">
        <p>Magelang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p class="font-bold mt-0.5">Owner Bayde Music Course,</p>
        <div class="h-16"></div>
        <p class="font-extrabold underline">{{ Auth::user()->nama_lengkap ?? 'Dean Eka Kurnia Sari' }}</p>
    </div>
</div>